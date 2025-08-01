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
                            <a href="#">Banner</a>
                        </li>
                        <li class="separator">
                            <i class="flaticon-right-arrow"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Add Banner</a>
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Banner Dashboard</div>
                            </div>
                            <form method="post" action="{{route('banner-store')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 col-lg-12">
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="bannerImage" class="col-md-3">Banner Image</label>
                                                    <div class="col-md-9">
                                                        <input type="file"
                                                            class="form-control w-50  @error('bannerimage') is-invalid @enderror"
                                                            id="bannerImage" name="bannerimage"
                                                            placeholder="Select Banner Image">
                                                        @error('bannerimage')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <marquee class="text-danger">
                                                    <p>Image Resolution for banner Should be 1900*600</p>
                                                </marquee>
                                                <div class="mb-2 row">
                                                    <label for="quotes" class="col-md-3">Quotes</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('quotes') is-invalid @enderror"
                                                            id="quotes" name="quotes" placeholder="Enter Quotes for image ">
                                                        @error('quotes')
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
                                    {{-- <button class="btn btn-danger">Cancel</button> --}}
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection