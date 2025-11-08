<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
     // ទាញយកទាំងអស់
    public function index()
    {
        $articles = Article::with(['user', 'category', 'comments'])->get();
        return response()->json($articles);
    }
    // ទាញយកតាម slug
    public function show($slug)
    {
        $article = Article::with(['user', 'category', 'comments'])
            ->where('slug', $slug)
            ->first(); // យកមួយប៉ុណ្ណោះ

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        return response()->json($article);
    }

    // បង្កើតថ្មី
    public function store(Request $request)
    {
        // return $request->all();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'user_id' => 'required|integer',
            'category_id' => 'required|integer',
            'status' => 'required|in:published,draft',
        ]);


        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $fileName);
            $validated['thumbnail'] = url('upload/' . $fileName);
        }

        $validated['slug'] = Str::slug($validated['title']);
        $article = Article::create($validated);

        return response()->json($article, 201);
    }

    // update
    public function update(Request $request, $id)
    {

        $article = Article::find($id);

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        // Validation
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'category_id' => 'sometimes|integer|nullable',
            'status' => 'sometimes|in:published,draft',
            'thumbnail' => 'sometimes|file|image|nullable',
        ]);

        // Update slug if title is provided
        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $fileName);
            $validated['thumbnail'] = url('upload/' . $fileName); // store full URL
        }else {
            unset($validated['thumbnail']); // ឲ្យ DB រក្សា original thumbnail
        }

        // Update article
        $article->update($validated);

        return response()->json([
            'message' => 'Article updated successfully',
            'data' => $article
        ], 200);
    }


    // លុប
    public function destroy($id)
    {
        $article = Article::find($id);
        if(!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        $article->delete();
        return response()->json(['message' => 'Article deleted successfully']);
    }
}
