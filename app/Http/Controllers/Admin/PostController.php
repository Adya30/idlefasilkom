<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Kategori;
use App\Post;
use App\Support\PostContentSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Kategori yang boleh dipakai user saat membuat/mengubah post.
     */
    private function allowedKategoriSlugs(): array
    {
        $user = Auth::user();
        if ($user->isSuperadmin()) {
            return array_merge(['Umum'], Kategori::pluck('kategori')->all());
        }

        $own = Kategori::where('id_ormawa', $user->id_ormawa)->pluck('kategori')->all();
        return array_values(array_unique(array_merge(['Umum'], $own)));
    }

    private function authorizePost(Post $post): void
    {
        if (!in_array($post->kategori, $this->allowedKategoriSlugs(), true)) {
            abort(403, 'Anda tidak memiliki akses ke post ini.');
        }
    }

    private function validatePost(Request $request): array
    {
        $allowed = $this->allowedKategoriSlugs();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', function ($attribute, $value, $fail) use ($allowed) {
                if (!in_array($value, $allowed, true)) {
                    $fail('Kategori tidak valid.');
                }
            }],
            'description' => ['required', 'string', 'max:500000'],
            'tumbnail' => ['nullable', 'string', 'max:2048', function ($attribute, $value, $fail) {
                if ($value !== null && $value !== '' && !preg_match('#^(https?://|/)#i', $value) || preg_match('/[\x00-\x1F\x7F]/', (string) $value)) {
                    $fail('URL tumbnail tidak valid.');
                }
            }],
        ]);

        $validated['description'] = PostContentSanitizer::clean($validated['description']);

        return $validated;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = Post::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.pages.posts', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pages.create_post');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        Post::createPost($data['title'], $data['description'], $data['kategori'], $data['tumbnail'] ?? null);

        return redirect()->route('admin.post.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $kategoris = Kategori::get();
        $post = Post::with('user')
        ->findOrFail($id);
        // Sanitasi juga saat tampil untuk melindungi konten lama yang belum tersaring.
        $post->description = PostContentSanitizer::clean($post->description);
        return view('pages.post', compact('post', 'kategoris'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->authorizePost($post);
        return view('admin.pages.edit_post', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Post $post)
    {
        $this->authorizePost($post);
        $data = $this->validatePost($request);

        Post::updatePost($post->id, $data['title'], $data['description'], $data['kategori'], $data['tumbnail'] ?? null);

        return redirect()->route('admin.post.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $this->authorizePost($post);
        Post::deletePost($post->id);
        return redirect()->route('admin.post.index');
    }
}
