<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CommentController extends Controller
{
    public function index(News $news): JsonResponse
    {
        $comments = $news->comments()
            ->with('author:id,name')
            ->latest()
            ->paginate(10);

        return response()->json($comments);
    }

    public function store(Request $request, News $news): JsonResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $comment = $news->comments()->create([
            'content' => $data['content'],
            'user_id' => $request->user()->id,
        ]);

        return response()->json(
            $comment->load('author:id,name'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(Request $request, Comment $comment): Response
    {
        $user = $request->user();

        abort_unless(
            $comment->user_id === $user->id || $comment->news->user_id === $user->id,
            Response::HTTP_FORBIDDEN,
            'Anda tidak dapat menghapus komentar ini.'
        );

        $comment->delete();

        return response()->noContent();
    }
}

