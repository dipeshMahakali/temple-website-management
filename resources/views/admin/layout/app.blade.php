<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>@yield('title', 'Ayodhya') </title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    @include('admin.layout.header-script')
</head>

<body>
    @include('admin.layout.header')
    @yield('content')
    @include('admin.layout.footer')

    @include('admin.layout.footer-script')
</body>

</html>