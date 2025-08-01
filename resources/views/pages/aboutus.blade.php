@extends('layout.app')
@section('title', 'About-Us')
@section('content')
    <style>
        .equal-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            /* Makes card take full height of its parent */
        }

        .gradient-card {
            background: linear-gradient(135deg, #de8d38);
            border-radius: 15px;
            padding: 20px;
            transition: transform 0.3s ease-in-out;
            border: none;
        }

        .gradient-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card.tail-left {
            position: relative;
        }

        .card.tail-left::after {
            content: "";
            position: absolute;
            right: -35px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border: 20px solid transparent;
            border-left-color: #de8d38;
        }

        .card.tail-right {
            position: relative;
        }

        .card.tail-right::after {
            content: "";
            position: absolute;
            left: -35px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border: 20px solid transparent;
            border-right-color: #de8d38;
        }
    </style>

    <div class="section">
        <section class="subbanner pt-130 pb-130" style="background-image:url(client/images/subbanner.png);">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="bread-text upcase">
                            <h1>About Us</h1>
                            <h3>Our Achievments</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container-fluid">
            <div class="row">
                <div id="timeline">
                    <div class="row timeline-movement timeline-movement-top">
                        <div class="timeline-badge timeline-future-movement">
                            <img src="{{asset('client/images/ayodhyaLogo.png')}}" alt="" height="100px" width="90px"
                                class="img-fluid">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        let url = "{{url('/about-show')}}";
        // console.log(url);
        $.ajax({
            url: url, // Replace with your actual endpoint
            type: 'GET',
            success: function (response) {
                let html = '';
                let isLeft = true;

                response.about.forEach(function (item) {
                    // console.log(response.about);
                    let image = item.image_link || '';
                    let title = item.title || 'No Title';
                    let role = item.subtitle || 'No Role';
                    let description = item.description || 'No Description';

                    if (isLeft) {
                        html += `
                            <div class="row mb-4 d-flex align-items-stretch">
                                <div class="col-sm-6 d-flex">
                                    <div class="card gradient-card text-white shadow w-100 equal-card tail-left">
                                        <div class="card-body d-flex align-items-center gap-4 bg-white" style="border-radius: 10px;">
                                            <img src="storage/${image}" class="img-fluid rounded-circle" alt="user-image" style="width: 120px; height: 120px;">
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <div>
                                                <h5 class="card-title mb-1">${title}</h5>
                                                <p class="mb-1 font-weight-bold">${role}</p>
                                                <p class="mb-0">${description}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 d-flex"></div>
                            </div>
                        `;
                    } else {
                        html += `
                            <div class="row mb-4 d-flex align-items-stretch">
                                <div class="col-sm-6 d-flex"></div>
                                <div class="col-sm-6 d-flex">
                                    <div class="card gradient-card text-white shadow w-100 equal-card tail-right">
                                        <div class="card-body d-flex align-items-center gap-4 bg-white" style="border-radius: 10px;">
                                            <img src="storage/${image}" class="img-fluid rounded-circle" alt="user-image" style="width: 120px; height: 120px;">
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <div>
                                                <h5 class="card-title mb-1">${title}</h5>
                                                <p class="mb-1 font-weight-bold">${role}</p>
                                                <p class="mb-0">${description}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }

                    isLeft = !isLeft;
                });

                $('#timeline').append(html);
            },
            error: function () {
                console.error('Timeline data failed to load.');
            }
        });

    });
</script>