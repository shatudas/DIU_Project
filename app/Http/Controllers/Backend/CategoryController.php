<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\category;
use Auth;
use Str;

class CategoryController extends Controller
{
  
    //------add------//
    public function view(){
        $data['alldata'] = category::all();
        return view('backend.category.view_category',$data);
    }


    //------add------//
    public function add(){
        return view('backend.category.add_category');
    }


    //------store-------//
    public function store(Request $request)
    {
        $this->validate($request,[
        'name'        =>'required',
        'status'      =>'required'
        ]);

        $data = new category();
        $data->name         =$request->name;
        $data->status       =$request->status;
        $data->slug         = Str::slug($request->name);
        $data->created_by   = Auth::User()->id;

        if($request->file('image'))
        {
            $file = $request->file('image');
            $filename = 'IMG_'.date('YmdHis').'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/category_image'),$filename);
            $data['image'] = $filename;
        }

        $data->save();
        return redirect()->route('category.add')->with('success','Data Insert Successfully');
    }



    //------edit-----//
    public function edit($id)
    {
        $data['editdata']=category::find($id);
        return view('backend.category.edit_category',$data);
    }



  //-----update------//
   public function update(Request $request,$id)
   {

        $this->validate($request,[
        'name'        =>'required',
        'status'      =>'required'
        ]);
 
        $data = category::find($id);
        $data->name         =$request->name;
        $data->status       =$request->status;
        $data->slug         = Str::slug($request->name);
        $data->created_by   = Auth::User()->id;

    if($request->file('image'))
    {
        $file = $request->file('image');
        @unlink(public_path('upload/category_image/'.$data->image));
        $filename = 'IMG_'.date('YmdHis').'.'.$file->getClientOriginalExtension();
        $file->move(public_path('upload/category_image'),$filename);
        $data['image']=$filename;
    }

        $data->save();
        return redirect()->route('category.view')->with('success','Date Update Successfully');
    }



    //------inactive------//
    public function inactive($id)
    {
        category::find($id)->where('id',$id)->update(['status'=>0]);
        return redirect()->back();
    }



    //----------active------//
    public function active($id)
    {
        category::find($id)->where('id',$id)->update(['status'=>1]);
        return redirect()->back();
    }


   //-----delete------//
   public function delete($id)
   {
        $user = category::find($id);
        if(file_exists('upload/category_image/' .$user->image) AND !empty($user->image))
        {
        @unlink('upload/category_image/' .$user->image);
        }
        $user->delete();
        return redirect()->route('category.view')->with('success','Data Deleted Successfully');
   }


   
}
