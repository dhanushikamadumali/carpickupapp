<!-- Header -->
<header id="header">
     <!-- Header Topbar -->
    <div class="header-topbar">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-2 col-md-5">       
                   
                        <a href="tel:+33 652-466-694">
                            <i class="hicon hicon-telephone me-1"></i>
                            <span>+33 652-466-694</span>
                        </a>
                                         
                </div>
                  <div class="col-12 col-xl-3 col-md-6">
                    
                        <a href="tel:+33 652-466-694">
                             <i class="hicon hicon-email-envelope me-1"></i>
                            <span>info@bestdisneytransfer.com</span>
                        </a>
                        
                  </div>
                {{-- <div class="col-6 col-xl-5 col-md-4"> --}}
                    {{-- <div class="text-end"> --}}
                        {{-- <a class="d-inline-flex align-items-center me-3" data-bs-toggle="modal" href="#mdlLanguage">
                            <img src="assets/img/flags/en.svg" height="14" class="me-1" alt="">
                            <span class="me-1">English</span>
                            <i class="hicon hicon-thin-arrow-down hicon-bold hicon-60"></i>
                        </a> --}}
                      
                    {{-- </div> --}}
                {{-- </div> --}}
            </div>
        </div>
    </div>
    <!-- /Header Topbar -->
    <!-- Header Navbar -->
    <div class="header-navbar" style="background-color:#fff">
        <div class="container-fluid">
        <nav class="navbar navbar-expand-xl">
            <button class="navbar-toggler me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" >
                <i class="hicon hicon-bold hicon-hamburger-menu"></i>
            </button>
                <a class="navbar-brand" href="{{ route('/') }}" >
                   
                     
                        <img
                            src="{{ asset('assets/img/logo.png') }}"
                            alt="navbar brand"
                            class="navbar-brand navbar-brand-logo"
                        />
                  
                </a>
                <div class="offcanvas offcanvas-navbar offcanvas-start border-end-0" tabindex="-1" id="offcanvasNavbar">
                    <div class="offcanvas-header border-bottom p-xl-0">
                        <a class="d-inline-block" href="" >
                              @if(empty($csetting) || empty($csetting['image']))
                                <img
                                    src="{{ asset('assets/img/logo.png') }}"
                                    alt="navbar brand"
                                    class="navbar-brand navbar-brand-logo"
                                />
                            @else
                                <img
                                    src="{{ asset('assets/img/' . $csetting['image']) }}"
                                    alt="navbar brand"
                                    class="navbar-brand navbar-brand-logo"
                                />
                            @endif
                        </a>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body navbarlink">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('/') ? 'active' : '' }} p-0 w-100" href="{{ route('/') }}">
                                    <div class="d-block text-center w-100">Home</div>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link {{ Route::is('aboutus') ? 'active' : '' }} p-0 w-100" href="{{ route('aboutus') }}">
                                    <div class="d-block text-center w-100">About Us</div>
                                </a>
                            </li>
                             <li class="nav-item">
                                 <a class="nav-link {{ Route::is('booknowpage') ? 'active' : '' }} p-0 w-100" href="{{ route('booknowpage') }}">
                                    <div class="d-block text-center w-100">Book Now</div>
                                </a>                            
                                
                            </li>
                              <li class="nav-item">
                                <a class="nav-link {{ Route::is('viewrates') ? 'active' : '' }} p-0 w-100" href="{{ route('viewrates') }}">
                                    <div class="d-block text-center w-100">Rates</div>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('destinations') ? 'active' : '' }} p-0 w-100" href="{{ route('destinations') }}">
                                    <div class="d-block text-center w-100">Destinations</div>
                                </a>
                            </li>                         
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('contactus') ? 'active' : '' }} p-0 w-100" href="{{ route('contactus') }}">
                                    <div class="d-block text-center w-100">Contact Us</div>
                                </a>
                            </li>
                            
                        </ul>
                    </div>



                </div>
             <div class="dropdown user-menu ms-xl-auto">
                <button class="circle-icon circle-icon-link circle-icon-link-hover" data-bs-toggle="dropdown" data-bs-display="static" >
                    <i class="hicon hicon-mmb-account"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end animate slideIn" data-bs-popper="static">
                    <li>
                        <a class="dropdown-item" href="{{route('showregister')}}">
                            <i class="hicon hicon-edit me-1"></i>
                            <span>Register</span>
                        </a>
                    </li>
                    @if(auth()->guard('account')->check())
                     <li>
                        </form>
                        <div class="dropdown-user-scroll scrollbar-outer">
                         <a class="dropdown-item" href="{{ route('account.logout') }}"
                           onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();">
                            <i class="hicon hicon-aps-lock me-1"></i>
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('account.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        </div>
                    </li>
                    @else
                      <li>
                        <a class="dropdown-item" href="{{route('showlogin')}}">
                            <i class="hicon hicon-aps-lock me-1"></i>
                            <span>Login</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </nav>
        </div>
    </div>
    <!-- /Header Navbar -->
      <!-- Header Navbar -->
    {{-- <div class="header-navbar">
        <nav class="navbar navbar-expand-xl">
            <div class="container">
                <button class="navbar-toggler me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                    <i class="hicon hicon-bold hicon-hamburger-menu"></i>
                </button>
                <a class="navbar-brand" href="index.html">
                    <img src="assets/img/logos/logo.png" srcset="assets/img/logos/logo%402x.png 2x" alt="">
                </a>
                <div class="offcanvas offcanvas-navbar offcanvas-start border-end-0" tabindex="-1" id="offcanvasNavbar">
                    <div class="offcanvas-header border-bottom p-4 p-xl-0">
                        <a href="index.html" class="d-inline-block">
                            <img src="assets/img/logos/menu-logo.png" srcset="assets/img/logos/menu-logo%402x.png 2x" alt="">
                        </a>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body p-4 p-xl-0">
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle-hover active" href="index.html" data-bs-display="static">
                                    <span>Home</span>
                                    <i class="hicon hicon-thin-arrow-down hicon-bold dropdown-toggle-icon"></i>
                                </a>
                                <ul class="dropdown-menu slideIn" data-bs-popper="static">
                                    <li>
                                        <a class="dropdown-item active" href="index.html">Home 1</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="home-2.html">Home 2</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="home-3.html">Home 3</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle-hover" href="destinations-1.html" data-bs-display="static">
                                    <span>Destinations</span>
                                    <i class="hicon hicon-thin-arrow-down hicon-bold dropdown-toggle-icon"></i>
                                </a>
                                <ul class="dropdown-menu slideIn" data-bs-popper="static">
                                    <li>
                                        <a class="dropdown-item" href="destinations-1.html">Destinations 1</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="destinations-2.html">Destinations 2</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="destinations-3.html">Destinations 3</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle-hover" href="tour-packages-1.html" data-bs-display="static">
                                    <span>Moliva Tours</span>
                                    <i class="hicon hicon-thin-arrow-down hicon-bold dropdown-toggle-icon"></i>
                                </a>
                                <ul class="dropdown-menu slideIn" data-bs-popper="static">
                                    <li>
                                        <a class="dropdown-item" href="tour-packages-1.html">Tour packages 1</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="tour-packages-2.html">Tour packages 2</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="tour-packages-3.html">Tour packages 3</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="single-tour-1.html">Single tour 1</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="single-tour-2.html">Single tour 2</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="single-tour-3.html">Single tour 3</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle-hover" href="post-list-1.html" data-bs-display="static">
                                    <span>Travel Insight</span>
                                    <i class="hicon hicon-thin-arrow-down hicon-bold dropdown-toggle-icon"></i>
                                </a>
                                <ul class="dropdown-menu slideIn" data-bs-popper="static">
                                    <li>
                                        <a class="dropdown-item" href="post-list.html">Post list</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="single-post.html">Single post</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle-hover" href="#" data-bs-display="static">
                                    <span>Pages</span>
                                    <i class="hicon hicon-thin-arrow-down hicon-bold dropdown-toggle-icon"></i>
                                </a>
                                <div class="dropdown-menu slideIn" data-bs-popper="static">
                                    <div class="mega-menu">
                                        <div class="mega-menu-item">
                                            <div class="mega-menu-title">
                                                <span>My Account</span>
                                            </div>
                                            <ul class="nav flex-column ms-6 ms-xl-0">
                                                <li>
                                                    <a class="dropdown-item" href="dashboard.html">Dashboard</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="booking.html">Booking</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="wishlist.html">Wishlist</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="settings.html">Settings</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="security.html">Security</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="login.html">Login</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="register.html">Register</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="forgot-password.html">Forgot Password</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="new-password.html">New Password</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="mega-menu-item">
                                            <div class="mega-menu-title">
                                                <span>Booking</span>
                                            </div>
                                            <ul class="nav flex-column ms-6 ms-xl-0">
                                                <li>
                                                    <a class="dropdown-item" href="shopping-cart.html">1. Shopping cart</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="checkout.html">2. Checkout</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="completed.html">3. Completed</a>
                                                </li>
                                            </ul>
                                            <div class="mega-menu-title">
                                                <span>Other pages</span>
                                            </div>
                                            <ul class="nav flex-column ms-6 ms-xl-0">
                                                <li>
                                                    <a class="dropdown-item" href="about.html">About</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="contact.html">Contact</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="coming-soon.html">Coming Soon</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="404.html">404 page</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <div class="d-flex align-items-center ms-auto">
                            <a href="shopping-cart.html" class="circle-icon cart-icon me-4">
                                <i class="hicon hicon-bold hicon-shopping-markets"></i>
                                <span>3</span>
                            </a>
                            <a href="wishlist.html" class="circle-icon wishlist-icon me-4">
                                <i class="hicon hicon-bold hicon-menu-favorite"></i>
                                <span>5</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dropdown user-menu ms-xl-auto">
                    <button class="circle-icon circle-icon-link circle-icon-link-hover" data-bs-toggle="dropdown" data-bs-display="static">
                        <i class="hicon hicon-mmb-account"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end animate slideIn" data-bs-popper="static">
                        <li>
                            <a class="dropdown-item" href="register.html">
                                <i class="hicon hicon-edit me-1"></i>
                                <span>Register</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="login.html">
                                <i class="hicon hicon-aps-lock me-1"></i>
                                <span>Login</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div> --}}
    <!-- /Header Navbar -->
</header>
<!-- /Header -->
