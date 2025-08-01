<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'Ayodhya') </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('layout.header-script')

</head>

<body>

    <div class="smart-page-loader">
        <div class="wp-smart-loader smart-loader-five">
            <span class="spinner-cube-1 spinner-cube"></span>
            <span class="spinner-cube-2 spinner-cube"></span>
            <span class="spinner-cube-4 spinner-cube"></span>
            <span class="spinner-cube-3 spinner-cube"></span>
        </div>
    </div>

    <button class="scroll-top scroll-to-target" data-target="html">
        <i class="fa fa-angle-up"></i>
    </button>

    @include('layout.header')
    @yield('content')
    @include('layout.footer')
    @include('layout.footer-script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            let contacturl = '{{url("/subbaner-showsubbaner")}}';

            $.ajax({
                url: contacturl,
                type: 'GET',
                success: function (response) {
                    // console.log(response.subbaner);
                    $(".subbanner").css("background-image", "url('storage/" + response.subbaner.img_link + "')");
                    $(".subbanner").css("background-size", "cover");
                    $(".subbanner").css("background-repeat", "no-repeat");
                }
            });
        });

    </script>
</body>

</html>