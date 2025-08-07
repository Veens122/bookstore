@extends('layouts.admin_app')


@section('content')
<div class="content-inner container-fluid pb-0" id="page_layout">
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">User List</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="custom-table-effect table-responsive custom-table-search user-table">
                            <table class=" mb-0 table table-bordered" id="datatable" data-toggle="data-table1">
                                <thead class="">
                                    <tr class="bg-white">
                                        <th scope="col" class="border-bottom bg-primary text-white">Profile</th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Name </th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Contact</th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Email</th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Country</th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Status</th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Company</th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Join Date</th>
                                        <th scope="col" class="border-bottom bg-primary text-white">Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $user)
                                    <tr>
                                        <td><img src="../assets/images/avatars/01.jpg"
                                                class="rounded img-fluid avatar-40" alt=""></td>
                                        <td>{{ $user->name }}</td>
                                        <td>(760) 756 7568</td>
                                        <td>annasthesia@gmail.com</td>
                                        <td>USA</td>
                                        <td>Active</td>
                                        <td>Acme Corporation</td>
                                        <td>2019/12/01</td>
                                        <td>
                                            <div class="d-flex gap-2 align-items-center">
                                                <form action="{{ route('user.ban', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="btn btn-primary-subtle px-1 py-1 rounded d-flex"
                                                        data-toggle="tooltip" data-placement="top" title="Ban">
                                                        <!-- <i class="ph ph-user-plus"></i> -->
                                                        Ban
                                                    </button>
                                                </form>

                                                <a class="btn btn-danger-subtle px-1 py-1 rounded d-flex"
                                                    data-toggle="tooltip" data-placement="top" title="Delete" href="#">
                                                    <i class="ph ph-trash"></i>
                                                </a>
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
</div>

@endsection