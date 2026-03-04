<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use Auth;
use Str;

class PostController extends Controller
{
    //------ View All Posts ------//
    public function view()
    {
        $data['alldata'] = Post::all();
        return view('backend.post.view_post', $data);
    }

    //------ Add Post Form ------//
    public function add()
    {
        $data['alldata'] = Category::where('status', '1')->get();
        return view('backend.post.add_post', $data);
    }

    //------ Store Post ------//
    public function store(Request $request)
    {
        $this->validate($request, [
            'category_slug' => 'required',
            'title'         => 'required|unique:posts,title',
            'detalis'       => 'required',
            'status'        => 'required'
        ]);


        

        $data = new Post();
        $data->category_slug = $request->category_slug;
        $data->title         = $request->title;
        $data->detalis       = $request->detalis;
        $data->status        = $request->status;
        $data->slug          = Str::slug($request->title);
        $data->created_by    = Auth::user()->id;
        $data->view          = 0;

        if ($request->file('image')) {
            $file = $request->file('image');
            $filename = 'IMG_' . date('YmdHis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/blog_image'), $filename);
            $data->image = $filename;
        }

        $data->save();

        return redirect()->route('blog.add')->with('success', 'Data Inserted Successfully');
    }

    //------ Edit Post ------//
    public function edit($id)
    {
        $data['alldata'] = Category::where('status', '1')->get();
        $data['editdata'] = Post::find($id);
        return view('backend.post.edit_post', $data);
    }

    //------ Update Post ------//
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'category_slug' => 'required',
            'title'         => 'required',
            'detalis'       => 'required',
            'status'        => 'required',
        ]);

        $data = Post::find($id);
        $data->category_slug = $request->category_slug;
        $data->title         = $request->title;
        $data->detalis       = $request->detalis;
        $data->status        = $request->status;
        $data->slug          = Str::slug($request->title);
        $data->created_by    = Auth::user()->id;

        if ($request->file('image')) {
            if (!empty($data->image) && file_exists(public_path('upload/blog_image/' . $data->image))) {
                @unlink(public_path('upload/blog_image/' . $data->image));
            }

            $file = $request->file('image');
            $filename = 'IMG_' . date('YmdHis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/blog_image'), $filename);
            $data->image = $filename;
        }

        $data->save();

        return redirect()->route('blog.view')->with('success', 'Data Updated Successfully');
    }

    //------ Make Post Inactive ------//
    public function inactive($id)
    {
        Post::where('id', $id)->update(['status' => 0]);
        return redirect()->back();
    }

    //------ Make Post Active ------//
    public function active($id)
    {
        Post::where('id', $id)->update(['status' => 1]);
        return redirect()->back();
    }

    //------ Delete Post ------//
    public function delete($id)
    {
        $post = Post::find($id);

        if (!empty($post->image) && file_exists(public_path('upload/blog_image/' . $post->image))) {
            @unlink(public_path('upload/blog_image/' . $post->image));
        }

        $post->delete();

        return redirect()->route('blog.view')->with('success', 'Data Deleted Successfully');
    }
}