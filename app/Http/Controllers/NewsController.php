<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NewsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->integer('per_page', 10);

        $news = News::query()
            ->with('author:id,name')
            ->withCount('comments')
            ->latest('published_at')
            ->paginate($perPage);

        return response()->json($news);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:news,slug'],
            'excerpt' => ['nullable', 'string', 'max:280'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
        ]);

        $news = $request->user()
            ->news()
            ->create($data);

        return response()->json(
            $news->load('author:id,name'),
            Response::HTTP_CREATED
        );
    }

    public function show(News $news): JsonResponse
    {
        $news->load([
            'author:id,name',
            'comments.author:id,name',
        ])->loadCount('comments');

        return response()->json($news);
    }

    public function update(Request $request, News $news): JsonResponse
    {
        $this->ensureOwner($request->user()->id, $news);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:news,slug,'.$news->id],
            'excerpt' => ['nullable', 'string', 'max:280'],
            'body' => ['sometimes', 'string'],
            'published_at' => ['nullable', 'date'],
        ]);

        $news->update($data);

        return response()->json($news->fresh()->load('author:id,name'));
    }

    public function destroy(Request $request, News $news): Response
    {
        $this->ensureOwner($request->user()->id, $news);

        $news->delete();

        return response()->noContent();
    }

    private function ensureOwner(int $userId, News $news): void
    {
        abort_if($news->user_id !== $userId, Response::HTTP_FORBIDDEN, 'Anda tidak dapat mengubah berita ini.');
    }
}

