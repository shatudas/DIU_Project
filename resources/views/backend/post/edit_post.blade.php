@extends('backend.layouts.master')
@section('content')

<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5 class="m-0">Manage Blog</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit Blog</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-7">

                    <div class="card shadow border-0 rounded-0">
                        <!-- Card Header -->
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                Edit Blog
                                <a href="{{ route('blog.view') }}" class="btn btn-outline-light btn-sm float-right rounded-0">
                                    <i class="fa fa-list"></i> Blog List
                                </a>
                            </h5>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <form method="POST" action="{{ route('blog.update', $editdata->id) }}" enctype="multipart/form-data" id="myForm">
                                @csrf
                                <div class="form-row">

                                    <!-- Category -->
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Category <span class="text-danger">*</span></label>
                                        <select name="category_slug" class="form-control form-control-sm @error('category_slug') is-invalid @enderror rounded-0">
                                            <option value="">Select Category</option>
                                            @foreach($alldata as $data)
                                                <option value="{{ $data->slug }}"
                                                    {{ (old('category_slug', $editdata->category_slug) == $data->slug) ? 'selected' : '' }}>
                                                    {{ $data->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_slug')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Blog Title -->
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Title <span class="text-danger">*</span></label>
                                        <input type="text" name="title" class="form-control form-control-sm rounded-0 @error('title') is-invalid @enderror"
                                               placeholder="Blog Title" value="{{ old('title', $editdata->title) }}">
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Details -->
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Details <span class="text-danger">*</span></label>
                                        <textarea name="detalis" class="form-control form-control-sm rounded-0 @error('detalis') is-invalid @enderror" id="summernote">{!! old('detalis', $editdata->detalis) !!}</textarea>
                                        @error('detalis')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Image Upload -->
                                    <div class="form-group col-md-8">
                                        <label class="font-weight-bold">Image</label>
                                        <input type="file" name="image" class="form-control form-control-sm rounded-0 @error('image') is-invalid @enderror" id="image">
                                        @error('image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Image Preview -->
                                    <div class="form-group col-md-4">
                                        <img id="showImage"
                                             src="{{ !empty($editdata->image) ? url('upload/blog_image/'.$editdata->image) : url('upload/No-image.jpg') }}"
                                             class="img-fluid rounded shadow-sm"
                                             style="width:120px; height:100px; object-fit:cover; float:right;">
                                    </div>

                                    <!-- Status -->
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Status <span class="text-danger">*</span></label>
                                        <select name="status" class="form-control form-control-sm rounded-0 @error('status') is-invalid @enderror">
                                            <option value="">Select Status</option>
                                            <option value="1" {{ old('status', $editdata->status) == "1" ? 'selected' : '' }}>Publish</option>
                                            <option value="0" {{ old('status', $editdata->status) == "0" ? 'selected' : '' }}>Draft</option>
                                        </select>
                                        @error('status')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="form-group col-md-12">
                                        <input type="submit" value="Update" class="btn btn-primary btn-md rounded-0 shadow-sm">
                                    </div>

                                </div>
                            </form>
                        </div> <!-- /.card-body -->

                    </div> <!-- /.card -->
                </div> <!-- /.col-7 -->
            </div> <!-- /.row -->
        </div> <!-- /.container-fluid -->
    </section> <!-- /.content -->

</div> <!-- /.content-wrapper -->

<!-- jQuery Form Validation -->
<script>
$(function () {
    $('#myForm').validate({
        rules: {
            category_slug: { required: true },
            title: { required: true },
            detalis: { required: true },
            status: { required: true },
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }
    });
});
</script>

@endsection   