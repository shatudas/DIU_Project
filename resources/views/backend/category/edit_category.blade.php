@extends('backend.layouts.master')
@section('content')

<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h4 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-edit text-primary"></i> Manage Category
          </h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">Edit Category</li>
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

          <div class="card shadow-sm rounded-3 border-0">

            <!-- Card Header -->
            <div class="card-header bg-primary text-white rounded-3">
              <h5 class="mb-0">
                <i class="fas fa-edit"></i> Edit Category
                <a href="{{ route('category.view') }}"
                   class="btn btn-light btn-sm float-right rounded-3 shadow-sm">
                  <i class="fa fa-list"></i> Category List
                </a>
              </h5>
            </div>

            <!-- Card Body -->
            <div class="card-body p-4">

              <form method="POST"
                    action="{{ route('category.update',$editdata->id) }}"
                    enctype="multipart/form-data"
                    id="myForm">
                    @csrf

                <!-- Category Name -->
                <div class="form-group mb-4">
                  <label class="font-weight-bold">
                    Category Name <span class="text-danger">*</span>
                  </label>
                  <input type="text"
                         name="name"
                         class="form-control rounded-3 @error('name') is-invalid @enderror"
                         value="{{ old('name',$editdata->name) }}"
                         placeholder="Enter Category Name">

                  @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Image -->
                <div class="form-group mb-4">
                  <label class="font-weight-bold">Category Image</label>

                  <div class="row align-items-center">
                    <div class="col-md-7">
                      <input type="file"
                             name="image"
                             class="form-control rounded-3 @error('image') is-invalid @enderror"
                             id="image">

                      @error('image')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-5 text-center">
                      <div class="border rounded-3 p-2 shadow-sm">
                        <img id="showImage"
                             src="{{ !empty($editdata->image)
                              ? url('upload/category_image/'.$editdata->image)
                              : url('upload/No-image.jpg') }}"
                             class="img-fluid rounded-3"
                             style="height:110px; object-fit:cover;">
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Status -->
                <div class="form-group mb-4">
                  <label class="font-weight-bold">
                    Status <span class="text-danger">*</span>
                  </label>
                  <select name="status"
                          class="form-control rounded-3 @error('status') is-invalid @enderror">
                    <option value="">Select Status</option>
                    <option value="1" {{ old('status',$editdata->status) == 1 ? 'selected' : '' }}>Publish</option>
                    <option value="0" {{ old('status',$editdata->status) == 0 ? 'selected' : '' }}>Draft</option>
                  </select>

                  @error('status')
                    <span class="invalid-feedback">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Submit -->
                <div class="text-right mt-4">
                  <button type="submit"
                          class="btn btn-primary px-4 shadow-sm rounded-3">
                    <i class="fas fa-save"></i> Update Category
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
      let reader = new FileReader();
      reader.onload = function(e){
          $('#showImage').attr('src', e.target.result);
      }
      reader.readAsDataURL(e.target.files[0]);
  });

  $('#myForm').validate({
      rules: {
          name: { required: true },
          status: { required: true }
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
});
</script>

@endsection