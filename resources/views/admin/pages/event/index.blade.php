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
                            <a href="#">Events</a>
                        </li>
                        <li class="separator">
                            <i class="flaticon-right-arrow"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Add Event</a>
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Event Dashboard</div>
                            </div>
                            <form method="post" action="{{route('event-store')}}" enctype="multipart/form-data">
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
                                                    <label for="eventImage" class="col-md-3">Event Image</label>
                                                    <div class="col-md-9">
                                                        <input type="file"
                                                            class="form-control w-50  @error('eventimage') is-invalid @enderror"
                                                            id="eventImage" name="eventimage"
                                                            placeholder="Select Event Image">
                                                        @error('eventimage')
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
                                                    <label for="timeOfEvent" class="col-md-3">Time Of Event</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('time_of_event') is-invalid @enderror"
                                                            id="timeOfEvent" name="time_of_event"
                                                            placeholder="Enter Detail Description">
                                                        @error('time_of_event')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="mb-2 row">
                                                    <label for="Location" class="col-md-3">Location</label>
                                                    <div class="col-md-9">
                                                        <input type="text"
                                                            class="form-control w-50  @error('location') is-invalid @enderror"
                                                            id="Location" name="location"
                                                            placeholder="Enter Detail Description">
                                                        @error('location')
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