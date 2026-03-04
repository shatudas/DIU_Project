@extends('backend.layouts.master')
@section('content')

<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h4 class="m-0 font-weight-bold text-dark">Manage Category</h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Add Category</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-8">

          <div class="card shadow-sm rounded-3 border-0">
            
            <div class="card-header bg-primary text-white rounded-3">
              <h5 class="mb-0">
                <i class="fa fa-plus-circle"></i> Add New Category
                <a href="{{ route('category.view') }}" 
                   class="btn btn-light btn-sm float-right rounded-3">
                  <i class="fa fa-list"></i> Category List
                </a>
              </h5>
            </div>

            <div class="card-body">

              <form method="POST" action="{{ route('category.store') }}" enctype="multipart/form-data" id="myForm">
                @csrf

                <!-- Category Name -->
                <div class="form-group">
                  <label><small class="font-weight-bold">Category Name</small> <span class="text-danger">*</span></label>
                  <input type="text" name="name" 
                         class="form-control form-control-sm rounded-3 @error('name') is-invalid @enderror"
                         placeholder="Enter Category Name"
                         value="{{ old('name') }}">
                  @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Status -->
                <div class="form-group">
                  <label><small class="font-weight-bold">Status</small> <span class="text-danger">*</span></label>
                  <select name="status" 
                          class="form-control form-control-sm rounded-3 @error('status') is-invalid @enderror">
                    <option value="">Select Status</option>
                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Publish</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Draft</option>
                  </select>
                  @error('status')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Image Upload -->
                <div class="form-group">
                  <label><small class="font-weight-bold">Category Image</small> <span class="text-danger">*</span></label>
                  <div class="row">
                    <div class="col-md-8">
                      <input type="file" name="image" 
                             class="form-control form-control-sm rounded-3 @error('image') is-invalid @enderror"
                             id="image">
                      @error('image')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                      @enderror
                    </div>
                    <div class="col-md-4 text-right">
                      <img id="showImage" 
                           src="{{ url('upload/No-image.jpg') }}" 
                           class="img-fluid border rounded-3"
                           style="height:100px;">
                    </div>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="form-group text-right mt-4">
                  <button type="submit" class="btn btn-primary rounded-3 px-4">
                    <i class="fa fa-save"></i> Save Category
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

{{-- Image Preview Script --}}
<script>
  $(document).ready(function () {
    $('#image').change(function(e){
      var reader = new FileReader();
      reader.onload = function(e){
        $('#showImage').attr('src', e.target.result);
      }
      reader.readAsDataURL(e.target.files[0]);
    });
  });

  // Validation
  $('#myForm').validate({
    rules: {
      name: { required: true },
      image: { required: true },
      status: { required: true },
    },
    errorElement: 'span',
    errorClass: 'invalid-feedback',
    highlight: function (element) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
      $(element).removeClass('is-invalid');
    }
  });
</script>

@endsection