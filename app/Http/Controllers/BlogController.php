<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormPostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;



class BlogController extends Controller
{
    public function index()
    {




        $post = Post::find(3);

        $tags = $post->tags()->where('name', 'tag 1')->get();

        return view('blog.index', ['posts' => Post::with('tags', 'category')->paginate(10)]);
    }

    public function show( Post $post)
    {
       // dd($post->getAttributes());


        return view('blog.show', ['post' => $post]);
    }

    public function create()
    {
        $post = new Post();

        return view('blog.create', [
            'post' => $post,
            'categories' => Category::select('id', 'name')->get()
        ]);
    }

    public function store(FormPostRequest $request): \Illuminate\Http\RedirectResponse
    {

        $post = Post::create($this->extractData(new Post(), $request));
        $post->tags()->sync($request->validated('tags'));
        return redirect()->route('blog.show', ['slug' => $post->slug, 'post' => $post->id])->with('success',  "you post has sucessfuly createde");

    }


    public function edit(Post $post)
    {

        return view('blog.edit', [
            'post' => $post,
            'categories' => Category::select('id', 'name')->get(),
            'tags' => Tag::select('id', 'name')->get()
        ]);

    }


    public function  update(Post $post, FormPostRequest $request)
    {
        $post->update($this->extractData($post, $request));
        $post->tags()->sync($request->validated('tags'));
        return redirect()->route('blog.show', ['slug' => $post->slug, 'post' => $post->id])->with('success',  "you post has sucessfuly update");

    }

    private function extractData(Post $post, FormPostRequest $request): array
    {
        $data = $request->validated();

        /**   @var UploadedFile|null $image */
        $image = $request->validated('image');

        if ($image === null || $image->getError()) {
            return $data;

        }

        if ($post->image) {

            \Storage::disk('public')->delete($post->image);
        }

        $data['image'] = $image->store('blog', 'public');

        return $data;

    }


}

