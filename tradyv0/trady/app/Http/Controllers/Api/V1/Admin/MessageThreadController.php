<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageThread;
use App\Models\MessageThreadMessage;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageThreadController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = MessageThread::with($this->threadRelations())
            ->withCount('messages')
            ->orderByDesc('last_message_at')
            ->orderByDesc('created_at');

        if ($request->filled('status') && in_array($request->string('status')->toString(), $this->statuses(), true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('type') && in_array($request->string('type')->toString(), $this->types(), true)) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('subject', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('messages', fn ($messagesQuery) => $messagesQuery->where('content', 'like', "%{$search}%"));
            });
        }

        $threads = $query->paginate($request->integer('per_page', 20));
        $threads->getCollection()->transform(fn (MessageThread $thread) => $this->serializeThread($thread));

        return response()->json($threads);
    }

    public function show(MessageThread $thread): JsonResponse
    {
        $thread->update(['admin_read_at' => now()]);
        $thread->load([...$this->threadRelations(), 'messages.sender']);

        return response()->json($this->serializeThread($thread, true));
    }

    public function accept(MessageThread $thread, Request $request): JsonResponse
    {
        if ($thread->isDeclined()) {
            return response()->json(['message' => 'Declined requests cannot be accepted.'], 422);
        }

        if ($thread->isResolved()) {
            return response()->json(['message' => 'Resolved requests cannot be accepted.'], 422);
        }

        $wasAccepted = $thread->isAccepted();

        $thread->update([
            'status' => MessageThread::STATUS_ACCEPTED,
            'accepted_by' => $thread->accepted_by ?: $request->user()->id,
            'accepted_at' => $thread->accepted_at ?: now(),
            'admin_read_at' => now(),
            'declined_by' => null,
            'decline_reason' => null,
            'declined_at' => null,
            'resolved_by' => null,
            'resolution_note' => null,
            'resolved_at' => null,
        ]);

        if (!$wasAccepted) {
            $this->notifyCustomer(
                $thread,
                $thread->isSupport() ? 'Support request in progress' : 'Special order accepted',
                $thread->isSupport()
                    ? 'Your support request is now being handled. You can chat with our team here.'
                    : 'Your special order request was accepted. You can now chat with our team.'
            );
        }

        $thread->load($this->threadRelations());

        return response()->json([
            'message' => 'Request accepted',
            'data' => $this->serializeThread($thread),
        ]);
    }

    public function decline(MessageThread $thread, Request $request): JsonResponse
    {
        if ($thread->isAccepted()) {
            return response()->json(['message' => 'Accepted requests cannot be declined.'], 422);
        }

        if ($thread->isResolved()) {
            return response()->json(['message' => 'Resolved requests cannot be declined.'], 422);
        }

        $validated = $request->validate([
            'decline_reason' => 'nullable|string|max:1000',
        ]);
        $wasDeclined = $thread->isDeclined();

        $thread->update([
            'status' => MessageThread::STATUS_DECLINED,
            'declined_by' => $request->user()->id,
            'declined_at' => now(),
            'decline_reason' => $validated['decline_reason'] ?? null,
            'admin_read_at' => now(),
        ]);

        if (!$wasDeclined) {
            $message = $thread->isSupport() ? 'Your support request was closed.' : 'Your special order request was declined.';
            if (!empty($validated['decline_reason'])) {
                $message .= ' Reason: ' . $validated['decline_reason'];
            }

            $this->notifyCustomer($thread, $thread->isSupport() ? 'Support request closed' : 'Special order declined', $message);
        }

        $thread->load($this->threadRelations());

        return response()->json([
            'message' => 'Request declined',
            'data' => $this->serializeThread($thread),
        ]);
    }

    public function reply(MessageThread $thread, Request $request): JsonResponse
    {
        if (!$thread->isAccepted()) {
            return response()->json(['message' => 'Only accepted requests can receive admin replies.'], 422);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:4000',
        ]);

        $message = DB::transaction(function () use ($thread, $request, $validated) {
            $message = MessageThreadMessage::create([
                'message_thread_id' => $thread->id,
                'sender_id' => $request->user()->id,
                'content' => $validated['content'],
            ]);

            $thread->update([
                'admin_read_at' => now(),
                'last_message_at' => $message->created_at,
            ]);

            return $message;
        });

        $this->notifyCustomer($thread, $thread->isSupport() ? 'Support team replied' : 'New message from Trady', $validated['content']);
        $thread->refresh()->load($this->threadRelations());

        return response()->json([
            'message' => 'Reply sent',
            'data' => [
                'message' => $this->serializeMessage($message->load('sender')),
                'thread' => $this->serializeThread($thread),
            ],
        ], 201);
    }

    public function resolve(MessageThread $thread, Request $request): JsonResponse
    {
        if (!$thread->isSupport()) {
            return response()->json(['message' => 'Only support requests can be resolved.'], 422);
        }

        if ($thread->isDeclined() || $thread->isResolved()) {
            return response()->json(['message' => 'Closed requests cannot be resolved again.'], 422);
        }

        if (!$thread->isAccepted()) {
            return response()->json(['message' => 'Accept the support request before marking it fixed.'], 422);
        }

        $validated = $request->validate([
            'resolution_note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($thread, $request, $validated) {
            $now = now();
            $lastMessageAt = $now;
            $note = trim($validated['resolution_note'] ?? '');

            if ($note !== '') {
                $message = MessageThreadMessage::create([
                    'message_thread_id' => $thread->id,
                    'sender_id' => $request->user()->id,
                    'content' => 'Resolution: ' . $note,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $lastMessageAt = $message->created_at;
            }

            $thread->update([
                'status' => MessageThread::STATUS_RESOLVED,
                'resolved_by' => $request->user()->id,
                'resolved_at' => $now,
                'resolution_note' => $note !== '' ? $note : null,
                'admin_read_at' => $now,
                'last_message_at' => $lastMessageAt,
            ]);
        });

        $message = 'Your support request was marked fixed.';
        if (!empty($validated['resolution_note'])) {
            $message .= ' Note: ' . $validated['resolution_note'];
        }
        $this->notifyCustomer($thread, 'Support request fixed', $message);

        $thread->refresh()->load($this->threadRelations());

        return response()->json([
            'message' => 'Support request resolved',
            'data' => $this->serializeThread($thread),
        ]);
    }

    private function statuses(): array
    {
        return [
            MessageThread::STATUS_PENDING,
            MessageThread::STATUS_ACCEPTED,
            MessageThread::STATUS_DECLINED,
            MessageThread::STATUS_RESOLVED,
        ];
    }

    private function types(): array
    {
        return [
            MessageThread::TYPE_SPECIAL_ORDER,
            MessageThread::TYPE_TECHNICAL_SUPPORT,
        ];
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

    private function serializeThread(MessageThread $thread, bool $withMessages = false): array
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
            'unread_count' => $thread->adminUnreadCount(),
            'messages_count' => $thread->messages_count ?? $thread->messages()->count(),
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

    private function notifyCustomer(MessageThread $thread, string $title, string $message): void
    {
        Notification::create([
            'user_id' => $thread->customer_id,
            'type' => 'message',
            'title' => $title,
            'message' => $message,
            'data' => [
                'thread_id' => $thread->id,
                'url' => '/messages?thread=' . $thread->id,
            ],
        ]);
    }
}
