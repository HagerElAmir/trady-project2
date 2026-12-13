<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use App\Models\Seller;
use App\Models\WithdrawalRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WithdrawalRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = WithdrawalRequest::with(['user', 'reviewer'])->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return response()->json([
            'data' => $query->get()->map(fn (WithdrawalRequest $withdrawal) => $this->formatWithdrawal($withdrawal)),
        ]);
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'proof_image' => 'nullable|image|max:8192',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $withdrawal = WithdrawalRequest::where('status', 'pending')->findOrFail($id);

        if ($request->hasFile('proof_image')) {
            $validated['admin_proof_image'] = $this->storeUpload($request->file('proof_image'), 'withdrawals');
        }

        $withdrawal->update([
            'status' => 'approved',
            'admin_proof_image' => $validated['admin_proof_image'] ?? $withdrawal->admin_proof_image,
            'admin_note' => $validated['admin_note'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Withdrawal approved',
            'withdrawal' => $this->formatWithdrawal($withdrawal->fresh(['user', 'reviewer'])),
        ]);
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $withdrawal = WithdrawalRequest::where('status', 'pending')->findOrFail($id);
        $withdrawal->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Withdrawal rejected',
            'withdrawal' => $this->formatWithdrawal($withdrawal->fresh(['user', 'reviewer'])),
        ]);
    }

    private function formatWithdrawal(WithdrawalRequest $withdrawal): array
    {
        $vendor = $withdrawal->vendor_type === 'factory'
            ? Factory::find($withdrawal->vendor_id)
            : Seller::find($withdrawal->vendor_id);

        return [
            'id' => $withdrawal->id,
            'user' => $withdrawal->user,
            'vendor_type' => $withdrawal->vendor_type,
            'vendor_id' => $withdrawal->vendor_id,
            'vendor_name' => $vendor?->name ?? $withdrawal->user?->name ?? '-',
            'amount' => (float) $withdrawal->amount,
            'status' => $withdrawal->status,
            'source' => $withdrawal->source,
            'payout_method' => $withdrawal->payout_method,
            'payout_details' => $withdrawal->payout_details,
            'admin_proof_image' => $withdrawal->admin_proof_image,
            'admin_note' => $withdrawal->admin_note,
            'rejection_reason' => $withdrawal->rejection_reason,
            'reviewed_by' => $withdrawal->reviewer?->name,
            'reviewed_at' => $withdrawal->reviewed_at?->toDateTimeString(),
            'created_at' => $withdrawal->created_at?->toDateTimeString(),
        ];
    }

    private function storeUpload($file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        return '/storage/' . ltrim($path, '/');
    }
}
