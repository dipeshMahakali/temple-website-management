@extends('layout.app')
@section('title', 'Home')
@section('content')
    <div class="section">
        <section class="main-slider">
            <div class="rev_slider_wrapper fullwidthbanner-container" id="rev_slider_one_wrapper" data-source="gallery">
                <div class="rev_slider fullwidthabanner" id="rev_slider_one" data-version="5.4.1">
                    <ul id='banner-list'>

                    </ul>
                </div>
            </div>
        </section>
        <section class="service pt-90 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading-s center  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                            <h5 class="upcase">Our Services</h5>
                            <h2 class="upcase">a tempal that's relevant Services</h2>
                        </div>
                    </div>
                </div>
                <div class="row mt-30" id='service-list'>

                </div>
            </div>
        </section>

        <section class="belive pb-60">
            <div class="container" id='intro-list'>

            </div>
        </section>

        <section class="benifets pt-90 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-2">
                        <div class="heading-s center  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                            <h5 class="upcase">Watch and Join</h5>
                            <h2 class="upcase">our Upcomming Event</h2>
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
<script>
    $(document).ready(function () {
        let bannerurl = "{{url('/banner-show')}}";
        $.ajax({
            url: bannerurl,
            type: 'GET',
            success: function (response) {
                let html = '';
                response.banner.forEach(function (baner) {
                    html += `
                <li data-transition="slidingoverlayhorizontal"
                    data-description="Slide Description"
                    data-index="rs-${baner.id}"
                    data-slotamount="default"
                    data-thumb="storage/${baner.image_link}"
                    data-title="Slide Title">

                    <!-- Background Image with fixed sizing -->

                    <img src="storage/${baner.image_link}" alt="Slide Image"
                        class="rev-slidebg img-fluid"
                        style="width:100%; height:700px;"
                        data-bgfit="cover"
                        data-bgparallax="10"
                        data-bgposition="center center"
                        data-bgrepeat="no-repeat"
                        data-no-retina />

                    <!-- Welcome Text -->
                    <div class="tp-caption"
                        data-x="['left','left','left','left']"
                        data-y="['middle','middle','middle','middle']"
                        data-hoffset="['55','75','75','45']"
                        data-voffset="['-140','-98','-80','-60']"
                        data-width="['700','900','768','450']"
                        data-height="none"
                        data-whitespace="normal"
                        data-type="text"
                        data-responsive_offset="on"
                        data-textalign="['top','top','top','top']"
                        data-frames='[{"delay":1000,
                            "speed":1500,
                            "frame":"0",
                            "from":"y:[150%];opacity:0;",
                            "to":"o:1;",
                            "ease":"Power4.easeInOut"
                        },{
                            "delay":"wait",
                            "speed":300,
                            "frame":"999",
                            "to":"auto:auto;",
                            "ease":"Power3.easeInOut"
                        }]'>
                        <div class="text">
                            <h3 class="text-white mb-4 p-0">Welcome to our temple</h3>
                        </div>
                    </div>

                    <!-- Quote Text -->
                    <div class="tp-caption"
                        data-x="['left','left','left','left']"
                        data-y="['middle','middle','middle','middle']"
                        data-hoffset="['55','75','75','15']"
                        data-voffset="['-40','-10','20','20']"
                        data-width="['700','900','768','450']"
                        data-height="none"
                        data-whitespace="normal"
                        data-type="text"
                        data-responsive_offset="on"
                        data-textalign="['top','top','top','top']"
                        data-frames='[{
                            "delay":500,
                            "speed":1500,
                            "frame":"0",
                            "from":"x:[175%];opacity:0;",
                            "to":"o:1;",
                            "ease":"Power3.easeOut"
                        },{
                            "delay":"wait",
                            "speed":300,
                            "frame":"999",
                            "to":"auto:auto;",
                            "ease":"Power3.easeInOut"
                        }]'>
                        <h2 class="text-white mt-4 p-0"><span>${baner.quotes}</span></h2>
                    </div>

                    <!-- Button Box -->
                    <div class="tp-caption tp-resizeme"
                        data-x="['left','left','left','left']"
                        data-y="['middle','middle','middle','middle']"
                        data-hoffset="['55','75','75','15']"
                        data-voffset="['70','110','110','90']"
                        data-width="['650','900','768','450']"
                        data-height="none"
                        data-whitespace="normal"
                        data-type="text"
                        data-responsive_offset="on"
                        data-textalign="['top','top','top','top']"
                        data-frames='[{
                            "delay":1500,
                            "speed":1500,
                            "frame":"0",
                            "from":"y:50px;opacity:0;",
                            "to":"o:1;",
                            "ease":"Power3.easeInOut"
                        },{
                            "delay":"wait",
                            "speed":300,
                            "frame":"999",
                            "to":"opacity:0;",
                            "ease":"Power3.easeInOut"
                        }]'>

                    </div>
                </li>
            `;
                });

                $('#banner-list').append(html);
            }
        });

        let serviceurl = "{{url('/service-show')}}";
        // console.log(serviceurl);
        $.ajax({
            url: serviceurl,
            type: 'GET',
            success: function (response) {
                // console.log(response);
                let html = '';
                response.service.forEach(function (galary) {
                    html += `
                    <div class="col-md-4">
                        <div class="service-box wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms" style="height:340px; min-height:340px; display:flex; flex-direction:column; justify-content:center;">
                            <span class="img-ser"><img src="client/images/fav.png" alt="${galary.description}"></span>
                            <h3><a href="/service-details">${galary.title}</a></h3>
                            <p>${galary.description}</p>
                            <a href="/service-details" class="read-more">Read More...</a>
                        </div>
                    </div>
                    `;
                });
                $('#service-list').append(html);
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
        let introurl = "{{url('/intro-show')}}";
        $.ajax({
            url: introurl,
            type: 'GET',
            success: function (response) {
                let html = '';
                response.intro.forEach(function (intr) {
                    html += `
                        <div class="row">
                            <div class="col-md-8 offset-2">
                                <div class="heading-s center  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                                    <h5 class="upcase">${intr.title}</h5>
                                    <h2 class="upcase">${intr.subtitle}</h2>
                                    <p>${intr.description}</p>
                                    <a href="#" class="read-m-we btn-gradient">Read More</a>
                                </div>
                            </div>
                        </div>
                    `;
                });
                $('#intro-list').append(html);
            }
        });
    });
</script>