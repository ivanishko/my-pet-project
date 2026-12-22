<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get();

        return Inertia::render('Posts/Index', [
            'posts' => $posts
        ]);
    }

    public function show(Post $post)
    {
        return Inertia::render('Posts/Post', [
            'post' => $post->load('user')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Создаем пост через отношение
        $request->user()->posts()->create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        // Стандартный для Inertia ответ: редирект назад,
        // страница перерендерится со свежим списком постов
        return Redirect::back();
    }

    public function update(Request $request, Post $post)
    {
        // Проверка авторизации и прав
        if (!Auth::check() || Auth::id() !== $post->user_id) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // only() вместо all() — защищает от подмены user_id в запросе
        $post->update($request->only('title', 'content'));

        return Redirect::back();
    }

    public function destroy(Post $post)
    {
        // Проверка авторизации и прав
        if (!Auth::check() || Auth::id() !== $post->user_id) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $post->delete();

        return Redirect::back();
    }
}