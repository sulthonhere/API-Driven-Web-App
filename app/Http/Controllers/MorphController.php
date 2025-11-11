<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Video;
use App\Models\Article;
use App\Models\Comment;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\MorphDataRequest;

class MorphController extends Controller
{
    public function indexMorph() : JsonResponse
    {
        // Kunci utamanya adalah ->with('commentable')
        // Ini adalah "Eager Loading" untuk relasi morphTo.
        // Laravel akan secara cerdas mengambil data Post atau Video
        // yang terkait dengan setiap komentar.
        
        $comments = Comment::with('commentable')->get();

        // Laravel otomatis mengubah Collection ini menjadi JSON
        return response()->json($comments, 200);
    }
    /**
     * Display a listing of the resource.
    */
    public function insertMorphData(MorphDataRequest $request) : JsonResponse
    {
        // $article = Article::create([
        //     'title' => 'Sample Article'
        // ]);

        // $commentForArticle = $article->comment()->create([
        //     'body' => '#1 comment on the article.'
        // ]);
        // $commentForArticle = $article->comment;


        $validatedData = $request->validated();

        $article = Article::create([
            'title' => $validatedData['title']
        ]);
        $article_temp = $article;

        $commentForArticle = $article->comment()->create([
            'body' => $validatedData['body']
        ]);
        // dd($request);
        return response()->json([
            'message' => 'Article berhasil dibuat',
            'validatedData' => $validatedData,
            // 'request' => $request,
            'article_temp' => $article_temp,
            'article' => $article,
            'comment' => $commentForArticle
        ], 201);
    }

    public function destroyArticle(Article $article) : JsonResponse
    {
        // $post adalah hasil otomatis dari Route-Model Binding.
        // Laravel sudah otomatis melakukan `Post::findOrFail($id)` untukmu.

        try {
            // 1. Coba hapus post.
            // Ini akan memicu event 'deleting' di Model-mu
            $article->delete();

            // 2. Jika berhasil, kirim response 200 OK (atau 204 No Content)
            return response()->json([
                'message' => 'Article berhasil dihapus.'
            ], 200);

        } catch (\Exception $e) {
            
            // 3. JIKA event 'deleting' di Model-mu melempar Exception
            //    (seperti yang kita bahas di skenario validasi),
            //    kode ini akan menangkapnya.
            
            // Kirim response 422 (Unprocessable Entity)
            // dengan pesan error DARI MODEL.
            return response()->json([
                'message' => 'Gagal menghapus Article.',
                'error'   => $e->getMessage() // <-- Ini mengambil pesan dari Model
            ], 422);
        }
    }
}