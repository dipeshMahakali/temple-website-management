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
            // Ensure the function runs after the entire page, including the iframe, has loaded.
            window.addEventListener('load', hideSpecificTranslateIframe);
        });

        function googleTranslateElementInit() {
            new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
            var $googleDiv = $("#google_translate_element .skiptranslate"); // Targeting the wrapper div
            var $googleDivChild = $("#google_translate_element .skiptranslate div"); // Targeting a specific child div
            $googleDivChild.next().remove(); // Remove the element that follows the specific child div
            $googleDiv.contents().filter(function () {
                return this.nodeType === 3 && $.trim(this.nodeValue) !== '';
            }).remove(); // Remove any text nodes directly within the wrapper div that are not whitespace

        }
        function hideSpecificTranslateIframe() {
            // Get all elements that have the 'skiptranslate' class
            const elementsToHide = document.querySelectorAll('.skiptranslate');

            // Loop through each found element and set its display to 'none'
            elementsToHide.forEach(element => {
                element.style.display = 'none';
            });

            // Additionally, ensure the body's top margin is reset if Google Translate added one
            document.body.style.top = '0px';
        }


    </script>
    <script type="text/javascript"
        src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>

</html>