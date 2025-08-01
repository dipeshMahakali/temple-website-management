@extends('layout.app')
@section('title', 'Contact')
@section('content')
    <div class="section">
        <section class="subbanner pt-130 pb-130" style="background-image:url(client/images/subbanner.png);">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="bread-text upcase">
                            <h1>Contact Us</h1>
                            <h3>
                                Get in touch with temple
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
                        <div class="register-f wow slideInLeft" data-wow-delay="0ms" data-wow-duration="1200ms">
                            <h3>Contact Us</h3>
                            @if(session('success'))
                                <div class="alert alert-success">{{session('success')}}</div>
                            @endif
                            <form id="my-form" action="{{route('submit-contact')}}" method="post" class="form-event">
                                @csrf
                                <div class="form-in">
                                    <input type="text" placeholder="Enter Your Name" name="first_name" class="fill-in">
                                </div>
                                <div class="form-in">
                                    <input type="tel" maxlength="10" placeholder="Enter Your Mobile" name="phone"
                                        class="fill-in">
                                </div>
                                <div class="form-in">
                                    <input type="email" placeholder="Enter Your Email" name="email" class="fill-in">
                                </div>
                                <div class="form-in">
                                    <input type="text" placeholder="Message..." name="message" class="fill-in">
                                </div>
                                <div class="form-in">
                                    <button type="submit" class="read-m-we btn-gradient">Send Message</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="contact-add pl-100 pt-70">
                            <div class="con-add">
                                <ul>
                                    <li class="label-t">Address</li>
                                    <li class="label-tb" id='address'></li>
                                </ul>
                            </div>
                            <div class="con-add">
                                <ul>
                                    <li class="label-t">Contact Details</li>
                                    <li class="label-tb" id='mobile'></li>
                                    <li class="label-tb" id='email'></li>
                                </ul>
                            </div>
                            <div class="con-add">
                                <ul>
                                    <li class="label-t">Social Media</li>
                                </ul>
                                <ul class="social-t">
                                    <li><a href="#" class="facebook-change-co"><i class="fa fa-facebook-f mt-10"></i></a>
                                    </li>
                                    <li><a href="#" class="twitter-change-co"><i class="fa fa-twitter mt-10"></i></a></li>
                                    <li><a href="#" class="pinterest-change-co"><i class="fa fa-pinterest mt-10"></i></a>
                                    </li>
                                    <li><a href="#" class="linkedin-change-co"><i class="fa fa-linkedin mt-10"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30703620.672472216!2d64.4139098985941!3d20.050418843029934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30635ff06b92b791%3A0xd78c4fa1854213a6!2sIndia!5e0!3m2!1sen!2sin!4v1650598967874!5m2!1sen!2sin"
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </section>

    </div>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        let contacturl = '{{url("/info-showcontact")}}';

        $.ajax({
            url: contacturl,
            type: 'GET',
            success: function (response) {
                console.log(response.contactinfo);
                $('#address').text(response.contactinfo.address);
                $('#mobile').text(response.contactinfo.mobile_no);
                $('#email').text(response.contactinfo.email);
            }
        });
    });

</script>