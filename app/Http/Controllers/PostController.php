<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index','show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       //$posty = Post::all();
        $posty = Post::paginate(5);
        return view('post.lista', compact('posty'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.dodaj');
    }

    /**
     * Store a newly created resource in storage.
     */
    //public function store(Request $request)
    public function store(PostRequest $request)

    {
        /* $request->validate([
            'tytul' => 'required|max:200|min:3',
            'autor' => [
                'required', 
                'max:100', 
                'min:2'
                ],
            'email' => 'required|max:200|min:5|email:dns,rfc',
            'tresc' => 'required|min:6'
        ]); */
        //dd(request());
        $post = new Post();
        /* $post->tytul = request('tytul');
        $post->autor = $request['autor'];
        $post->email = request('email');
        $post->tresc = request('tresc');
        $post->save(); */
        $request->merge(['user_id' => Auth::user()->id]);
        $post->create($request->all());
        return redirect(route('post.index'))->with('message', 'Dodano pooprawnie posta');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('post.post',compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('post.zmien',compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        
        // $post->update($request->all());
        $dane = $request->all();
        $dane['user_id'] = Auth::user()->id;
        $post->update($dane);
        return redirect(route('post.index'))->with('message', 'Zmieniono pooprawnie post');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect(route('post.index'))->with('message', 'Usunięto pooprawnie post')->with('color','red');
    }
}
