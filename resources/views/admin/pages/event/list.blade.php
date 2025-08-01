@extends('admin.layout.app')
@section('content')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">List</h4>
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
                            <a href="#">Event</a>
                        </li>
                        <li class="separator">
                            <i class="flaticon-right-arrow"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">List Events</a>
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title">Event Dashboard</div>
                                <a href='/event-add' class='btn btn-warning'>back</a>
                            </div>
                            <div class="card-body" id='event-list'>

                            </div>
                        </div>
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success">{{session('success')}}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        let url = "{{url('/event-show')}}";
        // console.log(url);
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                // console.log(response);
                let html = '';
                response.events.forEach(function (galary) {
                    html += `
                        <div class="row align-items-center mb-4 border-bottom pb-3">
                        <div class="col-md-2 text-center">
                            <img src="storage/${galary.image_link}" class="img-fluid rounded"
                                alt="${galary.description}" style="height: 100px; width:100px; object-fit:cover;">
                        </div>
                        <div class="col-md-8">
                            <p class="card-text text-muted mb-0">Title: ${galary.title}</p>
                            <p class="card-text text-muted mb-0">Description: ${galary.description}</p>
                            <p class="card-text text-muted mb-0">Location: ${galary.location}</p>
                            <p class="card-text text-muted mb-0">Time of Event: ${galary.time_of_event}</p>
                        </div>
                        <div class="col-md-2">
                            <a href="/event-edit/edit/${galary.id}" class="btn btn-success"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path
                                        d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                    <path fill-rule="evenodd"
                                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                </svg></a>&nbsp;&nbsp;&nbsp;
                            <a href="/event-edit/delete/${galary.id}" class="btn btn-danger"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                    <path
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                </svg></a>
                        </div>
                    </div>
                    `;
                });
                $('#event-list').append(html);
            }
        });
    });
</script>