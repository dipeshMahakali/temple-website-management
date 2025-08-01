<header class="main-header">

    <header class="main-header">
        <div id="sticky-header" class="header-upper">
            <div class="container">
                <div class="clearfix">
                    <div class="col-md-4 pull-left logo-box">
                        <div class="logo"><a href="/" style='color:#de8d38'><img
                                    src="{{asset('client/images/ayodhyaLogo.png')}}" alt="" height="100px" width="100px"
                                    title=""> Ayodhya</a></div>
                    </div>
                    <div class="col-md-8 nav-outer clearfix">

                        <div class="mobile-nav-toggler"><span class="icon flaticon-menu-4"></span></div>

                        <nav class="main-menu navbar-expand-md">
                            <div class="navbar-header">
                                <button class="navbar-toggler" type="button" data-toggle="collapse"
                                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                    aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>
                            <div class="navbar-collapse collapse scroll-nav clearfix" id="navbarSupportedContent">
                                <ul class="navigation clearfix">
                                    <li class="@if(request()->is('/')) current @endif">
                                        <a href="/">Home</a>
                                    </li>
                                    <li class="@if(request()->is('about')) current @endif">
                                        <a href="/about">AboutUs</a>
                                    </li>
                                    <li class="@if(request()->is('event')) current @endif">
                                        <a href="/event">Event</a>
                                    </li>
                                    <li class="@if(request()->is('gallery')) current @endif">
                                        <a href="/gallery">Gallery</a>
                                    </li>
                                    <li class="dropdown @if(request()->is('service-details')) current @endif">
                                        <a href="/service-details">Service Details</a>
                                    </li>
                                    <li class="@if(request()->is('blog')) current @endif"><a href="/blog">Blogs</a>
                                    </li>
                                    <li class="@if(request()->is('contact')) current @endif"><a href="/contact">Contact
                                            Us</a></li>
                                </ul>
                            </div>
                        </nav>

                    </div>
                </div>
            </div>
        </div>

        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="icon flaticon-cancel-1"></span></div>

            <nav class="menu-box">
                <div class="nav-logo"><a href="/"><img src="client/images/ayodhyaLogo.jpg" alt="" title=""></a></div>
                <ul class="navigation clearfix"></ul>
            </nav>
        </div>
    </header>
</header>