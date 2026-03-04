<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\post;
use App\Models\category;
use Auth;
use Str;

class homeController extends Controller
{
  
		public function homepage()
	{
		  // Left side: All posts,
    $alldata = Post::where('status', 1)
                    ->orderBy('id', 'DESC')
                    ->paginate(5);

    // Sidebar: Most viewed posts
    $most_viewed = Post::where('status', 1)
                        ->orderBy('view', 'DESC')
                        ->limit(4)
                        ->get();

    // Sidebar: Recent posts 
    $recent_blogs = Post::where('status', 1)
                        ->whereNotIn('id', $alldata->pluck('id'))  
                        ->latest()
                        ->limit(4)
                        ->get();


				 $categorys = category::where('status', 1)
                        ->orderBy('id', 'DESC')
                        ->get();

    
    return view('frontend.home', compact('categorys' ,'alldata', 'most_viewed', 'recent_blogs'));
	}




			public function category_blog($slug)
			{
							$category = Category::where('slug', $slug)->firstOrFail();
							$posts = post::where('category_slug', $category->slug)
																				->where('status', 1)
																				->orderBy('created_at', 'DESC')
																				->paginate(10); 

							// Sidebar: Most viewed posts
    			$most_viewed = Post::where('status', 1)
                        ->orderBy('view', 'DESC')
                        ->limit(4)
                        ->get();

							// Sidebar: Recent posts 
							$recent_blogs = Post::where('status', 1)
                        ->whereNotIn('id', $posts->pluck('id'))  
                        ->latest()
                        ->limit(4)
                        ->get();

							return view('frontend.category_posts', compact('category', 'posts','most_viewed','recent_blogs'));
			}





  public function searchmethod(Request $request){
				$data = $request->search;
				$searchdata = post::where('title', 'like', '%' . $data . '%')->where('status', 1)->get();
			return view('frontend.search',compact('searchdata'));
		}



		public function single_page($slug)
    {
      // Fetch the current post
      $single_post = post::where('slug', $slug)->firstOrFail();

        // Increment view count
        $single_post->increment('view');

        $most_viewed = post::where('status', 1)
                    ->where('id', '!=', $single_post->id)
                    ->orderBy('view', 'desc')
                    ->limit(4)
                    ->get();

        $recent_blogs = post::where('status', 1)
                    ->where('id', '!=', $single_post->id)
                    ->latest()
                    ->limit(4)
                    ->get();

             return view('frontend.single_page', [
            'single_post' => $single_post,
            'most_viewed' => $most_viewed,
            'recent_blogs' => $recent_blogs,
            ]);
}

}
