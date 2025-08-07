@extends('layouts.admin_app')


@section('content')

<div class="content-inner container-fluid pb-0" id="page_layout">


    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center position-relative">
                    <div class="iq-header-title">
                        <h4 class="mb-0">Edit Category</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Category Name:</label>
                            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                                class="form-control p-2 bg-white border">
                            <span class="text-danger">@error('name') {{ $message}} @enderror</span>
                        </div>

                        <div class="d-flex gap-2">
                            <a href=" {{ route ('categories.index')}}" class="btn btn-danger"> Cancel</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


</div>

@endsection