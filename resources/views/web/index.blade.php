@extends('layouts.web.master')
@section('content')
<!-- Main -->
<main>
    <!-- slider -->
    <section class="hero" data-aos="fade">
        <!-- Carousel -->
                     <div id="heroCarousel" class="hero-carousel carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <!-- Carousel item -->
                        <div class="hero-item carousel-item active">
                    <div class="hero-bg">
                        <img src="{{asset('account/img/hero/web1.png')}}"  alt="">
                    </div>
                    <div class="hero-caption text-sm-start">
                        <div class="container">
                            <div class="row">
                                  {{-- <div class="cloud1"> <img src="{{asset('account/img/hero/cloud1.png')}}"  alt=""></div> --}}
                                  {{-- <div class="cloud2"> <img src="{{asset('account/img/hero/cloud1.png')}}"  alt=""></div> --}}
                                <div class="col-12 col-md-6">
                                    <p  class="display-3 hero-title crouselheding1" style=" font-weight: 600;letter-spacing: -0.1px;" > Welcome <br/>to Best Disney <br/>Transfer</p>
                                </div>
                             </div>
                        </div>
                    </div>
                </div>
                <!-- /Carousel item -->
                <!-- Carousel item -->
                <div class="hero-item carousel-item">
                    <div class="hero-bg">
                        <img src="{{asset('account/img/hero/web2.png')}}" alt="">
                    </div>
                    <div class="hero-caption text-sm-start">
                        <div class="container">
                            <div class="row">
                                {{-- <div class="col-12 col-xxl-6 col-xl-7 col-md-10"> --}}
                                <div class="col-12 col-md-6">
                                    <p  class="display-3 hero-title crouselheding1" style=" font-weight: 600;letter-spacing: -0.1px;" > Comfort.<br/> Magic. <br/> Arrive.</p>
                                </div>
                                {{-- </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Carousel item -->
                <!-- Carousel item -->
                <div class="hero-item carousel-item">
                    <div class="hero-bg">
                        <img src="{{asset('account/img/hero/web3.png')}}" alt="">
                    </div>
                    <div class="hero-caption text-sm-start">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <p  class="display-3 hero-title crouselheding1" style="font-weight: 600;letter-spacing: -0.1px;" >Where <br/> Journeys <br/> Begin.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Carousel item -->
            </div>
            <div class="carousel-control">
                <button class="carousel-control-next prev-custom" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-prev next-custom" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <div class="carousel-indicators hero-indicators-right">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
        </div>
        <!-- Carousel -->
        <!-- Check tour -->
        <div class="container">
            <div class="row justify-content-end ">
                <div class="col-12 col-xl-6">
                    <div class="search-tours search-hero search-hero-half" >
                            <form id="bookingForm"  class="search-tour-form " action="{{route('submitcheckout')}}"  method="post">
                                @csrf

                            <div class="search-tour-input">
                                <div class="row g-3 g-xl-2">
                                    <div class="col-12">
                                        
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                   <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                       <label style="font-size:15px">Pickup Location</label>
                                       
                                        <div class="input-icon-group">
                                            <label for="txtKeyword" class="input-icon hicon hicon-flights-pin"></label>
                                            <select class="form-select dropdown-select shadow-sm" id="pickup_from" name="pickup_from" required autofocus onchange="getRate()">
                                                <option value="">Pickup Location</option> 

                                                   <!-- Paris Airports -->
                                                <optgroup label="Paris Airports">
                                                    <option value="CDG">CDG</option>
                                                    <option value="ORLY">ORLY</option>
                                                    <option value="Beauvais">Beauvais</option>
                                                    <option value="Bourget Airport">Bourget Airport</option>
                                                </optgroup>

                                                <!-- Paris -->
                                                <optgroup label="Paris">
                                                    <option value="Paris City">Paris City</option>
                                                    <option value="Paris Railway Station">Paris Railway Station</option>
                                                    <option value="Paris Hotels/Apartments">Paris Hotels/Apartments</option>
                                                </optgroup>

                                                <!-- Euro Disney Paris -->
                                                <optgroup label="Euro Disney Paris">
                                                    <option value="Disneyland">Disneyland</option>
                                                    <option value="Hotel near Disneyland">Hotel near Disneyland</option>
                                                      <option value="Disneyland Apartment">Disneyland Apartment</option>
                                                      <option value="Disneyland Airbnb">Disneyland Airbnb</option>
                                           
                                                </optgroup>

                                                <!-- Other -->
                                                <optgroup label="Other">
                                                    <option value="La Defense">La Defense</option>
                                                    <option value="Versailles">Versailles</option>
                                                </optgroup>
                                                {{-- Tour  --}}
                                                <optgroup label="Tour">
                                                    <option value="Mont Saint-Michel"> Mont Saint-Michel</option>
                                                    <option value="Giverny Jardin Des Monet">Giverny Jardin Des Monet</option>
                                                    <option value="Fontainebleau"> Fontainebleau</option>
                                                    <option value="Loire Valley"> Loire Valley </option>
                                                    <option value="D-Day Normandy">  D-Day Normandy </option>
                                                    <option value="Juno Beach">  Juno Beach </option>                                                   
                                                </optgroup>                                        
                                                                               
                                            </select>
                                            {{-- <input type="text" name="pickup_from" value="{{ old('pickup_from') }}"> --}}
                                            @error('pickup_from')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">                                                                               
                                        <label style="font-size:15px">Drop Location</label>
                                         <div class="input-icon-group">
                                             <label for="txtKeyword" class="input-icon hicon hicon-flights-pin"></label>
                    
                                             <select class="form-select dropdown-select shadow-sm" id="destination" name="destination" required autofocus onchange="getRate()">
                                                <option value="">Destination</option>

                                                  <!-- Paris Airports -->
                                                <optgroup label="Paris Airports">
                                                    <option value="CDG">CDG</option>
                                                    <option value="ORLY">ORLY</option>
                                                    <option value="Beauvais">Beauvais</option>
                                                    <option value="Bourget Airport">Bourget Airport</option>
                                                </optgroup>

                                                <!-- Paris -->
                                                <optgroup label="Paris">
                                                    <option value="Paris City">Paris City</option>
                                                    <option value="Paris Railway Station">Paris Railway Station</option>
                                                    <option value="Paris Hotels/Apartments">Paris Hotels/Apartments</option>
                                                </optgroup>

                                                <!-- Euro Disney Paris -->
                                                <optgroup label="Euro Disney Paris">
                                                    <option value="Disneyland">Disneyland</option>
                                                    <option value="Hotel near Disneyland">Hotel near Disneyland</option>
                                                      <option value="Disneyland Apartment">Disneyland Apartment</option>
                                                      <option value="Disneyland Airbnb">Disneyland Airbnb</option>
                                           
                                                </optgroup>

                                                <!-- Other -->
                                                <optgroup label="Other">
                                                    <option value="La Defense">La Defense</option>
                                                    <option value="Versailles">Versailles</option>
                                                </optgroup>
                                                {{-- Tour  --}}
                                                <optgroup label="Tour">
                                                    <option value="Mont Saint-Michel"> Mont Saint-Michel</option>
                                                    <option value="Giverny">Giverny</option>
                                                    <option value="Fontainebleau"> Fontainebleau</option>
                                                    <option value="Loire Valley"> Loire Valley</option>
                                                    <option value="D-Day Normandy">  D-Day Normandy </option>
                                                    <option value="Juno Beach">  Juno Beach </option>
                                                   
                                                </optgroup>   
                                            </select>

                                         </div>
                                    </div>
                                </div>                              
                               
                                <div class="row g-3">
                                    <!-- Pickup Date -->
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <label style="font-size:15px">Pickup Date</label>
                                        <label class="wrapper">
                                            <div class="input-icon-group tour-date">
                                                <label class="input-icon hicon hicon-menu-calendar hicon-bold" for="pick_up_date"></label>
                                                <input id="pick_up_date" name="pick_up_date" type="text" class="form-select shadow-sm" placeholder="Pick up date" data-input="" readonly="">
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Pickup Time -->
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <label style="font-size:15px">Pickup Time</label>
                                        @php
                                            $times = [];
                                            $start = strtotime('00:00');
                                            $end = strtotime('23:45');
                                            while ($start <= $end) {
                                                $times[] = date('H:i', $start);
                                                $start = strtotime('+15 minutes', $start);
                                            }
                                            $initialHour = $fHour ?? '00';
                                            $initialMinute = $fMin ?? '00';
                                            $pickup_time = $initialHour . ':' . $initialMinute;
                                        @endphp

                                        <select id="pickup_time" name="pickup_time" class="form-control" required autofocus="autofocus" onchange="updateRateWithTime()">
                                            @foreach ($times as $time)
                                                <option value="{{ $time }}" {{ $time == $pickup_time ? 'selected' : '' }}>{{ $time }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                          
                             
                                <div class="row g-3 g-xl-2 mb-3">
                                    <!-- Adults Input -->
                                    <div class="col-6 col-sm-6 col-md-3">
                                        <label style="font-size:15px">Adults</label>
                                        <div class="input-icon-group">
                                            <label class="input-icon hicon hicon-adults-line hicon-bold" for="adultcount"></label>
                                            <input id="adultcount" name="adultcount" type="text" class="form-control shadow-sm" placeholder="0">                                               
                                        </div>
                                    </div>

                                    <!-- Adults Buttons -->
                                    <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                        <div>
                                            <button type="button" class="plusiconhome_page me-2" onclick="increase('adultcount')">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                            <button type="button" class="plusiconhome_page" onclick="decrease('adultcount')">
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Kids Input -->
                                    <div class="col-6 col-sm-6 col-md-3">
                                        <label style="font-size:15px">Kids</label>
                                        <div class="input-icon-group">
                                            <label class="input-icon hicon hicon-adults-line hicon-bold" for="childcount"></label>
                                            <input id="childcount" name="childcount" type="text" class="form-control shadow-sm" placeholder="0">                                                 
                                        </div>
                                    </div>

                                    <!-- Kids Buttons -->
                                    <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                        <div>
                                            <button type="button" class="plusiconhome_page me-2" onclick="increase('childcount')">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                            <button type="button" class="plusiconhome_page" onclick="decrease('childcount')">
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Rate Display -->
                                    <div class="col-12">
                                        <input type="hidden" id="rate" name="rate" value="">
                                        <span id="rate_display" style="color:red">Please select your Pickup and Drop to Locations</span>
                                    </div>
                                </div>
                          
                                <div class="col-12" >
                                    <div class="mb-0">
                                        <button type="submit" class="btn btn-primary btn-uppercase w-100" id="booking">
                                            <i class="hicon hicon-mmb-my-booking hicon-md mr-1"></i>
                                            <span>Book now</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                         </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Check tour -->
        
    </section>
    <!-- /slider -->
    <!-- section one -->
    {{-- <section class="pb-4 text-center" data-aos="fade">
        <div class="container">
            <ul class="stats-list row g-0 justify-content-center">
                <li class="col-6 col-xl-3 d-flex justify-content-center">
                    <div class="stats-item">
                        <h3 class="h1 stats-number">+250</h3>
                        <p class="stats-desc">
                            Attractive tours <br> around Moliva
                        </p>
                    </div>
                </li>
                <li class="col-6 col-xl-3 d-flex justify-content-center">
                    <div class="stats-item">
                        <h3 class="h1 stats-number">+1.1M</h3>
                        <p class="stats-desc">
                            Clients from<br> around the world
                        </p>
                    </div>
                </li>
                <li class="col-6 col-xl-3 d-flex justify-content-center">
                    <div class="stats-item">
                        <h3 class="h1 stats-number">4.9</h3>
                        <p class="stats-desc">
                            <span class="star-rate-view star-rate-size-sm"><span class="star-value rate-50"></span></span>
                            <br>
                            <span>On Tripadvisor</span>
                        </p>
                    </div>
                </li>
                <li class="col-6 col-xl-3 d-flex justify-content-center">
                    <div class="stats-item">
                        <h3 class="h1 stats-number">+98%</h3>
                        <p class="stats-desc">
                            Our clients <br>are satisfied
                        </p>
                    </div>
                </li>
            </ul>
        </div>
    </section> --}}

    <!-- /section one -->   
    <!-- About -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-6 order-1 order-xl-0">
                    <!-- Image -->
                    
                        <div class="image-info image-info-right">                            
                            <div class="image-center">
                                <img src="{{asset('account/img/hero/dr1.png')}}" class="rounded w-900" alt="" style="height:408px;width:450px">
                            </div>                           
                        </div>
                   
                    <!-- /Image -->
                </div>
                <div class="col-12 col-xl-6 order-0 order-xl-1">
                    <!-- Content -->
                    <div class="mb-5 mb-xl-0">
                        <div class="block-title">
                            <small class="sub-title">Welcome to Best Disney Transfer</small>
                            <h2 class="h1 title">Your Parisian Travel Partner</h2>
                        </div>
                        <p>
                            Experience seamless, comfortable, and affordable travel in and around Paris with Best Disney Transfer. Whether you're heading to Disneyland Paris, arriving at Charles de Gaulle or Orly Airport, or planning a scenic tour of the city of lights, we're here to make your journey smooth and stress-free. Our professional English-speaking drivers, clean vehicles, and punctual service have made us a trusted choice for families, couples, solo travelers, and corporate clients visiting Paris from around the world.
                        </p>
                        <ul class="strength-list row g-0 pt-2">
                            <li class="col-12 col-md-6">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-confirmation-instant"></i>
                                    </span>
                                    <strong class="strength-title">Great travel experiences</strong>
                                </div>
                            </li>
                            <li class="col-12 col-md-6">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-menu-price-display"></i>
                                    </span>
                                    <strong class="strength-title">Fixed & transparent pricing</strong>
                                </div>
                            </li>
                            <li class="col-12 col-md-6">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-pay-on-checkin"></i>
                                    </span>
                                    <strong class="strength-title">24/7 customer support</strong>
                                </div>
                            </li>
                            <li class="col-12 col-md-6">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-agoda-price-guarante"></i>
                                    </span>
                                    <strong class="strength-title">Modern, clean vehicles</strong>
                                </div>
                            </li>
                            <li class="col-12 col-md-6">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-travelers"></i>
                                        {{-- <i class="hicon hicon-150 hicon-pay-on-checkin"></i> --}}
                                    </span>
                                    <strong class="strength-title">Child seats available on request</strong>
                                </div>
                            </li>
                            <li class="col-12 col-md-6">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-poi"></i>
                                        {{-- <i class="hicon hicon-150 hicon-agoda-price-guarante"></i> --}}
                                    </span>
                                    <strong class="strength-title">Multilingual drivers</strong>
                                </div>
                            </li>
                        </ul>
                        {{-- <div class="pt-3">
                            <a href="about.html" class="btn btn-primary btn-uppercase mnw-180">
                                <span>BOOK YOUR JOURNEY</span>
                                <i class="hicon hicon-flights-one-ways"></i>
                            </a>
                        </div> --}}
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /About -->
      <!-- Services -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <!-- Types -->
            <div class="block-title text-center pb-4">
                <small class="sub-title card-title">Our Services</small>
                <h2 class="h1 title card-title lh-xs">What We Offer</h2>
            </div>
            <!-- /Title -->
            <div class="row g-3 g-xl-4">
                <div class="col-12 col-xl-3 col-md-6">
                    <span class="info-card hover-effect shadow-sm text-center rounded">
                        <div class="card-icon">
                            <i class="hicon hicon-family-with-teens"></i>
                        </div>
                        <h3 class="h4 card-title">Airport Transfers</h3>
                        <p class="card-desc">Landing in Paris? We offer stress-free pickups from CDG, Orly, and Beauvais airports — with a driver waiting, ready to assist and get you moving smoothly.</p>
                        {{-- <span class="card-link">
                            <span>BOOK NOW</span>
                            <i class="hicon hicon-flights-one-ways"></i>
                        </span> --}}
                    </span>
                </div>
                <div class="col-12 col-xl-3 col-md-6">
                    <span class="info-card hover-effect shadow-sm text-center rounded">
                        <div class="card-icon">
                            <i class="hicon hicon-regular-travel-protection"></i>
                        </div>
                        <h3 class="h4 card-title">Disneyland Transfers</h3>
                        <p class="card-desc">Start the magic early with private transfers from your hotel or airport to Disneyland Paris — family-friendly vehicles and stress-free service guaranteed.
                        </p>
                        {{-- <span class="card-link">
                            <span>BOOK NOW</span>
                            <i class="hicon hicon-flights-one-ways"></i>
                        </span> --}}
                    </span>
                </div>
                <div class="col-12 col-xl-3 col-md-6">
                    <span class="info-card hover-effect shadow-sm text-center rounded">
                        <div class="card-icon">
                            <i class="hicon hicon-tours"></i>
                        </div>
                        <h3 class="h4 card-title">Paris City Tours</h3>
                        <p class="card-desc">Discover Paris with personalized tours to iconic landmarks and hidden gems. We tailor each trip to your interests for a comfortable and unique experience.</p>
                        {{-- <span class="card-link">
                            <span>BOOK NOW</span>
                            <i class="hicon hicon-flights-one-ways"></i>
                        </span> --}}
                    </span>
                </div>
                  <div class="col-12 col-xl-3 col-md-6">
                    <span class="info-card hover-effect shadow-sm text-center rounded">
                        <div class="card-icon">
                            <i class="hicon hicon-regular-hiking"></i>
                        </div>
                        <h3 class="h4 card-title">Other Destinations</h3>
                        <p class="card-desc">Planning a trip to Versailles, Giverny or Loire Valley? We offer custom long-distance transfers with a private driver, letting you travel at your own pace.</p>
                        {{-- <span class="card-link">
                            <span>BOOK NOW</span>
                            <i class="hicon hicon-flights-one-ways"></i>
                        </span> --}}
                    </span>
                </div>
            </div>
            <!-- /Types -->
        </div>
    </section>
    <!-- /Services -->
     <!-- feet/booikng price -->
    {{-- <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-6">
                    <!-- Image -->
                    <div class="pe-xl-5 mb-5 mb-xl-0">
                        <div class="block-title mb-5">
                            <small class="sub-title">Welcome to Best Disney Transfer</small>
                            <h2 class="h1 title">Fleet</h2>
                        </div>
                        <div class="image-info image-info-right">
                            
                            <div class="image-center">
                                <img src="{{asset('account/img/hero/dr3.png')}}" class="rounded w-100" alt="" style="height:400px;width:450px">
                            </div>
                           
                        </div>
                    </div>
                    <!-- /Image -->
                </div>
                <div class="col-12 col-xl-6">
                    <!-- Content -->
                    <div class="image-info">
                       
                        <div class="image-center mb-4">
                            <img src="{{asset('account/img/hero/dr2.png')}}" class="rounded w-100" alt="" style="height:300px">
                        </div>
                    </div>
                    <div class="">
                        <p>At Best Disney Transfers, we take pride in operating a modern fleet of well-maintained vehicles designed to meet the needs of individuals, families, and groups of all sizes. Our vehicles are fully air-conditioned, insured, and equipped with the latest features to ensure maximum comfort and safety throughout your journey. Whether you're heading to Disneyland Paris or any other destination, you can count on us for a smooth, reliable, and enjoyable travel experience.</p>
                        <p>
                            All vehicles are air-conditioned, insured, and equipped for comfort and safety
                        </p>
                        <ul class="strength-list row g-0 pt-2">
                            <li class="col-12 col-md-12">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-confirmation-instant"></i>
                                    </span>
                                    <strong class="strength-title">Sedans for up to 3 passengers</strong>
                                </div>
                            </li>
                            <li class="col-12 col-md-12">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-menu-price-display"></i>
                                    </span>
                                    <strong class="strength-title">Minivans for families and small groups</strong>
                                </div>
                            </li>
                            <li class="col-12 col-md-12">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-pay-on-checkin"></i>
                                    </span>
                                    <strong class="strength-title">Luxury vehicles on request</strong>
                                </div>
                            </li>                            
                        </ul>
                       
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section> --}}

       <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-6">
                    <!-- Image -->
                    <div class="mb-xl-0">
                        <div class="block-title" style="margin-bottom:100px">
                            <small class="sub-title">Welcome to Best Disney Transfer</small>
                            <h2 class="h1 title">Fleet</h2>
                        </div>
                        <div class="image-info image-info-right ">
                           
                            <div class="image-center">                               
                                 <img src="{{asset('account/img/hero/dr3.png')}}" class="rounded" alt="" style="width:470px">
                            </div>
                           
                        </div>
                    </div>
                    <!-- /Image -->
                </div>
                <div class="col-12 col-xl-6">
                    <!-- Content -->
                    <div class="image-info mt-2">
                        
                        <div class="image-center mb-2">
                             <img src="{{asset('account/img/hero/dr2.png')}}" class="rounded w-100" alt="" >
                        </div>
                    </div>
                    <div class="">
                        <p>
                           

                            At Best Disney Transfers, we take pride in operating a modern fleet of well-maintained vehicles designed to meet the needs of individuals, families, and groups of all sizes. Our vehicles are fully air-conditioned, insured, and equipped with the latest features to ensure maximum comfort and safety throughout your journey.
                        </p>
                        <ul class="strength-list row g-0 pt-2">
                            <li class="col-12 col-md-12">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-confirmation-instant"></i>
                                    </span>
                                    <strong class="strength-title">Sedans for up to 3 passengers</strong>
                                </div>
                            </li>
                             <li class="col-12 col-md-12">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-pay-on-checkin"></i>
                                    </span>
                                    <strong class="strength-title">Luxury vehicles on request</strong>
                                </div>
                            </li>   
                            <li class="col-12 col-md-12">
                                <div class="strength-item">
                                    <span class="strength-icon">
                                        <i class="hicon hicon-150 hicon-menu-price-display"></i>
                                    </span>
                                    <strong class="strength-title">Minivans for families and small groups</strong>
                                </div>
                            </li>
                                                    
                        </ul>
                       
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /feet/booikng price -->
      <!-- Booking -->
    <section class="p-top-120 p-bottom-120 bg-dark" data-aos="fade">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-12 col-xl-8">
                    <div class="text-center">
                        <div class="block-title">
                            <small class="sub-title text-light">Start Exploring</small>
                            <h2 class="h1 title text-white">Are you ready for adventures in Paris?</h2>
                        </div>
                        <div class="d-md-inline-flex align-items-md-center">
                            <a href="{{ route('booknowpage') }}" class="btn btn-outline-light btn-uppercase mnw-180 me-2 ms-2 mt-4">
                                <i class="hicon hicon hicon-bold hicon-menu-calendar"></i>
                                <span>Book Now</span>
                            </a>
                            <a href="{{ route('contactus') }}" class="btn btn-outline-light btn-uppercase mnw-180 me-2 ms-2 mt-4">
                                <i class="hicon hicon hicon-email-envelope"></i>
                                <span>Contact Us</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Booking -->
    <!-- Why -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-6 order-1 order-xl-0">
                    <!-- Image -->
                    <div class="pe-xl-5">
                        <div class="image-info image-info-right">
                            <div class="image-center">
                                <img src="{{asset('account/img/hero/dr4.png')}}" class="rounded" alt="" style="height:530px;width:500px">
                            </div>
                           
                        </div>
                    </div>
                    <!-- /Image -->
                </div>
                <div class="col-12 col-xl-6 order-0 order-xl-1">
                    <!-- Content -->
                    <div class="mb-5">
                        <div class="block-title">
                            <small class="sub-title">Great experience</small>
                            <h2 class="h1 title">Booking & Pricing</h2>
                        </div>
                        <p>
                            Booking your transfer is simple and hassle-free with our user-friendly online reservation system. In just a few clicks, you can get an instant quote, select your preferred vehicle, and confirm your ride — all from the comfort of your home. Whether you're planning ahead or need a last-minute transfer, we make the process fast, convenient, and secure, ensuring a smooth start to your journey. We offer:
                        </p>
                        <div class="accordion accordion-flush accordion-why mb-4" id="acdWhy">
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <span class="accordion-button collapsed" aria-expanded="false">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span>Transparent fixed prices (no hidden fees)</span>
                                    </span>
                                </h2>
                               
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <span class="accordion-button collapsed" aria-expanded="false">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span>Free cancellation up to 24 hours before your trip
</span>
                                    </span>
                                </h2>
                                
                            </div>
                            <div class="accordion-item bg-transparent">
                                <h2 class="accordion-header">
                                    <span class="accordion-button collapsed" aria-expanded="false">
                                        <i class="hicon hicon-bold hicon-positive"></i>
                                        <span>No extra charges for flight delays</span>
                                    </span>
                                </h2>
                               
                            </div>
                           
                        </div>
                        <a href="{{ route('destinations') }}" class="btn btn-primary btn-uppercase mnw-180" id="btnSubmit">
                            <span>Destinations</span>
                            {{-- <i class="hicon hicon-flights-one-ways"></i> --}}
                        </a>
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /Why -->

    <!-- first section -->
    {{-- <section data-aos="fade">
        <div class="container text-center"><!-- Center all content -->
            <!-- Title -->
            <div class="pb-4">
                <div class="block-title">
                    <h2 class="headingtitle">Paris & Disneyland Private Airport Transfers</h2>
                </div>
            </div>
            <!-- /Title -->

            <div class="row justify-content-center">
                <div class="col-12 col-md-12 col-xl-12 howitwork"><!-- Narrowed and centered -->
                    <p>
                        Experience seamless, comfortable, and affordable travel in and around Paris with Best Disney
                        Transfer. Whether you're heading to Disneyland Paris, arriving at Charles de Gaulle or Orly
                        Airport, or planning a scenic tour of the city of lights, we're here to make your journey smooth
                        and stress-free.
                    </p>
                    <p>
                        Our professional English-speaking drivers, clean vehicles, and punctual service have made us a
                        trusted choice for families, couples, solo travelers, and corporate clients visiting Paris from
                        around the world.
                    </p>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- first section -->
    <!-- second section -->
   
    <!-- /second section  -->
 
     <!-- Tour types -->
  
    <!-- /Tour types -->

 
   
</main>
<!-- /Main -->
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const maxTotalCount = 16;
    const maxAdults = 8;
    const maxKids = 8;

    function increase(id) {
        let $input = $('#' + id);
        let value = parseInt($input.val()) || 0;

        let adultCount = parseInt($('#adultcount').val()) || 0;
        let childCount = parseInt($('#childcount').val()) || 0;
        let totalCount = adultCount + childCount;

        if (id === 'adultcount' && adultCount < maxAdults && totalCount < maxTotalCount) {
            $input.val(adultCount + 1);
        } else if (id === 'childcount' && childCount < maxKids && totalCount < maxTotalCount) {
            $input.val(childCount + 1);
        }

        getRate();
        updateButtonStates();
    }

    function decrease(id) {
        let $input = $('#' + id);
        let value = parseInt($input.val()) || 0;

        if (value > 0) {
            $input.val(value - 1);
            getRate();
        }

        updateButtonStates();
    }

    function updateButtonStates() {
        let adultCount = parseInt($('#adultcount').val()) || 0;
        let childCount = parseInt($('#childcount').val()) || 0;
        let totalCount = adultCount + childCount;

        // Adults
        $('#increase_adult').prop('disabled', adultCount >= maxAdults || totalCount >= maxTotalCount);
        $('#decrease_adult').prop('disabled', adultCount <= 0);

        // Children
        $('#increase_child').prop('disabled', childCount >= maxKids || totalCount >= maxTotalCount);
        $('#decrease_child').prop('disabled', childCount <= 0);
    }

    // let baseRate = 0; // Store fetched base rate globally
     function getRate() {
        let pickup = $('#pickup_from').val();
        let destination = $('#destination').val();
        let pickupTime = $('#pickup_time').val();
        let $rateField = $('#rate');
        let $rateDisplay = $('#rate_display');

        let adultCount = parseInt($('#adultcount').val()) || 0;
        let childCount = parseInt($('#childcount').val()) || 0;
        let totalCount = adultCount + childCount;

        if (pickup && destination) {
            $rateDisplay.text("Fetching rate...");
            $rateField.prop('disabled', true);

            $.ajax({
                url: '/get-rate',
                method: 'GET',
                data: {
                    pickup: pickup,
                    destination: destination,
                    total_count: totalCount
                },
                success: function(data) {
                  
                    let baseRate = 0;

                    if (data.success) {
                        baseRate = parseFloat(String(data.rate).replace(/[^\d.]/g, '')) || 0;

                        // Time-based surcharge (21:00 to 05:59)
                        if (pickupTime) {
                            const hour = parseInt(pickupTime.split(':')[0]);
                            if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                                baseRate += 15;
                            }
                        }

                        $rateField.val(baseRate.toFixed(2));
                        $rateDisplay.text(`Your Travel Fare is €${baseRate.toFixed(2)}`);
                    } else {
                        $rateField.val('');
                        $rateDisplay.text('No rate found.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching rate:', error);
                    $rateField.val('');
                    $rateDisplay.text('Error fetching rate.');
                },
                complete: function() {
                    $rateField.prop('disabled', false);
                }
            });
             
        }
    }


    // function getRatecountincrease() {
    //     let pickup = $('#pickup_from').val();
    //     let destination = $('#destination').val();
    //     let $rateField = $('#rate');
    //     let $rateDisplay = $('#rate_display');
    //     let pickupTime = $('#pickup_time').val();

    //     let adultCount = parseInt($('#adultcount').val()) || 0;
    //     let childCount = parseInt($('#childcount').val()) || 0;
    //     let totalCount = adultCount + childCount;

    //     if (pickup && destination) {
    //         $rateDisplay.text("Fetching rate...");
    //         $rateField.prop('disabled', true);

    //         $.ajax({
    //             url: '/get-rate',
    //             method: 'GET',
    //             data: {
    //                 pickup: pickup,
    //                 destination: destination,
    //                 total_count: totalCount
    //             },
    //             success: function(data) {
    //                 let baseRate = 0;

    //                 if (data.success) {
                        

    //                     baseRate = parseFloat(data.rate.replace(/[^\d.]/g, '')) || 0;
    //                     $rateField.val(baseRate);
    //                       if (pickupTime) {
    //                         const hour = parseInt(pickupTime.split(':')[0]);
    //                         if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
    //                              baseRate += 15;
    //                         }
    //                     }
    //                     $rateDisplay.text(`Your Travel Fare is €${baseRate.toFixed(2)}`);
    //                 } else {
    //                     $rateField.val('');
    //                     $rateDisplay.text('No rate found.');
    //                 }
    //             },
    //             error: function(xhr, status, error) {
    //                 console.error('Error fetching rate:', error);
    //                 $rateField.val('');
    //                 $rateDisplay.text('Error fetching rate.');
    //             },
    //             complete: function() {
    //                 $rateField.prop('disabled', false);
    //             }
    //         });
    //     }
    // }

    function updateRateWithTime() {
        getRate();
    }
   

</script>




{{-- let baseRate1 = 0;
const baseRate = {{ $rate }};
const maxAdults = 16;
const maxKids = 16;
const maxChecked = 6;
const maxHand = 5;

const rateSteps = {
    5: 20,
    8: 10,
    9: 115,
    12: 15,
    13: 20,
    16: 10,
    17: 115,
    20: 15,
    21: 20,
    24: 10,
    25: 115,
    28: 15,
    29: 20,
    32: 20
};

function updateRateAndCard(isInit = false) {
    const adults = parseInt($('#adult_count').val()) || 0;
    const kids = parseInt($('#child_count').val()) || 0;
    const checked = parseInt($('#lauggage_count').val()) || 0;
    const hand = parseInt($('#hand_luggage_count').val()) || 0;
    const total = adults + kids;

    const $carCard = $('#car_card');
    const $vanCard = $('#van_card');
    const $carRate = $('#car_rate');
    const $vanRate = $('#van_rate');
    const $priceSpan = $('#price');
    const $totalRateInput = $('#total_rate');
    const $vehicleTypeInput = $('#vehicle_type');
    const $boosterSection = $('#child_booster_section');

    $carCard.removeClass('selected disabled');
    $vanCard.removeClass('selected disabled');

    $carRate.show().text(`€${baseRate}`);
    $vanRate.show().text(`€${baseRate + 20}`);

    $boosterSection.toggle(kids > 0);

    if (total === 0 && checked === 0 && hand === 0) {
        $priceSpan.text(`€${baseRate}`);
        $totalRateInput.val(baseRate);
        $vehicleTypeInput.val('');
        return;
    }

    const needsVan = total > 4 || checked > 2 || hand > 2;

    if (needsVan) {
        $vanCard.addClass('selected');
        $carCard.addClass('disabled');
        $vehicleTypeInput.val('Van');

        if (!isInit) {
            let rate = baseRate + 20;
            if (rateSteps[total]) rate += rateSteps[total];
            $priceSpan.text(`€${rate}`);
            $totalRateInput.val(rate);
        }

    } else {
        $carCard.addClass('selected');
        $vanCard.addClass('disabled');
        $vehicleTypeInput.val('Car');

        if (!isInit) {
            let rate = baseRate;
            if (rateSteps[total]) rate += rateSteps[total];
            $priceSpan.text(`€${rate}`);
            $totalRateInput.val(rate);
        }
    }

    $(`button[onclick*="changeCount('adult_count', 1)"]`).prop('disabled', adults >= maxAdults);
    $(`button[onclick*="changeCount('child_count', 1)"]`).prop('disabled', kids >= maxKids);
    $(`button[onclick*="changeCount('lauggage_count', 1)"]`).prop('disabled', checked >= maxChecked);
    $(`button[onclick*="changeCount('hand_luggage_count', 1)"]`).prop('disabled', hand >= maxHand);

    $('#info-passengers').text(total);
    $('#info-luggage').text(checked + hand);
    $('#info-car').text($vehicleTypeInput.val() === 'Car' ? 1 : 0);
    $('#info-van').text($vehicleTypeInput.val() === 'Van' ? 1 : 0);
}

function changeCount(id, delta) {
    const $input = $('#' + id);
    let value = parseInt($input.val()) || 0;

    if ((delta === 1 && value >= 16) || (delta === -1 && value <= 0)) return;

    value += delta;
    $input.val(value);
    updateRateAndCard();
}

function increase(id) {
    const $input = $('#' + id);
    $input.val((parseInt($input.val()) || 0) + 1);
    updateRateAndCard();
}

function decrease(id) {
    const $input = $('#' + id);
    let value = parseInt($input.val()) || 0;
    if (value > 0) {
        $input.val(value - 1);
        updateRateAndCard();
    }
}

function getRate() {
    const pickup = $('#pickup_from').val();
    const destination = $('#drop_location').val();

    if (pickup && destination) {
        $.get(`/get-rate?pickup=${encodeURIComponent(pickup)}&destination=${encodeURIComponent(destination)}`, function (data) {
            if (data.success) {
                baseRate1 = parseFloat(data.rate.replace(/[^\d.]/g, '')) || 0;

                const adults = parseInt($('#adult_count').val()) || 0;
                const kids = parseInt($('#child_count').val()) || 0;
                const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;
                const total = adults + kids;

                let finalRate = baseRate1;
                if (total > 4 || checked > 2 || hand > 2) {
                    finalRate += 20;
                }
                if (rateSteps[total]) {
                    finalRate += rateSteps[total];
                }

                $('#total_rate').val(finalRate.toFixed(2));
                $('#price').text(`€${finalRate.toFixed(2)}`);
            }
            updateRateAndCard();
        });
    }
}

function updateRateWithTime() {
    const pickupTime = $('#pickup_time').val();
    const adults = parseInt($('#adult_count').val()) || 0;
    const kids = parseInt($('#child_count').val()) || 0;
    const totalPassengers = adults + kids;

    let rate = baseRate;

    if (pickupTime) {
        const [hour] = pickupTime.split(':').map(Number);
        if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
            rate += 15;
        }
    }

    if (rateSteps[totalPassengers]) {
        rate += rateSteps[totalPassengers];
    }

    $('#price').text(`€${rate.toFixed(2)}`);
    $('#total_rate').val(rate);
}

// Init logic on document ready
$(document).ready(function () {
    updateRateAndCard();
    $('#car_card, #van_card').css('pointer-events', 'none'); // Make them unclickable
});
   --}}
   {{-- // const rateSteps = {
//   5: 20, 8: 10, 9: 115,
//   12: 15, 13: 20, 16: 10,
//   17: 115, 20: 15, 21: 20,
//   24: 10, 25: 115, 28: 15,
//   29: 20, 32: 20
// };

// let currentBaseRate = 0;

// function getRate() {
//   const pickup = $('#pickup_from').val();
//   const destination = $('#drop_location').val();
//   const pickupTime = $('#pickup_time').val();

//   if (pickup && destination) {
//     $.get(`/get-rate?pickup=${encodeURIComponent(pickup)}&destination=${encodeURIComponent(destination)}`, function (data) {
//       if (data.success) {
//         let baseRate = parseFloat(data.rate.replace(/[^\d.]/g, '')) || 0;
//         currentBaseRate = baseRate;
//         updateFinalRate();
//       }
//     });
//   }
// }

// function updateFinalRate() {
//   const adults = parseInt($('#adult_count').val()) || 0;
//   const kids = parseInt($('#child_count').val()) || 0;
//   const checked = parseInt($('#lauggage_count').val()) || 0;
//   const hand = parseInt($('#hand_luggage_count').val()) || 0;
//   const total = adults + kids;

// let extraCharge = 0;
// if (rateSteps.hasOwnProperty(total)) {
//   extraCharge += rateSteps[total];
// }

//   const pickupTime = $('#pickup_time').val();
//   if (pickupTime) {
//     const [hour] = pickupTime.split(':').map(Number);
//     if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
//       extraCharge += 15;
//     }
//   }

//   const finalRate = currentBaseRate + extraCharge;

//   $('#total_rate').val(finalRate.toFixed(2));
//   $('#price').text(`€${finalRate.toFixed(2)}`);
//   $('#extra_charge_info').text(`Passenger Surcharge: €${extraCharge}`);

//   const selectedVehicle = $('#vehicle_type').val();
//   if (selectedVehicle === 'Car') {
//     $('#car_rate').text(`€${finalRate.toFixed(2)}`).show();
//     $('#van_rate').hide();
//   } else {
//     $('#van_rate').text(`€${finalRate.toFixed(2)}`).show();
//     $('#car_rate').hide();
//   }

//   $('#info-passengers').text(total);
//   $('#info-luggage').text(checked + hand);
//   $('#info-car').text(selectedVehicle === 'Car' ? 1 : 0);
//   $('#info-van').text(selectedVehicle === 'Van' ? 1 : 0);

//   autoSelectVehicleCard();
// }

// function changeCount(fieldId, change) {
//   let $input = $('#' + fieldId);
//   let value = parseInt($input.val()) || 0;
//   let newValue = value + change;
//   if (newValue < 0) newValue = 0;
//   $input.val(newValue);
//   updateFinalRate();
// }

// function selectVehicle(vehicle) {
//   $('#vehicle_type').val(vehicle);
//   $('.vehicle-card').removeClass('selected-card');
//   vehicle === 'Car' ? $('#car_card').addClass('selected-card') : $('#van_card').addClass('selected-card');
//   getRate();
// }

// function autoSelectVehicleCard() {
//   const adults = parseInt($('#adult_count').val()) || 0;
//   const kids = parseInt($('#child_count').val()) || 0;
//   const checked = parseInt($('#lauggage_count').val()) || 0;
//   const hand = parseInt($('#hand_luggage_count').val()) || 0;

//   const totalPassengers = adults + kids;
//   const maxCarPassengers = 4;
//   const maxCarChecked = 2;
//   const maxCarHand = 2;

//   if (totalPassengers > maxCarPassengers || checked > maxCarChecked || hand > maxCarHand) {
//     selectVehicle('Van');
//   } else {
//     selectVehicle('Car');
//   }
// }

// $(document).ready(function () {
//   autoSelectVehicleCard();
//   getRate();

//   $('#pickup_time').on('change', function () {
//     autoSelectVehicleCard();
//     getRate();
//   });
// });

   
       
// function changeCount(fieldId, change) {
//     // console.log(parseInt($('#total_rate').val()) || 0);
//   let $input = $('#' + fieldId);
//   let value = parseInt($input.val()) || 0;
//   let newValue = value + change;

//   if (newValue < 0) newValue = 0;

//   $input.val(newValue);

//   const adults = parseInt($('#adult_count').val()) || 0;
//   const kids = parseInt($('#child_count').val()) || 0;
//   const checked = parseInt($('#lauggage_count').val()) || 0;
//   const hand = parseInt($('#hand_luggage_count').val()) || 0;
//   const total = adults + kids;

// let extraCharge = 0;
// if (rateSteps.hasOwnProperty(total)) {
//   extraCharge += rateSteps[total];
// }






// console.log("Total passengers:", total);
// console.log("Extra charge for total:", rateSteps[total]);

//   // Time-based surcharge (optional if you want)
//   const pickupTime = $('#pickup_time').val();
//   if (pickupTime) {
//     const [hour] = pickupTime.split(':').map(Number);
//     if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
//       extraCharge += 15;
//     }
//   }

//   const finalRate = parseInt($('#total_rate').val()) || 0 + extraCharge;

//   $('#total_rate').val(finalRate.toFixed(2));
//   $('#price').text(`€${finalRate.toFixed(2)}`);
//   $('#extra_charge_info').text(`Passenger Surcharge: €${extraCharge}`);

//   // Update info badges and vehicle display
//   $('#info-passengers').text(total);
//   $('#info-luggage').text(checked + hand);

//   const selectedVehicle = $('#vehicle_type').val();
//   if (selectedVehicle === 'Car') {
//     $('#car_rate').text(`€${finalRate.toFixed(2)}`).show();
//     $('#van_rate').hide();
//   } else {
//     $('#van_rate').text(`€${finalRate.toFixed(2)}`).show();
//     $('#car_rate').hide();
//   }

//   autoSelectVehicleCard();
// } --}}


