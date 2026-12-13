<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Message;
use App\Models\MessageThread;
use App\Models\MessageThreadMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    public function threads(Request $request): JsonResponse
    {
        $threads = MessageThread::with($this->threadRelations())
            ->where('customer_id', $request->user()->id)
            ->when(
                $request->filled('type') && in_array($request->string('type')->toString(), $this->types(), true),
                fn ($query) => $query->where('type', $request->string('type')->toString())
            )
            ->orderByDesc('last_message_at')
            ->orderByDesc('created_at')
            ->paginate($request->integer('per_page', 20));

        $threads->getCollection()->transform(fn (MessageThread $thread) => $this->serializeThread($thread, 'customer'));

        return response()->json($threads);
    }

    public function createThread(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject' => 'nullable|string|max:120',
            'type' => ['nullable', 'string', Rule::in($this->types())],
            'content' => 'required|string|max:4000',
        ]);

        $thread = DB::transaction(function () use ($request, $validated) {
            $now = now();
            $type = $validated['type'] ?? MessageThread::TYPE_SPECIAL_ORDER;

            $thread = MessageThread::create([
                'customer_id' => $request->user()->id,
                'subject' => $validated['subject'] ?? $this->defaultSubject($type),
                'type' => $type,
                'status' => MessageThread::STATUS_PENDING,
                'customer_read_at' => $now,
                'last_message_at' => $now,
            ]);

            MessageThreadMessage::create([
                'message_thread_id' => $thread->id,
                'sender_id' => $request->user()->id,
                'content' => $validated['content'],
            ]);

            return $thread;
        });

        $thread->load([...$this->threadRelations(), 'messages.sender']);

        return response()->json([
            'message' => $thread->isSupport() ? 'Support request created' : 'Special order request created',
            'data' => $this->serializeThread($thread, 'customer', true),
        ], 201);
    }

    public function createSpecialOrder(Request $request): JsonResponse
    {
        $currencies = Currency::query()->where('is_active', true)->pluck('currency_code')->unique()->values()->all();
        $currencies[] = 'USD';

        $validated = $request->validate([
            'submission_key' => ['required', 'uuid'],
            'product_name' => ['required', 'string', 'max:160'],
            'product_category' => ['required', 'string', 'max:120'],
            'product_description' => ['required', 'string', 'max:1200'],
            'quantity' => ['required', 'integer', 'min:1', 'max:5000000'],
            'unit' => ['required', 'string', 'max:30'],
            'specifications' => ['nullable', 'string', 'max:1000'],
            'destination_country_code' => [
                'required', 'string', 'size:2',
                Rule::exists('currencies', 'country_code')->where('is_active', true),
            ],
            'destination_city' => ['nullable', 'string', 'max:100'],
            'delivery_timeframe' => ['nullable', 'string', 'max:120'],
            'shipping_requirements' => ['nullable', 'string', 'max:500'],
            'budget_amount' => ['nullable', 'numeric', 'gt:0', 'max:999999999'],
            'budget_basis' => ['required_with:budget_amount', 'nullable', Rule::in(['per_unit', 'total'])],
            'budget_currency' => ['required_with:budget_amount', 'nullable', 'string', Rule::in($currencies)],
            'contact_name' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email', 'max:254'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
        ]);

        $clean = static function (?string $value): string {
            $value = strip_tags((string) $value);
            $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
            return trim($value);
        };

        $fields = [
            'Product' => $clean($validated['product_name']),
            'Category' => $clean($validated['product_category']),
            'Description' => $clean($validated['product_description']),
            'Quantity' => number_format((int) $validated['quantity']) . ' ' . $clean($validated['unit']),
            'Specifications' => $clean($validated['specifications'] ?? '') ?: 'Not provided',
            'Destination' => $clean(strtoupper($validated['destination_country_code']))
                . (($city = $clean($validated['destination_city'] ?? '')) !== '' ? ', ' . $city : ''),
            'Preferred delivery timeframe' => $clean($validated['delivery_timeframe'] ?? '') ?: 'Not specified',
            'Shipping requirements' => $clean($validated['shipping_requirements'] ?? '') ?: 'Not specified',
            'Budget' => isset($validated['budget_amount'])
                ? number_format((float) $validated['budget_amount'], 2) . ' ' . strtoupper($validated['budget_currency'])
                    . ($validated['budget_basis'] === 'per_unit' ? ' per unit' : ' total')
                : 'Not specified',
            'Contact name' => $clean($validated['contact_name']),
            'Contact email' => $clean($validated['contact_email']),
            'Contact phone' => $clean($validated['contact_phone'] ?? '') ?: 'Not provided',
        ];
        $content = "Special order request\n" . collect($fields)
            ->map(fn (string $value, string $label) => "{$label}: {$value}")
            ->implode("\n");
        $subject = 'Special Order: ' . Str::limit($fields['Product'], 95, '');
        $key = $validated['submission_key'];

        $existing = MessageThread::query()
            ->where('customer_id', $request->user()->id)
            ->where('special_order_submission_key', $key)
            ->first();

        if ($existing) {
            $existing->load([...$this->threadRelations(), 'messages.sender']);
            return response()->json([
                'message' => 'This special order request was already received.',
                'data' => $this->serializeThread($existing, 'customer', true),
                'duplicate' => true,
            ]);
        }

        try {
            $thread = DB::transaction(function () use ($request, $subject, $content, $key) {
                $now = now();
                $thread = MessageThread::create([
                    'customer_id' => $request->user()->id,
                    'special_order_submission_key' => $key,
                    'subject' => $subject,
                    'type' => MessageThread::TYPE_SPECIAL_ORDER,
                    'status' => MessageThread::STATUS_PENDING,
                    'customer_read_at' => $now,
                    'last_message_at' => $now,
                ]);

                MessageThreadMessage::create([
                    'message_thread_id' => $thread->id,
                    'sender_id' => $request->user()->id,
                    'content' => $content,
                ]);

                return $thread;
            });
        } catch (QueryException $error) {
            $existing = MessageThread::query()
                ->where('customer_id', $request->user()->id)
                ->where('special_order_submission_key', $key)
                ->first();

            if (!$existing) throw $error;

            $existing->load([...$this->threadRelations(), 'messages.sender']);
            return response()->json([
                'message' => 'This special order request was already received.',
                'data' => $this->serializeThread($existing, 'customer', true),
                'duplicate' => true,
            ]);
        }

        $thread->load([...$this->threadRelations(), 'messages.sender']);

        return response()->json([
            'message' => 'Your special order request was received and is awaiting review.',
            'data' => $this->serializeThread($thread, 'customer', true),
        ], 201);
    }

    public function showThread(MessageThread $thread, Request $request): JsonResponse
    {
        $this->abortUnlessCustomerOwnsThread($thread, $request);

        $thread->update(['customer_read_at' => now()]);
        $thread->load([...$this->threadRelations(), 'messages.sender']);

        return response()->json($this->serializeThread($thread, 'customer', true));
    }

    public function sendThreadMessage(MessageThread $thread, Request $request): JsonResponse
    {
        $this->abortUnlessCustomerOwnsThread($thread, $request);

        if ($thread->isDeclined() || $thread->isResolved()) {
            return response()->json(['message' => 'This request is closed and read-only.'], 422);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:4000',
        ]);

        $message = DB::transaction(function () use ($request, $thread, $validated) {
            $message = MessageThreadMessage::create([
                'message_thread_id' => $thread->id,
                'sender_id' => $request->user()->id,
                'content' => $validated['content'],
            ]);

            $thread->update([
                'customer_read_at' => now(),
                'last_message_at' => $message->created_at,
            ]);

            return $message;
        });

        $thread->refresh()->load($this->threadRelations());

        return response()->json([
            'message' => 'Message sent',
            'data' => [
                'message' => $this->serializeMessage($message->load('sender')),
                'thread' => $this->serializeThread($thread, 'customer'),
            ],
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $messages = Message::with(['sender', 'receiver'])
            ->where('sender_id', $request->user()->id)
            ->orWhere('receiver_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json($messages);
    }

    public function conversation(int $userId, Request $request): JsonResponse
    {
        $messages = Message::with(['sender', 'receiver'])
            ->where(function ($query) use ($userId, $request) {
                $query->where('sender_id', $request->user()->id)
                    ->where('receiver_id', $userId);
            })
            ->orWhere(function ($query) use ($userId, $request) {
                $query->where('sender_id', $userId)
                    ->where('receiver_id', $request->user()->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        Message::where('receiver_id', $request->user()->id)
            ->where('sender_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $validated['receiver_id'],
            'content' => $validated['content'],
        ]);

        return response()->json([
            'message' => 'Message sent',
            'data' => $message->load(['sender', 'receiver']),
        ], 201);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $count = MessageThread::where('customer_id', $request->user()->id)
            ->get()
            ->sum(fn (MessageThread $thread) => $thread->customerUnreadCount());

        return response()->json(['count' => $count]);
    }

    private function abortUnlessCustomerOwnsThread(MessageThread $thread, Request $request): void
    {
        if ((int) $thread->customer_id !== (int) $request->user()->id) {
            abort(404);
        }
    }

    private function threadRelations(): array
    {
        return [
            'customer:id,name,email,phone',
            'acceptedBy:id,name,role',
            'declinedBy:id,name,role',
            'resolvedBy:id,name,role',
            'latestMessage.sender:id,name,role',
        ];
    }

    private function types(): array
    {
        return [
            MessageThread::TYPE_SPECIAL_ORDER,
            MessageThread::TYPE_TECHNICAL_SUPPORT,
        ];
    }

    private function defaultSubject(string $type): string
    {
        return $type === MessageThread::TYPE_TECHNICAL_SUPPORT ? 'Technical Support' : 'Special Order';
    }

    private function serializeThread(MessageThread $thread, string $viewer, bool $withMessages = false): array
    {
        $latestMessage = $thread->latestMessage;

        $data = [
            'id' => $thread->id,
            'subject' => $thread->subject,
            'type' => $thread->type,
            'status' => $thread->status,
            'decline_reason' => $thread->decline_reason,
            'resolution_note' => $thread->resolution_note,
            'customer' => $thread->customer ? [
                'id' => $thread->customer->id,
                'name' => $thread->customer->name,
                'email' => $thread->customer->email,
                'phone' => $thread->customer->phone,
            ] : null,
            'accepted_by' => $thread->acceptedBy ? [
                'id' => $thread->acceptedBy->id,
                'name' => $thread->acceptedBy->name,
                'role' => $thread->acceptedBy->role,
            ] : null,
            'declined_by' => $thread->declinedBy ? [
                'id' => $thread->declinedBy->id,
                'name' => $thread->declinedBy->name,
                'role' => $thread->declinedBy->role,
            ] : null,
            'resolved_by' => $thread->resolvedBy ? [
                'id' => $thread->resolvedBy->id,
                'name' => $thread->resolvedBy->name,
                'role' => $thread->resolvedBy->role,
            ] : null,
            'latest_message' => $latestMessage ? $this->serializeMessage($latestMessage) : null,
            'unread_count' => $viewer === 'admin' ? $thread->adminUnreadCount() : $thread->customerUnreadCount(),
            'customer_read_at' => $thread->customer_read_at,
            'admin_read_at' => $thread->admin_read_at,
            'accepted_at' => $thread->accepted_at,
            'declined_at' => $thread->declined_at,
            'resolved_at' => $thread->resolved_at,
            'last_message_at' => $thread->last_message_at,
            'created_at' => $thread->created_at,
            'updated_at' => $thread->updated_at,
        ];

        if ($withMessages) {
            $data['messages'] = $thread->messages
                ->sortBy('created_at')
                ->values()
                ->map(fn (MessageThreadMessage $message) => $this->serializeMessage($message))
                ->all();
        }

        return $data;
    }

    private function serializeMessage(MessageThreadMessage $message): array
    {
        return [
            'id' => $message->id,
            'message_thread_id' => $message->message_thread_id,
            'sender_id' => $message->sender_id,
            'sender' => $message->sender ? [
                'id' => $message->sender->id,
                'name' => $message->sender->name,
                'role' => $message->sender->role,
            ] : null,
            'content' => $message->content,
            'created_at' => $message->created_at,
            'updated_at' => $message->updated_at,
        ];
    }
}
