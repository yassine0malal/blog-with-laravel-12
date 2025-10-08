<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
class UserController extends Controller
{
    public function home(){
        $usr = Auth::user();
        $auth = $usr?->usertype;
        if ($auth === 'admin') {
            return view('admin.dashboard');
        }

        return view('dashboard');
    }

    public function index(){
        $user = Auth::user();
        $auth = $user?->usertype;
        if ($auth === 'user') {
            return view('dashboard');
        }

        return view('admin.dashboard');
    }


    public function showDataInHome(){
        $posts =Post::all();
        return view('home',compact('posts'));
    }

    public function fullpost($id){
        $post = Post::findOrFail($id);
        // dd($post);
        return view('fullpost',compact('post'));

    }
    public function dashboard(){
        $posts =Post::all();
        return view('admin.allposts', compact('posts'));
    }


}
