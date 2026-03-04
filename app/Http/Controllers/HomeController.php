<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Post;
use App\Models\Category;



class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Total Users
    $totalUsers = User::count();

    // Total Posts (only status = 1)
    $totalPosts = Post::where('status', 1)->count();

    // Total Categories (only status = 1)
    $totalCategories = Category::where('status', 1)->count();

    return view('backend.layouts.home', compact('totalUsers', 'totalPosts', 'totalCategories'));
    }
}
