<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentsController extends Controller
{
    /**
     * POST /post/{postId}/comments
     * User yang sedang login memberikan komentar pada post tertentu
     */
    public function store(Request $request, $postId)
    {
        $post = Post::find($postId);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'comment' => 'required|min:2'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $comment = new Comment();
        $comment->user_id = Auth::user()->id;
        $comment->post_id = $postId;
        $comment->comment = $request->input('comment');
        $comment->save();

        // Muat relasi user agar langsung tampil di response
        $comment->load(['user' => function ($query) {
            $query->select('id', 'name', 'email');
        }]);

        return response()->json($comment, 200);
    }

    /**
     * GET /public/post/{postId}/comments
     * Menampilkan semua komentar berdasarkan post beserta object user
     */
    public function getByPost($postId)
    {
        $post = Post::find($postId);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $comments = Comment::with(['user' => function ($query) {
            $query->select('id', 'name', 'email');
        }])
        ->where('post_id', $postId)
        ->orderBy('id', 'DESC')
        ->get();

        return response()->json([
            'post_id'  => (int) $postId,
            'total'    => $comments->count(),
            'comments' => $comments
        ], 200);
    }
}