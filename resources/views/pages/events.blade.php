@extends('layout.app')
@section('title', 'Events')
@section('content')
    <div class="section">
        <section class="subbanner pt-130 pb-130" style="background-image:url(client/images/subbanner.png);">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="bread-text upcase">
                            <h1>Events</h1>
                            <h3>Our Recent Events</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="benifets pt-90 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-2">
                        <div class="heading-s center  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                            <h5 class="upcase">Watch and Join</h5>
                            <h2 class="upcase">our Upcomming Events.</h2>
                        </div>
                    </div>
                </div>
                <div class="row mt-30 event-page" id='event-list'>

                </div>
            </div>
        </section>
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
                        <div class="col-md-3">
                            <div class="event-s wow slideInUp" data-wow-delay="0ms" data-wow-duration="1800ms" style="height: 370px; display: flex; flex-direction: column; justify-content: space-between;">
                                <div class="feature-bottom">
                                    <h3><a href="/event-details">${galary.title}</a></h3>
                                    <p>${galary.description}</p>
                                </div>
                                <a href="/event-details">
                                    <img src="storage/${galary.image_link}" alt="" style="width:100%; height:180px; " />
                                </a>
                            </div>
                        </div>
                    `;
                });
                $('#event-list').append(html);
            }
        });
    });
</script>