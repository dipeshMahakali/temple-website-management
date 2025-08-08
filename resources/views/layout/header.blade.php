<header class="main-header">

    <header class="main-header">
        <div id="sticky-header" class="header-upper">
            <div class="container">
                <div class="clearfix">
                    <div class="col-md-4 pull-left logo-box" style="
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    position: relative;
                                    gap: 2rem;
                                ">

                        <div id="google_translate_element">Language Translate</div>
                        <div class="logo"><a href="/" style='color:#de8d38'><img
                                    src="{{asset('client/images/ayodhyaLogo.png')}}" alt="" height="100px" width="100px"
                                    title=""></a></div>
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
                                    <li class="@if(request()->is('live')) current @endif"><a href="/live">Live
                                            Aarti <i class="bi bi-camera-reels"><svg xmlns="http://www.w3.org/2000/svg"
                                                    width="16" height="16" fill="currentColor"
                                                    class="bi bi-camera-reels" viewBox="0 0 16 16">
                                                    <path
                                                        d="M6 3a3 3 0 1 1-6 0 3 3 0 0 1 6 0M1 3a2 2 0 1 0 4 0 2 2 0 0 0-4 0" />
                                                    <path
                                                        d="M9 6h.5a2 2 0 0 1 1.983 1.738l3.11-1.382A1 1 0 0 1 16 7.269v7.462a1 1 0 0 1-1.406.913l-3.111-1.382A2 2 0 0 1 9.5 16H2a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2zm6 8.73V7.27l-3.5 1.555v4.35zM1 8v6a1 1 0 0 0 1 1h7.5a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1" />
                                                    <path
                                                        d="M9 6a3 3 0 1 0 0-6 3 3 0 0 0 0 6M7 3a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                                                </svg></i></a></li>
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