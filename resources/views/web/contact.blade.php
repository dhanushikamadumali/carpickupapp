@extends('layouts.web.master')
@section('content')
<!-- Main -->
<main>
        <!-- Title -->
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            <img src="{{asset('account/img/hero/ff3.png')}}" alt="">
        </div>
        <div class="bg-content container">
            <div class="hero-page-title">
                {{-- <span class="hero-sub-title">Contact Us</span> --}}
                <p class="display-3 hero-title crouselheding1" style="font-weight: 600;letter-spacing: -0.1px;" >Contact Us</p>
            </div>
        </div>
    </section>
    <!-- /Title -->
    <!-- About -->
    <section class="bg-gray-gradient p-bottom-50" data-aos="fade">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6">
                    <!-- Contac Information -->
                    <div class="p-top-50 mb-4">
                        <div class="border-bottom pb-4 mb-4">
                            <h1 class="headingtitle">Ready to help you!</h1>
                        </div>
                        <p class="mb-4">Have a question or a special request?</p>
                        <div class="row">
                            <div class="col-12">
                                <div class="fw-medium mb-3">
                                    <i class="hicon hicon-flights-pin text-primary me-2"></i>                              

                                        11 Square De L’avre, Boulogne-Billancourt, 92100, France                              
                                       
                                </div>
                                
                                
                            </div>
                            <div class="col-12">
                                <div class="fw-medium mb-3">
                                    <i class="hicon hicon-telephone text-primary me-2"></i>
                                   
                                        <span>+33 652-466-694</span>
                                   
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="fw-medium mb-3">
                                    <i class="hicon hicon-email-envelope text-primary me-2"></i>
                                   
                                        <a>info@bestdisneytransfer.com</a>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Contac Information -->
                </div>
                <div class="col-12 col-xl-6">
                    <!-- Contact Form -->
                    <div class="form-contact rounded shadow-sm">
                            <form class="search-tour-form" action="{{route('contactdetails')}}" method="post">
                            @csrf
                            <div class="border-bottom pb-4 mb-4">
                                <h1 class="headingtitle">Looking for any help?</h1>
                            </div>
                            <div class="alert d-none" role="alert" id="msg_alert"></div>
                            <div class="form-floating mb-4">
                                <input id="txtYourName" type="text" name="name" class="form-control shadow-sm" placeholder="Your Name" required="">
                                <label for="txtYourName">Your Name *</label>
                                    @error('name')
                                    <div style="color:red">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="form-floating mb-4">
                                <input id="txtEmail" type="email" name="email" class="form-control shadow-sm" placeholder="Email" required="">
                                <label for="txtEmail">Your Email *</label>
                                    @error('email')
                                    <div style="color:red">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="form-floating mb-4">
                                <textarea id="txtMessage" name="comment" class="form-control shadow-sm" placeholder="Message" style="height: 150px"></textarea>
                                <label for="txtMessage">Message *</label>
                            </div>
                            <div class="col-12" >
                                <div class="mb-0">
                                    <button type="submit" class="btn btn-primary btn-uppercase w-100" id="booking" style="font-size:10px">
                                        <i class="hicon hicon-email-envelope hicon-md mr-1"></i>
                                        <span>Send message</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /Contact Form -->
                </div>
            </div>
        </div>
    </section>
    <!-- /About -->
     <!-- Why -->
     <section class="p-top-50 p-bottom-20 " data-aos="fade">
        <div class="container">
            <div class="container py-5">
            <div class="row">
                <div class="block-title">
                    <h2 class="headingtitle">Frequently Asked Questions</h2>
                </div>
            </div>
                <div class="row g-5">
                    <!-- Left Column -->
                    <div class="col-12 col-xl-6 ">
                        <div class="mb-5">
                            
                            <div class="accordion accordion-flush" id="faqAccordion1">
                                <!-- Question 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading1">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                            <i class="fa fa-square me-2" style="color:#000"></i>
                                            <span style="font-size:18px;font-weight:600;color:#000">How do I book a transfer with Best Disney Transfer?</span>
                                        </button>
                                    </h2>
                                    <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#faqAccordion1">
                                        <div class="accordion-body" style="text-align:justify">
                                            You can easily book your transfer through our website using the reservation form, or by contacting us directly via email or phone. We recommend booking in advance to secure your preferred time slot.
                                        </div>
                                    </div>
                                </div>

                                <!-- Question 2 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                            <i class="fa fa-square me-2" style="color:#000"></i>
                                            <span style="font-size:18px;font-weight:600;color:#000">Are your prices fixed?</span>
                                        </button>
                                    </h2>
                                    <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#faqAccordion1">
                                        <div class="accordion-body" style="text-align:justify">
                                            Yes, all our prices are fixed and transparent. There are no hidden fees, and your quoted price includes all taxes, tolls, and luggage handling.
                                        </div>
                                    </div>
                                </div>

                                <!-- Question 3 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                            <i class="fa fa-square me-2" style="color:#000"></i>
                                            <span style="font-size:18px;font-weight:600;color:#000">What if my flight is delayed?</span>
                                        </button>
                                    </h2>
                                    <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqAccordion1">
                                        <div class="accordion-body" style="text-align:justify">
                                            No need to worry. We monitor flight arrivals in real-time and adjust pickup times accordingly. Your driver will be informed of any delay and will wait for you at no extra charge.
                                        </div>
                                    </div>
                                </div>

                                <!-- Question 4 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                            <i class="fa fa-square me-2" style="color:#000"></i>
                                            <span style="font-size:18px;font-weight:600;color:#000">Where will I meet my driver at the airport?</span>
                                        </button>
                                    </h2>
                                    <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqAccordion1">
                                        <div class="accordion-body" style="text-align:justify">
                                            Your driver will be waiting for you at the arrival hall, holding a sign with your name. Detailed meeting instructions will be sent to you after booking.
                                        </div>
                                    </div>
                                </div>
                                 <!-- Question 5 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading5">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                            <i class="fa fa-square me-2" style="color:#000"></i>
                                            <span style="font-size:18px;font-weight:600;color:#000">Do your drivers speak English?</span>
                                        </button>
                                    </h2>
                                    <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#faqAccordion2">
                                        <div class="accordion-body" style="text-align:justify">
                                            Absolutely. Our drivers are professional, courteous, and fluent in English. Many also speak other languages upon request.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-12 col-xl-6">
                        <div class="accordion accordion-flush" id="faqAccordion2">
                           
                            <!-- Question 6 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading6">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                                        <i class="fa fa-square me-2" style="color:#000"></i>
                                        <span style="font-size:18px;font-weight:600;color:#000">Is your service available 24/7?</span>
                                    </button>
                                </h2>
                                <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#faqAccordion2">
                                    <div class="accordion-body" style="text-align:justify">
                                        Yes, we operate 24 hours a day, 7 days a week, including public holidays.
                                    </div>
                                </div>
                            </div>

                          

                            <!-- Question 8 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading8">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                        <i class="fa fa-square me-2" style="color:#000"></i>
                                        <span style="font-size:18px;font-weight:600;color:#000">Can I book a round trip or full-day tour?</span>
                                    </button>
                                </h2>
                                <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="heading8" data-bs-parent="#faqAccordion2">
                                    <div class="accordion-body" style="text-align:justify">
                                        Definitely. We offer round-trip transfers, hourly hire, and custom day tours in Paris and beyond. Just let us know your needs when booking.
                                    </div>
                                </div>
                            </div>

                          

                            <!-- Question 10 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading10">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                                        <i class="fa fa-square me-2" style="color:#000"></i>
                                        <span style="font-size:18px;font-weight:600;color:#000">What payment methods do you accept?</span>
                                    </button>
                                </h2>
                                <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="heading10" data-bs-parent="#faqAccordion2">
                                    <div class="accordion-body" style="text-align:justify">
                                        We accept credit cards, PayPal, and cash payments. Online payments can be made securely at the time of booking.
                                    </div>
                                </div>
                            </div>
                              <!-- Question 9 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading9">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                        <i class="fa fa-square me-2" style="color:#000"></i>
                                        <span style="font-size:18px;font-weight:600;color:#000">Do you offer transfers outside Paris?</span>
                                    </button>
                                </h2>
                                <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="heading9" data-bs-parent="#faqAccordion2">
                                    <div class="accordion-body" style="text-align:justify">
                                        Yes! We provide transfers to popular destinations such as Versailles, Giverny, Champagne, Loire Valley, and more. Contact us for a personalized itinerary.
                                    </div>
                                </div>
                            </div>
                              <!-- Question 7 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading7">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                                        <i class="fa fa-square me-2" style="color:#000"></i>
                                        <span style="font-size:18px;font-weight:600;color:#000">Do you provide group transfers or have larger vehicles?</span>
                                    </button>
                                </h2>
                                <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#faqAccordion2">
                                    <div class="accordion-body" style="text-align:justify">
                                        Yes, we offer minivans and minibuses for families and groups. If you're traveling with more than 7 passengers, please contact us directly for a custom quote.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section> 
    <!-- /Why -->
</main>
<!-- /Main -->
@endsection

