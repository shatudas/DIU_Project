@extends('frontend.index')
@section('home_page')


<!-- ======= Blog Section ======= -->

<section id="hero" class="hero d-flex align-items-center">
  <div class="container">
    <div class="row gy-4 justify-content-between">
      <div class="col-lg-6 d-flex flex-column justify-content-center">

        <form action="{{route('search')}}" method="get"
              class="form-search d-flex mb-3">
          @csrf
          <input type="text" name="search"
                 class="form-control"
                 placeholder="Search Blog">
          <button type="submit"
                  class="btn btn-primary ms-2">
            Search
          </button>
        </form>

      </div>

      <div class="col-lg-5 hero-img">
        <img src="{{ asset('frontend') }}/assets/img/hero-img.svg"
             class="img-fluid" alt="">
      </div>
    </div>
  </div>
</section>


<section class="blog-top-section py-3" style="color:black;">

 
   <div class="container my-5">
    <div class="row g-4">
      
    <!-- Left side: Blog Cards -->
      <div class="col-lg-8 col-md-12">
        <div class="row g-4">

          <!-- Blog Card 1 -->
          @foreach($alldata as $blog)
          <div class="col-md-12">
            <div class="blog-card d-flex shadow-sm">
              <div class="blog-img">
                <img src="{{ asset('upload/blog_image/'.$blog->image) }}" alt="{{ asset('upload/blog_image/'.$blog->image) }}">
              </div>
              <div class="blog-content">
                  
                <div class="blog-meta">

                  <small>
                    <i class="fa fa-user"></i>
                    {{ @$blog->user->name }}
                  </small>
                  <small style="float: right">
                    <i class="fa fa-calendar"></i>
                    {{ date('d-M-Y', strtotime($blog->created_at)) }}
                  </small>
                </div>


                  <h4 class="blog-title">
                    <a href="{{ route('single_page',$blog->slug) }}">
                      {{ $blog->title }}
                    </a>
                  </h4>
                          
                
                  @php
                  $DetailsData = strip_tags($blog->detalis);
                  $replaceData = str_replace('&nbsp;', ' ', $DetailsData);
                  $mainDetails = substr($replaceData,0,300);
                  @endphp

                <p class="blog-text" style="text-align: justify;">
                    {!! $mainDetails !!}..
                </p>

                <a href="{{ route('single_page',$blog->slug) }}" class="btn btn-outline-primary btn-sm" >Read More</a>
              </div>
            </div>
          </div>
          @endforeach

        </div>

        <div class="d-flex pt-3" style="float: right;">
            {!! $alldata->links() !!}
        </div>

      </div>

      <!-- Right side: Sidebar -->
      <div class="col-lg-4 col-md-12">


        <!-- Category -->
        <div class="sidebar p-4 shadow-sm rounded-3 bg-white mb-4">
          <h5 class="sidebar-title mb-3 border-bottom pb-2 text-primary">
            <i class=""></i> Categories
          </h5>

          @foreach($categorys as $category)
          <div class="sidebar-post d-flex align-items-center mb-3">
            <img src="{{ asset('upload/category_image/'.$category->image) }}" 
                  alt="" 
                  class="sidebar-img me-3" 
                  style="width:70px; height:70px; border-radius:8px; object-fit:cover;">
            <div>
              <p class="sidebar-text mb-1 fw-semibold">
                <a href="{{ route('category_blog',$category->slug) }}" class="text-decoration-none text-dark hover-link">
                  {{ $category->name }}
                </a>
              </p>
            </div>
          </div>
          @endforeach
        </div>


        <!-- Most Viewed Posts Card -->
        <div class="sidebar p-4 shadow-sm rounded-3 bg-white mb-4">
          <h5 class="sidebar-title mb-3 border-bottom pb-2 text-primary">
            <i class=""></i> Most Viewed Posts
          </h5>

          @foreach($most_viewed as $post)
          <div class="sidebar-post d-flex align-items-center mb-3">
            <img src="{{ asset('upload/blog_image/'.$post->image) }}" 
                  alt="{{ $post->title }}" 
                  class="sidebar-img me-3" 
                  style="width:70px; height:70px; border-radius:8px; object-fit:cover;">
            <div>
              <p class="sidebar-text mb-1 fw-semibold">
                <a href="{{ route('single_page',$blog->slug) }}" 
                    class="text-decoration-none text-dark hover-link">
                  {{ Str::limit($post->title, 45) }}
                </a>
              </p>
              <small class="text-muted">
                <i class="bi bi-calendar-event"></i> {{ $post->updated_at->format('M d, Y') }}
              </small>
            </div>
          </div>
          @endforeach
        </div>


        <!-- Recent Posts Card -->
        <div class="sidebar p-4 shadow-sm rounded-3 bg-white">
          <h5 class="sidebar-title mb-3 border-bottom pb-2 text-primary">
            <i class=""></i> Recent Posts
          </h5>

          @foreach($recent_blogs as $recent)
          <div class="sidebar-post d-flex align-items-center mb-3">
            <img src="{{ asset('upload/blog_image/'.$recent->image) }}" 
                  alt="{{ $recent->title }}" 
                  class="sidebar-img me-3" 
                  style="width:70px; height:70px; border-radius:8px; object-fit:cover;">
            <div>
              <p class="sidebar-text mb-1 fw-semibold">
                <a href="{{ route('single_page',$blog->slug) }}" 
                    class="text-decoration-none text-dark hover-link">
                  {{ Str::limit($recent->title, 45) }}
                </a>
              </p>
              <small class="text-muted">
                <i class="bi bi-calendar-event"></i> {{ $recent->updated_at->format('M d, Y') }}
              </small>
            </div>
          </div>
          @endforeach
        </div>

      </div>
    </div>
   </div>

</section>

<style>


/* Blog Card */
.blog-card {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.3s ease-in-out;
  min-height: 180px;
}

.blog-card:hover {
  box-shadow: 0 8px 20px rgba(98, 117, 183, 0.1);
}

.blog-img {
  flex: 0 0 40%;
  overflow: hidden;
  border-top-left-radius: 12px;
  border-bottom-left-radius: 12px;
}

.blog-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
}

.blog-card:hover .blog-img img {
  transform: scale(1.1);
}


.blog-content {
  padding: 20px;
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: flex-start; /* Title & text start e thakbe */
}

.blog-title {
  font-size: 1rem;
  font-weight: 600;
  color: #333;
  margin-bottom: 5px; /* Title ar text er majhe gap */
}

.blog-text {
  color: #666;
  font-size: 0.9rem;
  line-height: 1.4;
  margin-bottom: 10px; /* Text ar button er majhe gap */
  text-align: left;
}

.btn-outline-primary {
  align-self: flex-start; /* Button always text er niche, left aligned */
  border-radius: 20px;
  font-size: 0.85rem;
  padding: 5px 14px;
  transition: all 0.3s ease;
}


.btn-outline-primary:hover {
  background: #007bff;
  color: #fff;
}

/* Sidebar */
.sidebar {
  background: #fff;
  border-radius: 12px;
}

.sidebar-title {
  font-weight: 600;
  color: #333;
  border-bottom: 2px solid #007bff;
  display: inline-block;
  padding-bottom: 4px;
}

.sidebar-post {
  transition: all 0.3s ease;
}

.sidebar-post:hover {
  transform: translateX(5px);
}

.sidebar-img {
  width: 60px;
  height: 60px;
  border-radius: 8px;
  object-fit: cover;
}

.sidebar-text {
  font-size: 0.9rem;
  font-weight: 500;
  color: #333;
}

.text-muted {
  font-size: 0.8rem;
}

</style>



@endsection