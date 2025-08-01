@extends('admin.layout.app')
@section('content')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Forms</h4>
                    <ul class="breadcrumbs">
                        <li class="nav-home">
                            <a href="#">
                                <i class="flaticon-home"></i>
                            </a>
                        </li>
                        <li class="separator">
                            <i class="flaticon-right-arrow"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Services</a>
                        </li>
                        <li class="separator">
                            <i class="flaticon-right-arrow"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Add Services</a>
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Service Dashboard</div>
                            </div>
                            <form method="post" action="{{route('service-store')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 col-lg-12">
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="Title" class="col-md-3">Title</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('title') is-invalid @enderror"
                                                            id="Title" name="title" placeholder="Enter Image Title">
                                                        @error('title')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="serviceImage" class="col-md-3">Service Image</label>
                                                    <div class="col-md-9">
                                                        <input type="file"
                                                            class="form-control w-50  @error('serviceimage') is-invalid @enderror"
                                                            id="serviceImage" name="serviceimage"
                                                            placeholder="Select Service Image">
                                                        @error('serviceimage')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="description" class="col-md-3">Description</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('description') is-invalid @enderror"
                                                            id="description" name="description"
                                                            placeholder="Enter Description">
                                                        @error('description')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="detail" class="col-md-3">Detail Description</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('detail') is-invalid @enderror"
                                                            id="detail" name="detail"
                                                            placeholder="Enter Detail Description">
                                                        @error('detail')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            @if(session('success'))
                                                <div class="alert alert-success">{{session('success')}}</div>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                                <div class="card-action">
                                    <button type='submit' class="btn btn-success">Add</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection