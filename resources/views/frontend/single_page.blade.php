@extends('frontend.index')
@section('home_page')

  <section id="hero" class="hero d-flex align-items-center">
    <div class="container">
      <div class="row gy-4 d-flex justify-content-between">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">

          <form action="{{route('search')}}" method="get" class="form-search d-flex align-items-stretch mb-3" data-aos="fade-up" data-aos-delay="200">
           @csrf
            <input type="text" name="search" class="form-control" placeholder="Search Blog">
            <button type="submit" class="btn btn-primary">Search</button>
          </form>
        </div>
        <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
          <img src="{{ asset('frontend') }}/assets/img/hero-img.svg" class="img-fluid mb-3 mb-lg-0" alt="">
        </div>
      </div>
    </div>
  </section>


	 <section id="service-details" class="service-details" style="background-color:#FFFBF5; ">
	  <div class="container" data-aos="fade-up">
	   <div class="row gy-4">
	    
	    

	    <div class="col-lg-8 services-list bg-white" >

	     <center><img src="{{url('upload/blog_image/'.$single_post->image)}}" alt="" class="img-fluid services-img" ></center>
	      
       <div class="d-flex justify-content-between align-items-center pb-4 pt-3 small text-muted">

        <!-- Left Side -->
        <div>
            <i class="fa fa-user"></i> {{ $single_post['user']['name'] }}
            &nbsp; | &nbsp;
            <i class="fa fa-eye"></i> {{ $single_post->view }}
        </div>

        <!-- Right Side -->
        <div>
            <i class="fa fa-calendar"></i>
            {{ date('d-M-Y', strtotime($single_post->created_at)) }}
        </div>

        </div>

	     <h3>{{ $single_post->title }}</h3>
	     <p>{!! $single_post->detalis !!}</p>  
	    </div>

	    <!-- Right side: Sidebar -->
      <div class="col-lg-4 col-md-12">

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
              <a href="{{ route('single_page',$post->slug) }}" 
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
              <a href="{{ route('single_page',$recent->slug) }}" 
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

@endsection