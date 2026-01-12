<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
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
}
