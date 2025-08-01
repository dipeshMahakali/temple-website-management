@extends('layout.app')
@section('title', 'Gallery')
@section('content')
    <div class="section">
        <section class="subbanner pt-130 pb-130" style="background-image:url(client/images/subbanner.png);">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="bread-text upcase">
                            <h1>Gallery</h1>
                            <h3>Our Prayer Gallery</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="gallery-list pt-90 pb-70">
            <div class="container">
                <div class="row" id='galary-list'>

                </div>
            </div>
        </section>
        <section class="upcoming-event pt-90 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-2">
                        <div class="heading-s center  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                            <h5 class="upcase">Events</h5>
                            <h2 class="upcase">Our Upcoming Events</h2>
                        </div>
                    </div>
                </div>
                <div class="row mt-30" id='event-list'>


                </div>
            </div>
        </section>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    $(document).ready(function () {
        let url = "{{url('/gallery-show')}}";
        // console.log(url);
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                // console.log(response);
                let html = '';
                response.galery.forEach(function (galary) {
                    html += `
                        <div class="col-md-3 grid-item">
                            <a href="storage/${galary.image_link}" class="glightbox" data-gallery="gallery1">
                                <div class="gallery-img wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms"
                                    style="height:400px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    <img src="storage/${galary.image_link}" alt="${galary.description}" class="img-fluid"
                                        style="height:100%; width:auto; object-fit:cover; max-width:100%;" />
                                </div>
                            </a>
                        </div>
                        `;
                });
                $('#galary-list').append(html);
                const lightbox = GLightbox({
                    selector: '.glightbox',
                    loop: true,
                    touchNavigation: true
                });
            }
        });

        let eventurl = "{{url('/event-show')}}";
        // console.log(url);
        $.ajax({
            url: eventurl,
            type: 'GET',
            success: function (response) {
                // console.log(response);
                let html = '';
                response.events.forEach(function (galary) {
                    html += `
                    <div class="col-md-3" style="max-width:350px; min-width:300px;">
                        <div class="up-event wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms"
                            style="height:350px; overflow:auto; display:flex; flex-direction:column; justify-content:space-between;">
                            <div>
                                <h5>Upcoming Event</h5>
                                <h4><a href="/event-details">${galary.title}</a></h4>
                                <span>${new Date(galary.created_at).toLocaleDateString('en-GB', {
                        day: '2-digit', month: '2-digit', year:
                            '2-digit'
                    })}</span>
                                <p style="margin-bottom:5px;">${galary.description}</p>
                            </div>
                            <ul style="margin-top:5px;">
                                <li>
                                    <i class="flaticon flaticon-clock"></i>
                                    ${galary.time_of_event}
                                </li>
                                <li>
                                    <i class="flaticon flaticon-map"></i>
                                    ${galary.location}
                                </li>
                            </ul>
                        </div>
                    </div>
                    `;
                });
                $('#event-list').html(html);
            }
        });
    });
</script>