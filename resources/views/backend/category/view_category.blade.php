@extends('backend.layouts.master')
@section('content')

<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h4 class="m-0 font-weight-bold text-dark">
            <i class="fas fa-folder text-primary"></i> Manage Category
          </h4>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">Category List</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="card shadow border-0">

        <!-- Card Header -->
        <div class="card-header bg-white">
          <h5 class="mb-0">
            Category List
            <a href="{{ route('category.add') }}"
               class="btn btn-primary btn-sm float-right shadow-sm">
              <i class="fa fa-plus-circle"></i> Add Category
            </a>
          </h5>
        </div>

        <!-- Card Body -->
        <div class="card-body table-responsive p-3">

          <table id="example1"
                 class="table table-hover table-bordered align-middle"
                 style="width:100%;">

            <thead class="bg-light text-center">
              <tr>
                <th width="5%">SL</th>
                <th width="20%">Category</th>
                <th width="15%">Author</th>
                <th width="15%">Image</th>
                <th width="10%">Status</th>
                <th width="15%">Action</th>
              </tr>
            </thead>

            <tbody>
              @foreach($alldata as $key => $values)
              <tr class="text-center">

                <td>{{ $key+1 }}</td>

                <td class="text-left font-weight-bold">
                  {{ $values->name }}
                </td>

                <td>
                  {{ $values['user']['name'] }}
                </td>

                <td>
                  <img src="{{ (!empty($values->image))
                      ? url('upload/category_image/'.$values->image)
                      : url('upload/No-image.jpg') }}"
                       class="img-fluid rounded shadow-sm"
                       style="width:90px; height:65px; object-fit:cover;">
                </td>

                <!-- Status -->
                <td>
                  @if($values->status == 1)
                    <a href="{{ route('category.inactive',$values->id) }}"
                       class="badge badge-success px-3 py-2">
                       Published
                    </a>
                  @else
                    <a href="{{ route('category.active',$values->id) }}"
                       class="badge badge-secondary px-3 py-2">
                       Draft
                    </a>
                  @endif
                </td>

                <!-- Action Buttons -->
                <td>
                  <a href="{{ route('category.edit',$values->id) }}"
                     class="btn btn-sm btn-info shadow-sm">
                     <i class="fa fa-edit"></i>
                  </a>

                  <a href="{{ route('category.delete',$values->id) }}"
                     id="delete"
                     class="btn btn-sm btn-danger shadow-sm">
                     <i class="fa fa-trash"></i>
                  </a>
                </td>

              </tr>
              @endforeach
            </tbody>

          </table>

        </div>
      </div>
    </div>
  </section>

</div>

@endsection