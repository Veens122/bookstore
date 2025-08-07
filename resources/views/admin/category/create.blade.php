<div class="content-inner container-fluid pb-0" id="page_layout">


    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center position-relative">
                    <div class="iq-header-title">
                        <h4 class="mb-0">Add New Category</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Category Name:</label>
                            <input type="text" name="name" class="form-control p-2 bg-white border">
                            <span class="text-danger">@error('name') {{ $message}} @enderror</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger">Reset</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


</div>