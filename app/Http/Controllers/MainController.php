<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MainController extends Controller
{
    //
    public function index()
    {
        // buscar todos os posts e autores no banco de dados
        $posts = Post::with('user')->get();


        // return View('home', ['posts' => $posts]);
        return view('home', compact('posts'));
    }

    public function update($id)
    {
        $post = Post::find($id);
        // verificar se o usuario autenticado é o autor do post
        if (Auth::user()->can('update', $post)) {
            echo "Update Post";
        } else {
            abort(403, 'Unauthorized action.');
        }

    }

    public function delete($id)
    {
        $post = Post::find($id);
        // verificar se o usuario autenticado é o autor do post
        if (Auth::user()->can('delete', $post)) {
            echo "Delete Post";
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function create()
    {
        // verificar se o usuario autenticado pode criar posts
        // if (Auth::user()->can('create', Post::class)) {
        //     echo "Create Post";
        // } else {
        //     abort(403, 'Unauthorized action.');
        // }

        $response = Gate::inspect('create', Post::class);

        if ($response->allowed()) {
            echo "Usuario autorizado para criar posts.";
        } else {
            abort($response->status(), $response->message() ?: 'Unauthorized action.');
        }


    }
}
