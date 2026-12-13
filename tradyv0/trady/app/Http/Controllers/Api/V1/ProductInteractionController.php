<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Product;
use App\Models\ProductShare;
use App\Models\Reaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class ProductInteractionController extends Controller
{
    public function getReactions(Request $request, int $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);
        
        $reactions = Reaction::where('product_id', $productId)
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');
        
        $user = $this->userFromRequest($request);
        $userReaction = null;
        if ($user) {
            $userReact = Reaction::where('product_id', $productId)
                ->where('user_id', $user->id)
                ->first();
            $userReaction = $userReact?->type;
        }
        
        return response()->json([
            'reactions' => $reactions,
            'user_reaction' => $userReaction,
            'total' => $reactions->sum(),
        ]);
    }

    public function toggleReaction(Request $request, int $productId): JsonResponse
    {
        $request->validate([
            'type' => 'required|in:like,love,fire,clap,sad',
        ]);
        
        $product = Product::findOrFail($productId);
        $user = $request->user();
        
        $existing = Reaction::where('product_id', $productId)
            ->where('user_id', $user->id)
            ->first();
        
        if ($existing) {
            if ($existing->type !== $request->type) {
                $existing->update(['type' => $request->type]);

                return response()->json(['message' => 'Reaction updated', 'action' => 'updated']);
            }

            $existing->delete();
            return response()->json(['message' => 'Reaction removed', 'action' => 'removed']);
        }
        
        Reaction::create([
            'product_id' => $productId,
            'user_id' => $user->id,
            'type' => $request->type,
        ]);
        
        return response()->json(['message' => 'Reaction added', 'action' => 'added']);
    }

    public function getComments(Request $request, int $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);
        
        $comments = Comment::with('user:id,name,email')
            ->where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return response()->json($comments);
    }

    public function addComment(Request $request, int $productId): JsonResponse
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);
        
        $product = Product::findOrFail($productId);
        
        $comment = Comment::create([
            'product_id' => $productId,
            'user_id' => $request->user()->id,
            'content' => $request->content,
        ]);
        
        return response()->json([
            'message' => 'Comment added',
            'comment' => $comment->load('user:id,name,email'),
        ], 201);
    }

    public function deleteComment(Request $request, int $productId, int $commentId): JsonResponse
    {
        $comment = Comment::where('id', $commentId)
            ->where('product_id', $productId)
            ->firstOrFail();
        
        if ($comment->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $comment->delete();
        
        return response()->json(['message' => 'Comment deleted']);
    }

    public function getProductStats(int $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);
        
        $reactions = Reaction::where('product_id', $productId)
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');
        
        $commentsCount = Comment::where('product_id', $productId)->count();
        $sharesCount = ProductShare::where('product_id', $productId)->count();
        
        return response()->json([
            'reactions' => $reactions,
            'comments_count' => $commentsCount,
            'shares_count' => $sharesCount,
            'views_count' => $product->view_count ?? 0,
        ]);
    }

    public function recordShare(Request $request, int $productId): JsonResponse
    {
        $request->validate([
            'channel' => 'nullable|string|max:40',
        ]);

        Product::findOrFail($productId);
        $user = $request->user();
        $counted = false;

        if ($user) {
            $share = ProductShare::updateOrCreate(
                [
                    'product_id' => $productId,
                    'user_id' => $user->id,
                ],
                [
                    'channel' => $request->input('channel', 'copy'),
                ]
            );

            $counted = $share->wasRecentlyCreated;
        }

        return response()->json([
            'message' => $user ? 'Share recorded' : 'Share copied',
            'counted' => $counted,
            'shares_count' => ProductShare::where('product_id', $productId)->count(),
        ], $counted ? 201 : 200);
    }

    private function userFromRequest(Request $request)
    {
        if ($request->user()) {
            return $request->user();
        }

        $token = $request->bearerToken();
        if (!$token) {
            return null;
        }

        return PersonalAccessToken::findToken($token)?->tokenable;
    }
}
