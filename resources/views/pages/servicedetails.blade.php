@extends('layout.app')
@section('title', 'Service-Details')

@section('content')
    <div class="section">
        <section class="subbanner pt-130 pb-130" style="background-image:url(client/images/subbanner.png);">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="bread-text upcase">
                            <h1>Services</h1>
                            <h3>Our Services</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="blog-details pt-90 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                            </div>
                            <div class="card-body" id='service-list'>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        let url = "{{url('/service-show')}}";
        // console.log(url);
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                // console.log(response);
                let html = '';
                response.service.forEach(function (galary) {
                    html += `
                        <div class="row align-items-center mb-4 border-bottom pb-3">
                        <div class="col-md-6 text-center">
                            <img src="storage/${galary.image_link}" class="img-fluid rounded"
                                alt="${galary.description}" style="height: 400px; width:700px;">
                        </div>
                        <div class="col-md-6">
                            <p class="card-text text-dark mb-0">Title: ${galary.title}</p>
                            <p class="card-text text-muted mb-0">Description: ${galary.description}</p>
                            <p class="card-text text-muted mb-0">Detail: ${galary.detail_description}</p>
                        </div>

                    </div>
                    `;
                });
                $('#service-list').append(html);
            }
        });
    });
</script>