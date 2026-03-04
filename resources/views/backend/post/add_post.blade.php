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
            <li class="breadcrumb-item active">Add Blog</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-7">

          <div class="card shadow border-0 rounded-0">

            <!-- Card Header -->
            <div class="card-header text-white rounded-0"
                 style="background: linear-gradient(45deg,#007bff,#0056b3);">
              <h5 class="mb-0">
                <i class="fas fa-plus-circle"></i> Add Blog
                <a href="{{ route('blog.view') }}"
                   class="btn btn-light btn-sm float-right shadow-sm">
                  <i class="fa fa-list"></i> Blog List
                </a>
              </h5>
            </div>

            <!-- Card Body -->
            <div class="card-body p-4">

              <form method="POST"
                    action="{{ route('blog.store') }}"
                    enctype="multipart/form-data"
                    id="myForm">
                @csrf

                <!-- Category -->
                <div class="form-group mb-3">
                  <label class="font-weight-bold">Category <span class="text-danger">*</span></label>
                  <select name="category_slug"
                          class="form-control @error('category_slug') is-invalid @enderror" >
                    <option value="">Select Category</option> {{-- Important: value="" --}}
                    @foreach($alldata as $data)
                      <option value="{{ $data->slug }}" {{ old('category_slug') == $data->slug ? 'selected' : '' }}>
                        {{ $data->name }}
                      </option>
                    @endforeach
                  </select>
                  @error('category_slug')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Title -->
                <div class="form-group mb-3">
                  <label class="font-weight-bold">Title <span class="text-danger">*</span></label>
                  <input type="text"
                         name="title"
                         class="form-control @error('title') is-invalid @enderror"
                         placeholder="Enter Blog Title"
                         value="{{ old('title') }}" required>
                  @error('title')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Details -->
                <div class="form-group mb-3">
                  <label class="font-weight-bold">Details <span class="text-danger">*</span></label>
                  <textarea name="detalis"
                            id="summernote"
                            class="form-control @error('detalis') is-invalid @enderror"
                            rows="6" required>{{ old('detalis') }}</textarea>
                  @error('detalis')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Image -->
                <div class="form-group mb-3">
                  <label class="font-weight-bold">Blog Image <span class="text-danger">*</span></label>
                  <div class="row align-items-center">
                    <div class="col-md-8">
                      <input type="file"
                             name="image"
                             class="form-control @error('image') is-invalid @enderror"
                             id="image" required>
                      @error('image')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                      @enderror
                    </div>
                    <div class="col-md-4 text-center">
                      <img id="showImage"
                           src="{{ url('upload/No-image.jpg') }}"
                           class="img-fluid border rounded shadow-sm"
                           style="height:100px; object-fit:cover;">
                    </div>
                  </div>
                </div>

                <!-- Status -->
                <div class="form-group mb-4">
                  <label class="font-weight-bold">Status <span class="text-danger">*</span></label>
                  <select name="status"
                          class="form-control @error('status') is-invalid @enderror" required>
                    <option value="">Select Status</option>
                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Publish</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Draft</option>
                  </select>
                  @error('status')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Submit -->
                <div class="text-right">
                  <button type="submit" class="btn btn-primary px-4 shadow-sm">
                    <i class="fas fa-save"></i> Save Blog
                  </button>
                </div>

              </form>

            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

</div>

{{-- Scripts --}}
<script>
$(document).ready(function () {

  // Image preview
  $('#image').change(function(e){
      let reader = new FileReader();
      reader.onload = function(e){
          $('#showImage').attr('src', e.target.result);
      }
      reader.readAsDataURL(e.target.files[0]);
  });

  // Summernote Init
  $('#summernote').summernote({
      height: 200
  });

  // jQuery Validation
  $('#myForm').validate({
      rules: {
          title: { required: true },
          detalis: { required: true },
          image: { required: true },
          status: { required: true }
      },
      messages: {
          title: { required: "Title is required" },
          detalis: { required: "Details are required" },
          image: { required: "Please upload an image" },
          status: { required: "Please select status" }
      },
      errorElement: 'span',
      errorClass: 'invalid-feedback',
      errorPlacement: function(error, element) {
          if(element.prop("tagName") === "SELECT") {
              error.insertAfter(element);
          } else {
              error.insertAfter(element);
          }
      },
      highlight: function(element) {
          $(element).addClass('is-invalid');
      },
      unhighlight: function(element) {
          $(element).removeClass('is-invalid');
      }
  });

});
</script>

@endsection