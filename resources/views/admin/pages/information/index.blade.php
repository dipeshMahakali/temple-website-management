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
                            <a href="#">Information</a>
                        </li>
                        <li class="separator">
                            <i class="flaticon-right-arrow"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Add Info</a>
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Information Dashboard</div>
                            </div>
                            <form method="post" action="{{route('info-store')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 col-lg-12">
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="Address" class="col-md-3">Address</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('addres') is-invalid @enderror"
                                                            id="Address" name="addres" placeholder="Enter Address">
                                                        @error('addres')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="Mobile" class="col-md-3">Mobile_no</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('mobile') is-invalid @enderror"
                                                            id="Mobile" name="mobile" placeholder="Enter Mobile">
                                                        @error('mobile')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="email" class="col-md-3">Email</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('email') is-invalid @enderror"
                                                            id="email" name="email" placeholder="Enter Email Address">
                                                        @error('email')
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