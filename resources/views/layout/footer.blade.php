<footer class="footer-min pt-80">
    <div class="container pb-70">
        <div class="row">
            <div class="col-md-3  pr-30">
                <div class="footer-cont footer-logo  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                    <h3>About Us</h3>
                    <a href="/" class="img-l-size">
                        <img src="client/images/ayodhyaLogo.png" alt="" />
                    </a>
                </div>
            </div>
            <div class="col-md-2">
                <div class="footer-cont footer-logo mt-15  wow slideInUp" data-wow-delay="0ms"
                    data-wow-duration="1500ms">
                    <h3>Information</h3>
                    <ul class="menu-footer wi-100">
                        <li><a href="#">About</a></li>
                        <li><a href="#">Meet Our Team</a></li>
                        <li><a href="#">Our Portfolio</a></li>
                        <li><a href="#">Latest News</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-cont footer-logo mt-15  wow slideInUp" data-wow-delay="0ms"
                    data-wow-duration="1800ms">
                    <h3>Helpful</h3>
                    <ul class="menu-footer-con wi-100">
                        <li id='mobile-no'><span><i class="icon icon-call-in"></i></span></li>
                        <li id='email-id'><span><i class="flaticon flaticon-email-1"></i></span></li>
                    </ul>
                    <div class="copy-one  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                        <ul class="social-t">
                            <li><a href="#" class="facebook-change-co"><i class="fa fa-facebook-f mt-10"></i></a></li>
                            <li><a href="#" class="twitter-change-co"><i class="fa fa-twitter mt-10"></i></a></li>
                            <li><a href="#" class="pinterest-change-co"><i class="fa fa-pinterest mt-10"></i></a></li>
                            <li><a href="#" class="linkedin-change-co"><i class="fa fa-linkedin mt-10"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4 pl-30">
                <div class="footer-cont footer-logo mt-20 subs  wow slideInUp" data-wow-delay="0ms"
                    data-wow-duration="2000ms">
                    <h4>
                        Get the best viral<br>
                        strories straight into<br>
                        your inbox!
                    </h4>
                    <div class="news-f1">
                        <input type="text" placeholder="Email" class="fill form-control">
                        <button class="btn upcase ">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container b-top">
        <div class="row">
            <div class="col-md-12">
                <div class="right copy-one  wow slideInUp" data-wow-delay="0ms" data-wow-duration="1600ms">
                    <p>
                        © copyright
                        <script data-cfasync="false"
                            src="{{asset('../client/scripts/5c5dd728/cloudflare-static/email-decode.min.js')}}"></script>
                        <script
                            type="b50d7b3d99b1d5b68756bcab-text/javascript">var year = new Date(); document.write(year.getFullYear());</script>
                        by <a href="#">Attprayer.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        let contacturl = '{{url("/info-showcontact")}}';

        $.ajax({
            url: contacturl,
            type: 'GET',
            success: function (response) {
                // console.log(response.contactinfo);
                // $('#address').text(response.contactinfo.address);
                $('#mobile-no').html('<span><i class="icon icon-call-in"></i></span>&nbsp;&nbsp;' + response.contactinfo.mobile_no);
                $('#email-id').html('<span><i class="flaticon flaticon-email-1"></i></span>&nbsp;&nbsp;' + response.contactinfo.email);
            }
        });
    });

</script>