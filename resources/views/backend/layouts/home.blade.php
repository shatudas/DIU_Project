@extends('backend.layouts.master')
@section('content')

<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h5 class="m-0 font-weight-bold text-dark">Dashboard</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- Users Card -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="card shadow-sm rounded-0 border-left-info">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-1">
                                    <span class="badge badge-info rounded-circle px-3 py-2" style="font-size:1.5rem;">
                                        {{ $totalUsers }}
                                    </span>
                                </h3>
                                <p class="mb-0 font-weight-bold text-dark">Total Users</p>
                            </div>
                            <div class="icon text-info" style="font-size: 2.5rem;">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-light text-center text-muted" style="visibility: hidden;">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Posts Card -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="card shadow-sm rounded-0 border-left-success">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-1">
                                    <span class="badge badge-success rounded-circle px-3 py-2" style="font-size:1.5rem;">
                                        {{ $totalPosts }}
                                    </span>
                                </h3>
                                <p class="mb-0 font-weight-bold text-dark">Total Posts (Published)</p>
                            </div>
                            <div class="icon text-success" style="font-size: 2.5rem;">
                                <i class="fas fa-file-alt"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-light text-center text-muted">
                            <a href="{{ route('blog.view') }}" class="text-decoration-none text-dark font-weight-bold">
                                More info <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Categories Card -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="card shadow-sm rounded-0 border-left-warning">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-1">
                                    <span class="badge badge-warning rounded-circle px-3 py-2" style="font-size:1.5rem;">
                                        {{ $totalCategories }}
                                    </span>
                                </h3>
                                <p class="mb-0 font-weight-bold text-dark">Total Categories (Active)</p>
                            </div>
                            <div class="icon text-warning" style="font-size: 2.5rem;">
                                <i class="fas fa-folder"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-light text-center text-muted">
                            <a href="{{ route('category.view') }}" class="text-decoration-none text-dark font-weight-bold">
                                More info <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

@endsection   