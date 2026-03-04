@extends('backend.layouts.master')

@section('content')
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h4 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-blog text-primary"></i> Manage Blog
                    </h4>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active">Blog List</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card shadow border-0">

                <!-- Card Header -->
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        Blog List
                        <a href="{{ route('blog.add') }}" class="btn btn-primary btn-sm float-right shadow-sm">
                            <i class="fa fa-plus-circle"></i> Add Blog
                        </a>
                    </h5>
                </div>

                <!-- Card Body -->
                <div class="card-body table-responsive p-3">

                    <table id="example1" class="table table-hover table-bordered align-middle w-100">

                        <thead class="bg-light text-center">
                            <tr>
                                <th width="5%">SL</th>
                                <th width="25%">Title</th>
                                <th width="20%">Category</th>
                                <th width="15%">Author</th>
                                <th width="15%">Image</th>
                                <th width="10%">Status</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($alldata as $key => $blog)
                                <tr class="text-center">

                                    <td>{{ $key + 1 }}</td>

                                    <td class="text-left font-weight-bold">
                                        {{ $blog->title }}
                                    </td>

                                    <td class="text-left">
                                        {{ $blog['category']['name'] }}
                                    </td>

                                    <td>
                                        {{ $blog['user']['name'] ?? 'N/A' }}
                                    </td>

                                    <td>
                                        <img src="{{ !empty($blog->image) ? url('upload/blog_image/'.$blog->image) : url('upload/No-image.jpg') }}"
                                             class="img-fluid rounded shadow-sm"
                                             style="width:90px; height:65px; object-fit:cover;">
                                    </td>

                                    <!-- Status -->
                                    <td>
                                        @if($blog->status == 1)
                                            <a href="{{ route('blog.inactive', $blog->id) }}"
                                               class="badge badge-success px-3 py-2">Published</a>
                                        @else
                                            <a href="{{ route('blog.active', $blog->id) }}"
                                               class="badge badge-secondary px-3 py-2">Draft</a>
                                        @endif
                                    </td>

                                    <!-- Action Buttons -->
                                    <td>
                                        <a href="{{ route('blog.edit', $blog->id) }}"
                                           class="btn btn-sm btn-info shadow-sm">
                                           <i class="fa fa-edit"></i>
                                        </a>

                                        <a href="{{ route('blog.delete', $blog->id) }}"
                                           id="delete"
                                           class="btn btn-sm btn-danger shadow-sm">
                                           <i class="fa fa-trash"></i>
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div> <!-- /.card-body -->

            </div> <!-- /.card -->
        </div> <!-- /.container-fluid -->
    </section> <!-- /.content -->

</div> <!-- /.content-wrapper -->
@endsection