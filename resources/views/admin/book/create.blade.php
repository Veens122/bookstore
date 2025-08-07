@extends('layouts.admin_app')

@section('content')

<div class="content-inner container-fluid pb-0" id="page_layout">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center position-relative">
                    <div class="iq-header-title">
                        <h4 class="mb-0">Add New Books</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label>Title:</label>
                            <input type="text"
                                class="form-control p-2 bg-white border @error('title') is-invalid @enderror"
                                name="title" value="{{ old('title') }}">
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Book Category:</label>
                            <select class="select2-basic-single @error('category_id') is-invalid @enderror"
                                name="category_id">
                                <option selected disabled>Select Category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Book Author:</label>
                            <input type="text" name="authors"
                                class="form-control p-2 bg-white border @error('authors') is-invalid @enderror"
                                value="{{ old('authors') }}">
                            @error('authors')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>ISBN:</label>
                            <input type="text" name="isbn"
                                class="form-control p-2 bg-white border @error('isbn') is-invalid @enderror"
                                value="{{ old('isbn') }}">
                            @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Quantity:</label>
                            <input type="text" name="quantity"
                                class="form-control p-2 bg-white border @error('quantity') is-invalid @enderror"
                                value="{{ old('quantity') }}">
                            @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Price:</label>
                            <input type="text" name="price"
                                class="form-control p-2 bg-white border @error('price') is-invalid @enderror"
                                value="{{ old('price') }}">
                            @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="cover_image">Book Cover Image:</label>
                            <input type="file"
                                class="form-control p-2 bg-white border @error('cover_image') is-invalid @enderror"
                                id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/jpg,image/gif"
                                placeholder="Upload a cover image (JPEG, PNG, JPG, GIF)">
                            @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Publication Year:</label>
                            <input type="text" class="form-control p-2 bg-white border" name="publication_year"
                                value="{{ old('publication_year') }}">
                        </div>

                        <div class="form-group">
                            <label>Publisher:</label>
                            <input type="text" class="form-control p-2 bg-white border" name="publisher"
                                value="{{ old('publisher') }}">
                        </div>

                        <div class="form-group">
                            <label>Edition:</label>
                            <input type="text" class="form-control p-2 bg-white border" name="edition"
                                value="{{ old('edition') }}">
                        </div>

                        <div class="form-group">
                            <label>Pages:</label>
                            <input type="text" class="form-control p-2 bg-white border" name="pages"
                                value="{{ old('pages') }}">
                        </div>

                        <div class="form-group">
                            <label>Description:</label>
                            <textarea class="form-control bg-white border" name="description"
                                rows="4">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-danger">Reset</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection