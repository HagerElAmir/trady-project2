<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Factory;
use App\Models\OrderItem;
use App\Models\Seller;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FinancialController extends Controller
{
    public function expenses(): JsonResponse
    {
        return response()->json([
            'data' => Expense::orderByDesc('expense_date')
                ->orderByDesc('created_at')
                ->get()
                ->map(fn (Expense $expense) => $this->formatExpense($expense)),
        ]);
    }

    public function storeExpense(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'details' => 'nullable|string',
            'expense_date' => 'nullable|date',
        ]);

        $validated['expense_date'] = $validated['expense_date'] ?? now()->toDateString();
        $validated['created_by'] = $request->user()->id;

        $expense = Expense::create($validated);

        return response()->json([
            'message' => 'Expense created',
            'expense' => $this->formatExpense($expense),
        ], 201);
    }

    public function debts(): JsonResponse
    {
        $factoryRows = Factory::orderBy('name')->get()
            ->map(fn (Factory $factory) => $this->vendorDebtRow($factory, 'factory'));
        $sellerRows = Seller::orderBy('name')->get()
            ->map(fn (Seller $seller) => $this->vendorDebtRow($seller, 'seller'));
        $rows = $factoryRows->concat($sellerRows)
            ->sortByDesc('amount_due')
            ->values();

        return response()->json([
            'totals' => [
                'total' => round($rows->sum('amount_due'), 2),
                'factories' => round($factoryRows->sum('amount_due'), 2),
                'sellers' => round($sellerRows->sum('amount_due'), 2),
            ],
            'data' => $rows,
        ]);
    }

    public function payDebt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vendor_type' => 'required|in:seller,factory',
            'vendor_id' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0.01',
            'payout_method' => 'required|in:saved_bank,custom_bank,saved_online_payment,custom_online_payment',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
            'bank_iban' => 'nullable|string|max:255',
            'online_payment' => 'nullable|string|max:255',
            'proof_image' => 'required|image|max:8192',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $vendor = $this->vendorByType($validated['vendor_type'], (int) $validated['vendor_id']);
        $debt = $this->vendorDebtRow($vendor, $validated['vendor_type']);

        if ((float) $validated['amount'] > $debt['amount_due']) {
            throw ValidationException::withMessages([
                'amount' => 'The payout amount exceeds the available debt balance.',
            ]);
        }

        $user = $this->ensureVendorUser($vendor, $validated['vendor_type']);
        $proofImage = $this->storeUpload($request->file('proof_image'), 'withdrawals');

        $withdrawal = WithdrawalRequest::create([
            'user_id' => $user->id,
            'vendor_type' => $validated['vendor_type'],
            'vendor_id' => $vendor->id,
            'created_by' => $request->user()->id,
            'amount' => round((float) $validated['amount'], 2),
            'status' => 'approved',
            'source' => 'admin_payout',
            'payout_method' => $validated['payout_method'],
            'payout_details' => $this->payoutDetails($validated, $vendor, $validated['vendor_type']),
            'admin_proof_image' => $proofImage,
            'admin_note' => $validated['admin_note'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Debt payout recorded',
            'payout' => [
                'id' => $withdrawal->id,
                'amount' => (float) $withdrawal->amount,
                'vendor_type' => $withdrawal->vendor_type,
                'vendor_id' => $withdrawal->vendor_id,
                'status' => $withdrawal->status,
                'source' => $withdrawal->source,
                'admin_proof_image' => $withdrawal->admin_proof_image,
            ],
            'debts' => $this->debts()->getData(true),
        ], 201);
    }

    private function vendorDebtRow(Model $vendor, string $vendorType): array
    {
        $earned = $this->deliveredNetEarnings($vendor, $vendorType);
        $reserved = $this->withdrawalSum($vendor, $vendorType, 'pending');
        $withdrawn = $this->withdrawalSum($vendor, $vendorType, 'approved');
        $amountDue = max(0, $earned - $reserved - $withdrawn);

        return [
            'vendor_type' => $vendorType,
            'vendor_id' => $vendor->id,
            'vendor_name' => $vendor->name,
            'phone' => $vendor->phone,
            'email' => $vendor->email,
            'earned' => round($earned, 2),
            'reserved' => round($reserved, 2),
            'withdrawn' => round($withdrawn, 2),
            'amount_due' => round($amountDue, 2),
            'bank_name' => $vendor->bank_name,
            'bank_account' => $vendor->bank_account,
            'bank_iban' => $vendor->bank_iban,
            'online_payment' => $vendorType === 'factory' ? $vendor->online_payment : $vendor->online_payments,
        ];
    }

    private function deliveredNetEarnings(Model $vendor, string $vendorType): float
    {
        $productColumn = $vendorType === 'factory' ? 'products.factory_id' : 'products.seller_id';

        return (float) OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', 'delivered')
            ->where('orders.payment_status', '!=', 'refunded')
            ->where(function ($query) use ($vendor, $vendorType, $productColumn) {
                $query
                    ->where(function ($snapshotQuery) use ($vendor, $vendorType) {
                        $snapshotQuery
                            ->where('order_items.commission_vendor_type', $vendorType)
                            ->where('order_items.commission_vendor_id', $vendor->id);
                    })
                    ->orWhere(function ($fallbackQuery) use ($vendor, $productColumn) {
                        $fallbackQuery
                            ->whereNull('order_items.commission_vendor_type')
                            ->where($productColumn, $vendor->id);
                    });
            })
            ->selectRaw('COALESCE(SUM(order_items.total - COALESCE(order_items.cut_amount, 0)), 0) as net_total')
            ->value('net_total');
    }

    private function withdrawalSum(Model $vendor, string $vendorType, string $status): float
    {
        return (float) WithdrawalRequest::query()
            ->where('vendor_type', $vendorType)
            ->where('vendor_id', $vendor->id)
            ->where('status', $status)
            ->sum('amount');
    }

    private function formatExpense(Expense $expense): array
    {
        return [
            'id' => $expense->id,
            'title' => $expense->title,
            'amount' => (float) $expense->amount,
            'category' => $expense->category,
            'details' => $expense->details,
            'expense_date' => $expense->expense_date?->toDateString(),
            'created_at' => $expense->created_at?->toDateTimeString(),
        ];
    }

    private function vendorByType(string $vendorType, int $vendorId): Seller|Factory
    {
        return $vendorType === 'factory'
            ? Factory::findOrFail($vendorId)
            : Seller::findOrFail($vendorId);
    }

    private function ensureVendorUser(Seller|Factory $vendor, string $vendorType): User
    {
        if ($vendor->user_id && $user = User::find($vendor->user_id)) {
            return $user;
        }

        $user = User::where('email', $vendor->email)->first()
            ?? User::create([
                'name' => $vendor->name,
                'email' => $vendor->email,
                'password' => Hash::make(Str::random(16)),
                'role' => $vendorType,
                'phone' => $vendor->phone,
                'address' => $vendor->address,
                'is_active' => true,
            ]);

        $user->update([
            'name' => $vendor->name,
            'role' => $vendorType,
            'phone' => $vendor->phone,
            'address' => $vendor->address,
            'is_active' => true,
        ]);
        $vendor->update(['user_id' => $user->id]);

        return $user;
    }

    private function payoutDetails(array $validated, Seller|Factory $vendor, string $vendorType): array
    {
        return match ($validated['payout_method']) {
            'saved_bank' => $this->savedBankDetails($vendor),
            'custom_bank' => $this->customBankDetails($validated),
            'saved_online_payment' => $this->savedOnlinePaymentDetails($vendor, $vendorType),
            'custom_online_payment' => $this->customOnlinePaymentDetails($validated),
        };
    }

    private function savedBankDetails(Seller|Factory $vendor): array
    {
        if (!$vendor->bank_name && !$vendor->bank_account && !$vendor->bank_iban) {
            throw ValidationException::withMessages([
                'payout_method' => 'No saved bank details are available.',
            ]);
        }

        return [
            'bank_name' => $vendor->bank_name,
            'bank_account' => $vendor->bank_account,
            'bank_iban' => $vendor->bank_iban,
        ];
    }

    private function customBankDetails(array $validated): array
    {
        if (empty($validated['bank_name']) || empty($validated['bank_account'])) {
            throw ValidationException::withMessages([
                'bank_account' => 'Bank name and account number are required.',
            ]);
        }

        return [
            'bank_name' => $validated['bank_name'],
            'bank_account' => $validated['bank_account'],
            'bank_iban' => $validated['bank_iban'] ?? null,
        ];
    }

    private function savedOnlinePaymentDetails(Seller|Factory $vendor, string $vendorType): array
    {
        $number = $vendorType === 'factory' ? $vendor->online_payment : $vendor->online_payments;

        if (!$number) {
            throw ValidationException::withMessages([
                'payout_method' => 'No saved online payment number is available.',
            ]);
        }

        return ['online_payment' => $number];
    }

    private function customOnlinePaymentDetails(array $validated): array
    {
        if (empty($validated['online_payment'])) {
            throw ValidationException::withMessages([
                'online_payment' => 'Online payment number is required.',
            ]);
        }

        return ['online_payment' => $validated['online_payment']];
    }

    private function storeUpload($file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        return '/storage/' . ltrim($path, '/');
    }
}
