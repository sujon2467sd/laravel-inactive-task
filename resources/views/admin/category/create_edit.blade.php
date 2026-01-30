@extends('admin.master')
@section('title', 'category')
@section('admin_content')


<div class="container">



    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Components</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Starter Page</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('admin.category.index') }}" type="button" class="btn btn-primary">Category
                    List</a>
                {{-- <button type="button"
                    class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split"
                    data-bs-toggle="dropdown"> <span class="visually-hidden">Toggle Dropdown</span>
                </button> --}}
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end"> <a class="dropdown-item"
                        href="javascript:;">Action</a>
                    <a class="dropdown-item" href="javascript:;">Another action</a>
                    <a class="dropdown-item" href="javascript:;">Something else here</a>
                    <div class="dropdown-divider"></div> <a class="dropdown-item" href="javascript:;">Separated
                        link</a>
                </div>
            </div>
        </div>
    </div>
    <!--end breadcrumb-->
    <div class="row">
        <form action="{{ isset($item) ? route('admin.category.update', $item->id) : route('admin.category.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if (isset($item))
            @method('PUT')
            @endif

            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-4">
                            <h5 class="mb-3"> Category Name</h5>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                                value="{{ old('name', $item->name ?? '') }}" placeholder="write title here....">
                            @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <h5 class="mb-3"> Description</h5>
                            <textarea class="form-control @error('description') is-invalid @enderror" cols="4" rows="6"
                                name="description"
                                placeholder="write a description here..">{{ old('description', $item->description ?? '') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <h5 class="mb-3">Display images</h5>
                            <input id="fancy-file-upload" class="form-control @error('image') is-invalid @enderror"
                                type="file" name="image" accept=".jpg, .png, image/jpeg, image/png">
                            <small class="text-muted d-block mt-2">Supported formats: JPG, PNG, GIF (Max:
                                5MB)</small>
                            @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            @if (isset($item) && $item->image)
                            <div class="mt-3">
                                <p class="mb-2"><strong>Current Image:</strong></p>
                                <img src="{{ asset($item->image) }}" alt="Current image"
                                    style="max-width: 200px; max-height: 200px; border-radius: 5px;">
                            </div>
                            @endif
                        </div>


                        <div class="account-list-item d-flex align-items-center gap-3">
                            <h5 class="mb-3">Status</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>

                    </div>
                </div>
            </div>

        </form>


    </div>
    <!--end row-->

</div>




@endsection