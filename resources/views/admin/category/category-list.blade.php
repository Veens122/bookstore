@extends('layouts.admin_app')


@section('content')

<div class="content-inner container-fluid pb-0" id="page_layout">
    <div class="row ">


        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center position-relative">
                    <div class="iq-header-title">
                        <h4 class="mb-0"></h4>
                    </div>
                    <div class="iq-card-header-toolbar d-flex align-items-center">
                        <a href="{{ route('categories.create')}}" class="btn btn-primary">Add New
                            Category</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="custom-table-effect table-responsive custom-table-search ">
                        <table class=" mb-0 table table-bordered custom-datatable-border">
                            <thead class="">
                                <tr class="bg-white">
                                    <th scope="col" class="border-bottom bg-primary text-white">No</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Category Name
                                    </th>
                                    <th scope="col" class="border-bottom bg-primary text-white custom-column-width">Date
                                        created</th>
                                    <th scope="col" class="border-bottom bg-primary text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $index => $category)

                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->created_at->format('d M Y') }}</td>
                                    <!-- <td>

                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed rhoncus non
                                        elit a
                                        scelerisque. <br>Etiam feugiat luctus est, vel commodo odio rhoncus sit
                                        amet.
                                    </td> -->
                                    <td>
                                        <div class="d-flex gap-1 align-items-center list-user-action">
                                            <a class="bg-success-subtle   rounded" data-toggle="tooltip"
                                                data-placement="top" title="Edit"
                                                href="{{ route('categories.edit', $category->id)}}">
                                                <i class="ph ph-pencil-simple text-success custom-ph-icons"></i>
                                            </a>
                                            <form action="{{ route('category.destroy', $category->id) }}}}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">
                                                    <a class="bg-danger-subtle delete-btn rounded" data-toggle="tooltip"
                                                        data-placement="top" title="Delete" href="#">
                                                        <i class="ph ph-trash text-danger custom-ph-icons"></i>
                                                    </a>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-danger">No Category available</td>
                                </tr>

                                @endforelse


                            </tbody>
                        </table>
                        <!-- paginate -->


                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection