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
                            <a href="#">About Temple</a>
                        </li>
                        <li class="separator">
                            <i class="flaticon-right-arrow"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Add About</a>
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">About Dashboard</div>
                            </div>
                            <form method="post" action="{{route('about-store')}}" enctype="multipart/form-data">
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
                                                    <label for="aboutImage" class="col-md-3">About Image</label>
                                                    <div class="col-md-9">
                                                        <input type="file"
                                                            class="form-control w-50  @error('aboutimage') is-invalid @enderror"
                                                            id="aboutImage" name="aboutimage"
                                                            placeholder="Select About Image">
                                                        @error('aboutimage')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="Subtitle" class="col-md-3">Subtitle</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('subtitle') is-invalid @enderror"
                                                            id="Subtitle" name="subtitle" placeholder="Enter Subtitle">
                                                        @error('subtitle')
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