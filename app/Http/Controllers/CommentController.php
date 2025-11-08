<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
     // Get all comments
    public function index()
    {
        $comments = Comment::with(['article', 'user'])->get();

        return response()->json($comments, 200);
    }

    // Get single comment by ID
    public function show($id)
    {
        $comment = Comment::with(['article', 'user'])->find($id);

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        return response()->json($comment, 200);
    }

    // Create new comment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|integer|exists:articles,id',
            'user_id'    => 'nullable|integer|exists:users,id',
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|max:150',
            'body'       => 'required|string',
            'status'     => 'nullable|in:approved,pending,rejected',
        ]);

        $validated['status'] = $validated['status'] ?? 'pending'; // default pending

        $comment = Comment::create($validated);

        return response()->json([
            'message' => 'Comment created successfully',
            'comment' => $comment
        ], 201);
    }

    // Update comment
    public function update(Request $request, $id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $validated = $request->validate([
            'name'   => 'sometimes|string|max:100',
            'email'  => 'sometimes|email|max:150',
            'body'   => 'sometimes|string',
            'status' => 'sometimes|in:approved,pending,rejected',
        ]);

        $comment->update($validated);

        return response()->json([
            'message' => 'Comment updated successfully',
            'comment' => $comment
        ], 200);
    }

    // Delete comment
    public function destroy($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully'], 200);
    }

    // Get all comments for specific article
    public function getByArticle($id)
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        $comments = Comment::with('user')
            ->where('article_id', $id)
            // ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'article_id' => $id,
            'total_comments' => $comments->count(),
            'comments' => $comments
        ], 200);
    }
}
