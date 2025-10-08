<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AdminController extends Controller
{


    public function addpost(){
        return view("admin.add-post");
    }


    public function createpost(Request $request){
        $post = new Post();
        $post->post_title=$request->title;
        $post->description=$request->description;

        $image = $request->image;
        $imagename = time().'.'.$image->getClientOriginalExtension();

        $post->image=$imagename;

        $post->user_name=Auth::user()->name;
        $post->user_id=Auth::user()->id;
        // dd($post);
        $post->save();
        if($post->save()){
            $request->image->move('img',$imagename);
            return redirect()->route('admin.addpost')->with("status","Post Added Successfully");
        }
    }

    public function allposts(){
        $posts =Post::all();
        return view('admin.allposts', compact('posts'));
    }



    public function updatePost($id){
        $post = Post::findOrFail($id);
        return view('admin.updatepost', compact('post'));
    }




    public function postupdate(Request $request,$id){

        // dd($id);
        $post = Post::findOrFail($id);

        $post->post_title=$request->title;
        $post->description=$request->description;
        $image = $request->image;


        if($image = $request->image){
            // remove the previus image
            if($post->image && file_exists(public_path('img/'.$post->image))){
                unlink(public_path('img/'.$post->image));
            }
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $post->image=$imagename;

        }


        $post->user_name=Auth::user()->name;
        $post->user_id=Auth::user()->id;
        // dd($post);
        $post->save();
        if($image = $request->image && $post->save()){
            $request->image->move('img',$imagename);
        }
        return redirect()->route('admin.allposts')->with("status","Post Updated Successfully");
    }



    public function deletepost($id){
        // dd($id);
        $post =Post::findOrFail($id);
        return view('admin.deletepost', compact('post'));
    }

    public function postDelete(Request $request , $id){
        $post =Post::findOrFail($id);
        if($request->id == $post->id){
            if($post->image && file_exists(public_path('img/'.$post->image))){
            unlink(public_path('img/'.$post->image));
            $post->delete();
        }
        }else{
            return redirect()->back()->with("danger","Post id does not match");
        }

        return redirect()->route('admin.allposts')->with("danger","Post Deleted Successfully");
    }


}
