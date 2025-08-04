@extends('layout.app')
@section('title', 'Live')
@section('content')
    <div class="section">
        <section class="subbanner pt-130 pb-130" style="background-image:url(client/images/subbanner.png);">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="bread-text upcase">
                            <h1>Live Darshan</h1>
                            <h3>
                                Let the light of Lord Ram illuminate your soul!
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contactus pt-90 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="register-f wow slideInLeft" style="border-radius: 15px" data-wow-delay="0ms"
                            data-wow-duration="1200ms">
                            <div class="contact-form" align="center">
                                <h2 align='left'>Live Aarti </h2>
                                <p align='left'>Experience the divine presence of Lord Ram through our live Aarti sessions.
                                    Join us
                                    daily at 6:00 PM IST to witness the spiritual rituals and connect with the sacred
                                    atmosphere.</p>
                                <iframe width="460" height="315" style="border-radius: 10px"
                                    src="https://www.youtube.com/embed/eegAumIJs98?si=ygFAKiJ4FXsOPIk-"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="register-f wow slideInLeft" style="border-radius: 15px" data-wow-delay="0ms"
                            data-wow-duration="1200ms">
                            <div class="contact-form" align="center">
                                <caption align="left">Daily Aarti Schedule</caption>
                                <marquee>मंदिर खुलने का समय:
                                    सुबह 6:00 बजे से रात 10:00 बजे तक</marquee>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>आरती का समय</th>
                                            <th>समय</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>मंगला आरती</td>
                                            <td>सुबह 4 बजे</td>
                                        </tr>
                                        <tr>
                                            <td>श्रृंगार आरती</td>
                                            <td>सुबह 6 बजे</td>
                                        </tr>
                                        <tr>
                                            <td>संध्या आरती</td>
                                            <td>शाम 7:30 बजे</td>
                                        </tr>
                                        <tr>
                                            <td>शयन आरती</td>
                                            <td>रात 10:00 बजे</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="map">
            <iframe src="https://www.google.com/maps?q=ayodhya&output=embed" width="100%" height="450" style="border:0;"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </section>

    </div>
@endsection