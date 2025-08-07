@extends('layouts.admin_app')


@section('content')

<div class="content-inner container-fluid pb-0" id="page_layout">

    <div class="row ">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center position-relative">
                    <div class="iq-header-title">
                        <h4 class="mb-0">Book Lists</h4>
                    </div>
                    <div class="iq-card-header-toolbar d-flex align-items-center">
                        <a href="{{ route('books.create') }}" class="btn btn-primary view-more">Add New Book</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="custom-table-effect table-responsive custom-table-search">

                        <table class=" mb-0 table table-bordered custom-datatable-border" id="datatable"
                            data-toggle="data-table">
                            <thead class="">
                                <tr class="bg-white">
                                    <th scope="col" class="border-bottom bg-primary text-white">No</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Book Image</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Book Name</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Book Catrgory</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Book Author</th>
                                    <th scope="col" class="border-bottom bg-primary text-white description-column">Book
                                        Description</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Book Price</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Book pdf</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trashedBooks as $index => $book)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        @if($book->cover_image)
                                        <img src="{{ asset('uploads/book-covers/' . $book->cover_image) }}"
                                            class="img-fluid rounded" alt="">

                                        @else
                                        <p class="d-flex align-items-center">No cover image</p>
                                        @endif
                                    </td>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->category->name ?? 'N/A' }}</td>
                                    <td>{{ $book->authors }}</td>
                                    <td class="description-column">{{ $book->description }}</td>
                                    <td>${{ $book->price }}</td>
                                    <td>
                                        @if($book->pdf)
                                        <a href="{{ asset('storage/' . $book->pdf) }}" target="_blank">
                                            <i class="ri ri-file-fill text-secondary font-size-18"></i>
                                        </a>
                                        @else
                                        <span class="text-muted">No PDF</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 align-items-center list-user-action">
                                            <a class="bg-success-subtle rounded" data-toggle="tooltip"
                                                data-placement="top" title="Edit"
                                                href="{{ route('books.edit', $book->id) }}">
                                                <i class="ph ph-pencil-simple text-success custom-ph-icons"></i>
                                            </a>

                                            <form id="delete-form-{{ $book->id }}"
                                                action="{{ route('books.restore', $book->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    class="bg-primary-subtle delete-btn rounded border-0"
                                                    data-toggle="tooltip" data-placement="top" title="Delete">Restore
                                                </button>
                                            </form>

                                            <form id="delete-form-{{ $book->id }}"
                                                action="{{ route('books.force-delete', $book->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    class="bg-danger-subtle delete-btn rounded border-0"
                                                    data-toggle="tooltip" data-placement="top" title="Delete"><i
                                                        class="ph ph-trash text-danger custom-ph-icons"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>


                                </tr>
                                @empty
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>




</div>

@endsection