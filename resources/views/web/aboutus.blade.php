
@extends('layouts.web.master')
@section('content')
<!-- Main -->
<main>
    <!-- Title -->
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            <img src="{{asset('account/img/hero/ff2.png')}}" alt="">
        </div>
        <div class="bg-content container">
            <div class="hero-page-title">
                {{-- <span class="hero-sub-title">About Us</span> --}}
                <p class="display-3 hero-title crouselheding1" style="font-weight: 600;letter-spacing: -0.1px;" >About Us</p>
            </div>
        </div>
    </section>
    <!-- /Title -->
      <!-- About -->
    <section class="p-top-90 p-bottom-90" data-aos="fade">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-6 order-1 order-xl-0">
                    <!-- Image -->
                    <div class="image-info image-info-right  mt-4" >
                       
                        <div class="image-center rounded">
                            <img src="{{asset('account/img/hero/ab1.png')}}" alt="" class="rounded" style="height:570px;width:500px">
                        </div>
                       
                    </div>
                    <!-- /Image -->
                </div>
                <div class="col-12 col-xl-6 order-0 order-xl-1">
                    <!-- Content -->
                    <div class="pt-xl-4 mb-xl-0 mb-5">
                        <div class="block-title">
                            {{-- <small class="sub-title">Moliva Travel Agency</small> --}}
                            <h2 class="h1 title lh-sm">Who We Are</h2>
                        </div>
                        <p>
                            At Best Disney Transfer, we are more than just a transport service — we are your travel
                            partners in Paris. Based in the heart of France, we specialize in private transfers to and from all
                            major Paris airports, Disneyland Paris, and top tourist destinations across the region.
                            Our mission is simple: to provide safe, comfortable, and reliable travel experiences that
                            help make your time in Paris truly unforgettable.

                        </p>
                         <div class="block-title">
                            {{-- <small class="sub-title">Moliva Travel Agency</small> --}}
                            <h2 class="h1 title lh-sm">Our Story</h2>
                        </div>
                        <p>
                            Founded by a team of travel enthusiasts and seasoned professionals in the Paris transport
                            industry, Best Disney Transfer was created to bridge the gap between convenience and quality.
                            We noticed that families, tourists, and business travelers needed a smoother, friendlier, and
                            more trustworthy alternative to typical taxi services — and we stepped in to meet that need.
                            Today, we proudly serve thousands of happy travelers each year, providing personalized
                            transport solutions with a smile.
                        </p>
                        <div class="pt-3">                            
                            <a href="{{ route('contactus') }}" class="btn btn-primary mnw-180" id="btnSubmit">
                                <i class="hicon hicon-email-envelope"></i>
                                 <span>Contact Us</span>
                            </a>
                            <a  class="btn btn-link link-dark link-hover fw-medium mnw-180">
                                <i class="hicon hicon-telephone"></i>
                                <span>+33 652-466-694</span>
                            </a>
                        </div>
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /About -->

    <!-- Why -->
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            <img src="{{asset('account/img/hero/abus.png')}}" alt="">
        </div>
        <div class="bg-content container">
            <div class="p-top-90 p-bottom-50">
                <div class="block-title text-center pb-4">
                    {{-- <small class="sub-title">Great experience</small> --}}
                    <h2 class="h1 title text-white">Why choose us</h2>
                </div>
                <div class="why-slider splide splide__pagination__start w-100 mb-5 mb-xl-0">
                    <div class="splide__track pt-2 pb-2">
                        <ul class="splide__list">
                            <li class="splide__slide">
                                <div class="transparent-card text-center rounded hover-effect">
                                    <div class="card-icon">
                                        {{-- <i class="hicon hicon-family-with-teens"></i> --}}
                                        <i class="hicon hicon hicon-confirmation-instant"></i>
                                    </div>
                                    <h3 class="h5 card-title">Modern, Clean<br/> Vehicles</h3>
                                    <p class="card-desc">
                                        for a <br/> Comfortable Ride
                                    </p>
                                </div>
                            </li>
                            <li class="splide__slide">
                                <div class="transparent-card text-center rounded hover-effect">
                                    <div class="card-icon">
                                        <i class="hicon hicon-seriously-multilingual"></i>
                                    </div>
                                    <h3 class="h5 card-title">Professional, English <br/>Speaking Drivers</h3>
                                    <p class="card-desc">
                                        Friendly and <br/> Punctual
                                    </p>
                                </div>
                            </li>
                            <li class="splide__slide">
                                <div class="transparent-card text-center rounded hover-effect">
                                    <div class="card-icon">
                                        <i class="hicon hicon-more-money"></i>
                                    </div>
                                    <h3 class="h5 card-title">Fixed <br/>Pricing</h3>
                                    <p class="card-desc">
                                        no Surprises <br/> or Hidden Fees
                                    </p>
                                </div>
                            </li>
                            <li class="splide__slide">
                                <div class="transparent-card text-center rounded hover-effect">
                                    <div class="card-icon">
                                        <i class="hicon hicon-family-with-teens"></i>
                                    </div>
                                    <h3 class="h5 card-title">Family Focused <br/> Options</h3>
                                    <p class="card-desc">
                                    Child Seats <br/> Available
                                    </p>
                                </div>
                            </li>
                              <li class="splide__slide">
                                <div class="transparent-card text-center rounded hover-effect">
                                    <div class="card-icon">
                                        <i class="hicon hicon-time-clock"></i>
                                       
                                    </div>
                                    <h3 class="h5 card-title">24/7<br/> Support</h3>
                                    <p class="card-desc">
                                        Because Travel Doesn’t<br/> Keep Office Hours
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Why -->

       <!-- What We Offer -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-6 order-1 order-xl-0">
                    <!-- Image -->
                  
                                  <div class="image-info image-info-right">                            
                                <div class="image-center">
                                <img src="{{asset('account/img/hero/ab2.png')}}"  class="rounded" alt="" style="height:515px;width:500px">
                            </div>
                           
                          
                        </div>
                    
                    <!-- /Image -->
                </div>
                <div class="col-12 col-xl-6 order-0 order-xl-1">
                    <!-- Content -->
                    <div class="mb-5">
                        <div class="block-title">
                            {{-- <small class="sub-title">Great experience</small> --}}
                            <h2 class="h1 title">What We Offer</h2>
                        </div>
                      <p>Our services are tailored to suit Families, Couples, Solo Travelers, and Corporate clients always
                        with the same high standard of care.</p>
                        <div class="accordion accordion-flush accordion-why mb-4" id="acdWhy">
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#acdContent1" aria-expanded="false" aria-controls="acdContent1">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span>Airport Transfers</span>
                                    </button>
                                </h2>
                                <div id="acdContent1" class="accordion-collapse collapse" data-bs-parent="#acdWhy">
                                    <div class="accordion-body">
                                         CDG, Orly, and Beauvais
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#acdContent2" aria-expanded="false" aria-controls="acdContent2">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span>Disneyland Transfers</span>
                                    </button>
                                </h2>
                                <div id="acdContent2" class="accordion-collapse collapse" data-bs-parent="#acdWhy">
                                    <div class="accordion-body">
                                        Direct, Family-friendly Service
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#acdContent3" aria-expanded="false" aria-controls="acdContent3">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span>Paris City Tours</span>
                                    </button>
                                </h2>
                                <div id="acdContent3" class="accordion-collapse collapse" data-bs-parent="#acdWhy">
                                    <div class="accordion-body">
                                         Explore at Your Own Pace
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#acdContent4" aria-expanded="false" aria-controls="acdContent4">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span>Private Trips to Other Destinations</span>
                                    </button>
                                </h2>
                                <div id="acdContent4" class="accordion-collapse collapse" data-bs-parent="#acdWhy">
                                    <div class="accordion-body">
                                         Including Versailles, Giverny, and more
                                    </div>
                                </div>
                            </div>
                             <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#acdContent5" aria-expanded="false" aria-controls="acdContent5">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span> Multilingual Drivers</span>
                                    </button>
                                </h2>
                                <div id="acdContent5" class="accordion-collapse collapse" data-bs-parent="#acdWhy">
                                    <div class="accordion-body">
                                     English, French, and more Upon Request
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4">
                                <a href="{{ route('booknowpage') }}" class="btn btn-primary btn-uppercase mnw-180" id="btnSubmit">
                                    <span>Book Now</span>
                                    <i class="hicon hicon-flights-one-ways"></i>
                                </a>
                            </div>
                         
                           
                        </div>
                      
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /What We Offer -->
     <!-- Promise -->
      <section class="p-top-50 p-bottom-90" data-aos="fade">
        <div class="container">
            <div class="row g-0">
              
                <div class="col-12 col-xl-12 order-0 order-xl-0">
                    <!-- Content -->
                    <div class="pt-xl-4 mb-xl-0 mb-5">
                        <div class="block-title">                          
                            <h2 class="h1 title lh-sm">Our Promise</h2>
                        </div>
                        <p>
                            At Best Disney Transfer, we treat every guest like a VIP, ensuring your journey is just as magical as your destination. Whether it’s your first time visiting Paris or a return to the city’s enchantment, our mission is to make your transfer experience smooth, safe, and completely stress-free. From the moment you make your booking, you’ll feel the difference — with friendly communication, reliable service, and vehicles that are clean, comfortable, and well-maintained.</p>
                            
                        <p> Our professional drivers are punctual, courteous, and dedicated to providing top-tier service, so you can relax and focus on making memories. Whether you're heading to Disneyland Paris, the airport, a hotel, or any custom destination, we go the extra mile to ensure your ride is seamless from start to finish. At Best Disney Transfer, exceeding your expectations isn’t just a goal — it’s our standard.

                        </p>
                       
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /Promise -->
      
</main>
<!-- /Main -->
@endsection

