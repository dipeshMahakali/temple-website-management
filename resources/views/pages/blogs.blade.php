@extends('layout.app')
@section('title', 'Blogs')
@section('content')
    <div class="section">
        <section class="subbanner pt-130 pb-130" style="background-image:url(client/images/subbanner.png);">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="bread-text upcase">
                            <h1>Blogs</h1>
                            <h3>Our Recent Blogs </h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="blog-page pt-90 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-2">
                        <div class="heading-s center  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                            <h5 class="upcase">Our Blogs</h5>
                            <h2 class="upcase">most recent post</h2>
                        </div>
                    </div>
                </div>
                <div class="row mt-40">
                    <div class="col-md-12" id='blog-list'>

                    </div>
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
                        <div class="bloglist wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                            <div class="blog-img">
                                <a href="/blog">
                                    <img src="storage/${galary.image_link}" alt="" />
                                </a>
                            </div>
                            <div class="blog-con">
                                <div class="top-date">
                                    <ul>
                                        <li><i class="flaticon flaticon-clock-1"></i>${galary.time_of_event}</li>
                                    </ul>
                                </div>
                                <h3><a href="/blog">${galary.title}</a></h3>
                                <p>${galary.description}</p>

                            </div>
                        </div>
                    `;
                });
                $('#blog-list').append(html);
            }
        });
    });
</script>