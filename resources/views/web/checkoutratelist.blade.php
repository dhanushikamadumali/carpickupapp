    @extends('layouts.web.master')
    @section('content')      <!-- Main -->
    <main>
           <div class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
            <section class="container" id="step2"  >
                <div class="row g-0">
                      <div class="col-12 col-xl-8">
                         <form class="search-tour-form" action="{{route('submitbooking')}}"  method="post">
                        @csrf
                        <div class="pe-xl-4 me-xl-2">
                             <!-- Booking & Payment -->
                            <div class="card border-0 shadow-sm z-0" data-aos="fade">
                                <div class="card-body">
                                    <div class="border-bottom pb-4 mb-4">
                                        <h2 class="h3 ff-primary mb-0 text-body-emphasis" style="font-size:1rem;font-weight:600">Transfer Details</h2>
                                    </div>
                                        <div class=" pb-4 mb-4">
                                            <div class="row g-3">                                           
                                            <input type="hidden" class="form-control shadow-sm"   value={{$parkingFrom}}>                                           
                                            <input type="hidden" class="form-control shadow-sm" value={{$destination}}>
                                          
                                           
                                            <input type="hidden" class="form-control shadow-sm"  value={{$adultCount}}>
                                                

                                            <input type="hidden" id="customer_id" name="customer_id" value="{{$cusid ?? ''}}">
                                            <div class="row" id="oneway_roundway_location">
                                                <div class="col-12 col-md-6">
                                                    <div class="mb-2">
                                                        <label class="form-label" for="pick_up_hour"  style="font-size:1rem">Pickup Location</label>                                                        
                                                        <div class="input-icon-group">
                                                            <label for="txtKeyword" class="input-icon hicon hicon-flights-pin"></label>
                                                         
                                                          <select class="form-select dropdown-select shadow-sm" id="pickup_from" name="pickup_location"  autofocus onchange="getRate()">
                                                              <option value="">Pickup Location</option>

                                                               <!-- Paris Airports -->
                                                            <optgroup label="Paris Airports">
                                                                <option value="CDG" {{ $parkingFrom == 'CDG' ? 'selected' : '' }}>CDG</option>
                                                                <option value="ORLY" {{ $parkingFrom == 'ORLY' ? 'selected' : '' }}>ORLY</option>
                                                                <option value="Beauvais" {{ $parkingFrom == 'Beauvais' ? 'selected' : '' }}>Beauvais</option>
                                                                <option value="Bourget Airport" {{ $parkingFrom == 'Bourget Airport' ? 'selected' : '' }}>Bourget Airport</option>
                                                            </optgroup>

                                                            <!-- Paris -->
                                                            <optgroup label="Paris">
                                                                <option value="Paris City" {{ $parkingFrom == 'Paris City' ? 'selected' : '' }}>Paris City</option>
                                                                <option value="Paris Railway Station" {{ $parkingFrom == 'Paris Railway Station' ? 'selected' : '' }}>Paris Railway Station</option>
                                                                <option value="Paris Hotels/Apartments" {{ $parkingFrom == 'Paris Hotels/Apartments' ? 'selected' : '' }}>Paris Hotels/Apartments</option>
                                                            </optgroup>

                                                          

                                                            <!-- Euro Disney Paris -->
                                                              <optgroup label="Euro Disney Paris">
                                                                <option value="Disneyland" {{ $parkingFrom == 'Disneyland' ? 'selected' : '' }}>Disneyland</option>
                                                                <option value="Hotel near Disneyland" {{ $parkingFrom == 'Hotel near Disneyland' ? 'selected' : '' }}>Hotel near Disneyland</option>
                                                                  <option value="Disneyland Apartment"{{ $parkingFrom == 'Disneyland Apartment' ? 'selected' : '' }}>Disneyland Apartment</option>
                                                                  <option value="Disneyland Airbnb"{{ $parkingFrom == 'Disneyland Airbnb' ? 'selected' : '' }}>Disneyland Airbnb</option>
                                           
                                                            </optgroup>

                                                            <!-- Other -->
                                                            <optgroup label="Other">
                                                                <option value="La Defense" {{ $parkingFrom == 'La Defense' ? 'selected' : '' }}>La Defense</option>
                                                                <option value="Versailles" {{ $parkingFrom == 'Versailles' ? 'selected' : '' }}>Versailles</option>
                                                            </optgroup> 
                                                             {{-- Tour  --}}
                                                            <optgroup label="Tour">
                                                                <option value="Mont Saint-Michel" {{ $parkingFrom == 'Mont Saint-Michel' ? 'selected' : '' }}> Mont Saint-Michel</option>
                                                                <option value="Giverny" {{ $parkingFrom == 'Giverny' ? 'selected' : '' }}>Giverny</option>
                                                                <option value="Fontainebleau" {{ $parkingFrom == 'Fontainebleau' ? 'selected' : '' }}> Fontainebleau</option>
                                                                <option value="Loire Valley" {{ $parkingFrom == 'Loire Valley' ? 'selected' : '' }}> Loire Valley</option>
                                                                <option value="D-Day Normandy" {{ $parkingFrom == 'D-Day Normandy' ? 'selected' : '' }}>  D-Day Normandy </option>
                                                                <option value="Juno Beach" {{ $parkingFrom == 'Juno Beach' ? 'selected' : '' }}>  Juno Beach </option>
                                                                       
                                                            </optgroup>
                                                          </select>
                                                        </div>                                                       
                                                      
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <div class="mb-2">
                                                         <label class="form-label" for="drop_location"  style="font-size:1rem">Destination</label>  
                                                          <div class="input-icon-group">                                                            
                                                            <label for="txtKeyword" class="input-icon hicon hicon-flights-pin"></label>
                                                          <select class="form-select dropdown-select shadow-sm" id="drop_location" name="drop_location"  autofocus onchange="getRate()">
                                                              <option value="">Pickup Location</option>
                                                             <!-- Paris Airports -->
                                                            <optgroup label="Paris Airports">
                                                                <option value="CDG" {{ $destination == 'CDG' ? 'selected' : '' }}>CDG</option>
                                                                <option value="ORLY" {{ $destination == 'ORLY' ? 'selected' : '' }}>ORLY</option>
                                                                <option value="Beauvais" {{ $destination == 'Beauvais' ? 'selected' : '' }}>Beauvais</option>
                                                                <option value="Bourget Airport" {{ $destination == 'Bourget Airport' ? 'selected' : '' }}>Bourget Airport</option>
                                                            </optgroup>

                                                            <!-- Paris -->
                                                            <optgroup label="Paris">
                                                                <option value="Paris City" {{ $destination == 'Paris City' ? 'selected' : '' }}>Paris City</option>
                                                                <option value="Paris Railway Station" {{ $destination == 'Paris Railway Station' ? 'selected' : '' }}>Paris Railway Station</option>
                                                                <option value="Paris Hotels/Apartments" {{ $destination == 'Paris Hotels/Apartments' ? 'selected' : '' }}>Paris Hotels/Apartments</option>
                                                            </optgroup>


                                                            <!-- Euro Disney Paris -->
                                                              <optgroup label="Euro Disney Paris">
                                                                <option value="Disneyland" {{ $destination == 'Disneyland' ? 'selected' : '' }}>Disneyland</option>
                                                                <option value="Hotel near Disneyland" {{ $destination == 'Hotel near Disneyland' ? 'selected' : '' }}>Hotel near Disneyland</option>
                                                                  <option value="Disneyland Apartment"{{ $destination == 'Disneyland Apartment' ? 'selected' : '' }}>Disneyland Apartment</option>
                                                                  <option value="Disneyland Airbnb"{{ $destination == 'Disneyland Airbnb' ? 'selected' : '' }}>Disneyland Airbnb</option>
                                           
                                                            </optgroup>

                                                            <!-- Other -->
                                                            <optgroup label="Other">
                                                                <option value="La Defense" {{ $destination == 'La Defense' ? 'selected' : '' }}>La Defense</option>
                                                                <option value="Versailles" {{ $destination == 'Versailles' ? 'selected' : '' }}>Versailles</option>
                                                            </optgroup>
                                                             
                                                              {{-- Tour  --}}
                                                            <optgroup label="Tour">
                                                                <option value="Mont Saint-Michel" {{ $destination == 'Mont Saint-Michel' ? 'selected' : '' }}> Mont Saint-Michel</option>
                                                                <option value="Giverny" {{ $destination == 'Giverny' ? 'selected' : '' }}>Giverny</option>
                                                                <option value="Fontainebleau" {{ $destination == 'Fontainebleau' ? 'selected' : '' }}> Fontainebleau</option>
                                                                <option value="Loire Valley" {{ $destination == 'Loire Valley' ? 'selected' : '' }}> Loire Valley</option>
                                                                <option value="D-Day Normandy" {{ $destination == 'D-Day Normandy' ? 'selected' : '' }}>  D-Day Normandy </option>
                                                                <option value="Juno Beach" {{ $destination == 'Juno Beach' ? 'selected' : '' }}>  Juno Beach </option>
                                                                       
                                                            </optgroup>

                                                          </select>
                                                        </div>                                                       
                                                    </div>
                                                </div>

                                                 <!-- Round Trip Checkbox -->
                                                <div class="col-12">
                                                    <div class="mb-2">
                                                        <div class="form-check">
                                                           
                                                            <input class="form-check-input" type="checkbox" id="round_trip_checkbox" name="round_trip" value="0" onchange="toggleRoundTrip()">
                                                            <label class="form-check-label" for="round_trip_checkbox" style="font-size:1rem;font-weight:600">
                                                                Round Trip
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="return_trip_section" class="row" style="display:none"></div>
                                        </div>

                                                {{--Tour  --}}
                                                <div class="row" id="tourpage_loadsection" >

                                                </div>
                                              

                                                

                                        
                                                <!-- Adults Input -->
                                                    <div class="row" id="onewaycount">
                                                     <div class="col-6 col-sm-6 col-md-3" >
                                                         <label>Adults</label>
                                                          <input id="adult_count" name="audult_count" type="text" class="form-control shadow-sm" value={{$adultCount ?? '0'}}>
                                                    </div>
                                               
                                                     <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end" >
                                                        <button type="button" class="plusiconcheckout_page" onclick="changeCount('adult_count',1)">
                                                            <i class="fa fa-plus"></i>
                                                          </button>
                                                          <button type="button" class="plusiconcheckout_page" onclick="changeCount('adult_count', -1)">
                                                            <i class="fa fa-minus"></i>
                                                          </button>
                                                    </div>

                                                          <div class="col-6 col-sm-6 col-md-3" id="onewaycount">
                                                              <label>Kids</label>
                                                              <input id="child_count" name="child_count" type="text" class="form-control shadow-sm" value={{$childCount ?? '0'}}>
                                                          </div>
                                                         <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                                            <button type="button" class="plusiconcheckout_page" onclick="changeCount('child_count',1)">
                                                                <i class="fa fa-plus"></i>
                                                              </button>
                                                              <button type="button" class="plusiconcheckout_page" onclick="changeCount('child_count',-1)">
                                                                <i class="fa fa-minus"></i>
                                                              </button>
                                                         </div>
                                                     </div>
                                                    
                                                    <!-- Kids -->
                                                     <div class="row" id="child_booster_sec" style="display: none;" >
                                                         <div class="col-6 col-sm-6 col-md-3">
                                                             <label>Child Seats</label>
                                                            <input id="child_seats" name="childseats" type="text" class="form-control shadow-sm" value="0">
                                                         </div>
                                                         <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end" id="onewaycount">
                                                            <button type="button" class="plusiconcheckout_page" onclick="increase('child_seats')">
                                                              <i class="fa fa-plus"></i>
                                                            </button>
                                                            <button type="button" class="plusiconcheckout_page" onclick="decrease('child_seats')">
                                                              <i class="fa fa-minus"></i>
                                                            </button>
                                                         </div>
                                                        <div class="col-6 col-sm-6 col-md-3" >
                                                             <label>Booster Seats</label>
                                                            <input id="booster_seats" name="boosterseats" type="text" class="form-control shadow-sm" value="0">
                                                        </div>
                                                         <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end" id="onewaycount">
                                                            <button type="button" class="plusiconcheckout_page" onclick="increase('booster_seats')">
                                                              <i class="fa fa-plus"></i>
                                                            </button>
                                                            <button type="button" class="plusiconcheckout_page" onclick="decrease('booster_seats')">
                                                              <i class="fa fa-minus"></i>
                                                            </button>
                                                         </div>
                                                     </div>
                                                     <div class="row" id="checkedhandcount" >
                                                        <div class="col-6 col-sm-6 col-md-3" >
                                                            <label>Checked Luggage</label>
                                                            <input type="text" class="form-control shadow-sm" id="lauggage_count" name="lauggage_count" value="0" >                                                     
                                                        </div>
                                                         <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end" id="onewaycount">
                                                            <button type="button" class="plusiconcheckout_page mt-4" onclick="changeCountlugagge('lauggage_count',1)">
                                                                <i class="fa-solid fa-plus"></i>
                                                            </button>                                         
                                                            <button type="button" class="plusiconcheckout_page" onclick="changeCountlugagge('lauggage_count',-1)">
                                                                <i class="fa-solid fa-minus"></i>
                                                            </button> 
                                                         </div>
                                                         <div class="col-6 col-sm-6 col-md-3" id="onewaycount">
                                                             <label>Hand Luggage</label>
                                                            <input type="text" class="form-control shadow-sm" id="hand_luggage_count" name="hand_luggage_count" value="0" >                                                    
                                                         </div>
                                                          <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end" id="onewaycount">
                                                            <button type="button" class="plusiconcheckout_page mt-4" onclick="changeCountlugagge('hand_luggage_count',1)">
                                                                <i class="fa-solid fa-plus"></i>
                                                            </button>                                         
                                                            <button type="button" class="plusiconcheckout_page" onclick="changeCountlugagge('hand_luggage_count',-1)">
                                                                <i class="fa-solid fa-minus"></i>
                                                            </button> 
                                                          </div>
                                                     </div> 
                                                
                                               
                                                       
                                                <div class="col-12 col-md-12">
                                                    <div class="mb-2">
                                                        <label>Vehicle Type</label>
                                                        <div class="row">
                                                            <input type="hidden" class="form-control shadow-sm" id="vehicle_type" name="vehicle_type" value="">

                                                            <!-- Car Card -->
                                                            <div class="col-md-6">
                                                                <div id="car_card" class="card vehicle-card p-3 selectable-card" style="cursor:pointer;" onclick="selectVehicle('Car')">
                                                                    <div class="d-flex align-items-center">
                                                                        <img src="{{ asset('assets/img/car.jpg') }}" alt="Car Icon" width="60" class="me-3">
                                                                        <div>
                                                                            <h6 class="mb-0 fw-bold">
                                                                                Car <span id="car_rate" class="text-danger">€{{ $rate }}</span>
                                                                            </h6>
                                                                            <small class="text-muted">1 - 3 Passengers</small><br>
                                                                            <small class="text-muted">2 Checked Luggage</small><br>
                                                                            <small class="text-muted">2 Hand Luggage</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Van Card -->
                                                            <div class="col-md-6">
                                                                <div id="van_card" class="card vehicle-card p-3 selectable-card" onclick="selectVehicle('Van')">
                                                                    <div class="d-flex align-items-center">
                                                                        <img src="{{ asset('assets/img/van.png') }}" alt="Van Icon" width="60" class="me-3">
                                                                        <div>
                                                                            <h6 class="mb-0 fw-bold">
                                                                                Minivan <span id="van_rate" class="text-danger"></span>
                                                                            </h6>
                                                                            <small class="text-muted">1 - 8 Passengers</small><br>
                                                                            <small class="text-muted">8 Checked Luggage</small><br>
                                                                            <small class="text-muted">8 Hand Luggage</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                {{-- -----------one way details--------- --}}
                <div id="oneway">
                                                 <div class="border-bottom pb-4 mb-4"></div>

                                                {{-- arrival detail --}}
                                                <div class="row">
                                                     <div class="col-12 col-md-6">
                                                        <div class="mb-2">
                                                             <label class="form-label" for="pick_up_hour"  style="font-size:1rem">Pick Up From</label>  
                                                             <div class="input-icon-group tour-date">
                                                                <label class="input-icon hicon hicon-menu-calendar hicon-bold" for="pickup_date"></label>
                                                                <input id="pickup_date" name="pickup_date" type="text" class="form-select shadow-sm" placeholder="Pick up date" data-input="" readonly="" value="{{$pickUpDate ?? ''}}">
                                                            </div>                                                           
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <div class="mb-2">
                                                               <label class="form-label"   style="font-size:1rem">Pick Up Time</label>
                                                             @php
                                                              // Generate times in 15-minute intervals
                                                            $times = [];
                                                            $start = strtotime('00:00');
                                                            $end = strtotime('23:45');
                                                            while ($start <= $end) {
                                                                $times[] = date('H:i', $start);
                                                                $start = strtotime('+15 minutes', $start);
                                                            }

                                                            // Default selected pickup time
                                                            $initialHour = $fHour ?? '00';
                                                            $initialMinute = $fMin ?? '00';
                                                            $pickup_time = $initialHour . ':' . $initialMinute;
                                                            @endphp

                                                            <select id="pickup_time" name="pickup_time" class="form-control"  autofocus="autofocus" onchange="updateRateWithTime()">
                                                                @foreach ($times as $time)
                                                                    <option value="{{ $time }}" >{{ $time }}</option>
                                                                @endforeach
                                                            </select>
                                                        
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                        {{-- paris pickup --}}
                                        <div class="row" id="paris_airport_pickup" style="display:none">
                                             <div class="col-12 col-md-6" >
                                                <div class="mb-2">
                                                    <label>Arrival Flight No</label>
                                                    <input type="text" class="form-control shadow-sm" id="arrival_flight_no" name="arrival_flight_no" value="" >                                                    
                                                </div>
                                            </div> 
                                            <div class="col-12 col-md-6"  >
                                                <div class="mb-2">
                                                    <label>Arrival Flight From</label>
                                                    <input type="text" class="form-control shadow-sm" id="arrival_flight_from" name="arrival_flight_from" value=""  >                                                    
                                                </div>
                                            </div>
                                        </div>
                                            
                                            {{-- paris drop  --}}
                                            <div class="row" id="paris_airport_destination" style="display:none">
                                                <div class="col-12 col-md-6"  >
                                                    <div class="mb-2">
                                                        <label>Departure Flight No</label>
                                                        <input type="text" class="form-control shadow-sm" id="departure_flight_no" name="departure_flight_no" value=""  >                                                    
                                                    </div>
                                                </div> 
                                                <div class="col-12 col-md-6"  >
                                                    <div class="mb-2">
                                                        <label>Departure Flight To</label>
                                                        <input type="text" class="form-control shadow-sm" id="departure_flight_to" name="departure_flight_to" value=""  >                                                    
                                                    </div>
                                                </div> 
                                            </div>
                                            {{-- paris pickuplocation to other location --}}
                                              <div class="col-12 col-md-12" id="pickp_paris_airport_to_otherlocaion" style="display:none">
                                                <div class="mb-2">
                                                    <label>Arrival Destination Address</label>
                                                    <textarea type="text" class="form-control shadow-sm" id="arrival_destination_address" name="arrival_destination_address" value=""  > </textarea>                                                   
                                                </div>
                                            </div> 
                                            {{-- disney paris pickup from --}}
                                             <div class="col-12 col-md-6" id="disney_paris_pickuplocation" style="display:none" >
                                                <div class="mb-2">
                                                    <label>Pickup Address</label>
                                                    <input type="text" class="form-control shadow-sm" id="pickup_address" name="pickup_address" value=""  >                                                    
                                                </div>
                                            </div> 
                                            {{-- disney paris drop location --}}
                                             <div class="col-12 col-md-6" id="disney_paris_droplocation" style="display:none"  >
                                                <div class="mb-2">
                                                    <label>Destination Address</label>
                                                    <input type="text" class="form-control shadow-sm" id="destination_address" name="destination_address" value=""  >                                                    
                                                </div>
                                            </div> 

                                             {{-- paris city pickup location --}}
                                              <div class="col-12 col-md-12" id="paris_city_pickup_locaion" style="display:none">
                                                <div class="mb-2">
                                                    <label>Pickup Address</label>
                                                    <textarea type="text" class="form-control shadow-sm" id="paris_city_pickup_locaion_address" name="paris_city_pickup_locaion_address" value=""  > </textarea>                                                   
                                                </div>
                                            </div> 
                                            {{-- paris city drop location --}}
                                            <div class="row" id="paris_city_drop_locaion" style="display:none">
                                                 <div class="col-12 col-md-6"  >
                                                    <div class="mb-2">
                                                        <label>Departure Train Station</label>
                                                        <input type="text" class="form-control shadow-sm" id="departure_train_station" name="departure_train_station" value=""  >                                                    
                                                    </div>
                                                </div> 
                                                
                                                 <div class="col-12 col-md-6"   >
                                                    <div class="mb-2">
                                                        <label>
                                                        Departure Train Going To</label>
                                                        <input type="text" class="form-control shadow-sm" id="departure_train_going_to" name="departure_train_going_to" value=""  >                                                    
                                                    </div>
                                                </div> 
                                            
                                                 <div class="col-12 col-md-6"   >
                                                    <div class="mb-2">
                                                        <label>Departure Train Number</label>
                                                        <input type="text" class="form-control shadow-sm" id="departure_train_no" name="departure_train_no" value=""  >                                                    
                                                    </div>
                                                </div> 
                                            </div>
                                            
                                            
                                            <div class="col-12 col-md-12" id="oneway_special_notes_to_the_driver">
                                                <div class="mb-2">
                                                    <label>Special Notes to the Driver</label>
                                                    <textarea type="text" class="form-control shadow-sm" id="description" name="description" value=""  > </textarea>                                                   
                                                </div>
                                            </div> 
                                        
                                               
                                            </div>
                                        </div>       
                    </div>                            
                    {{-- one way details --}}

                    {{-- round way trip --}}
                    <div id="round_way_trip" style="display:none">
                       
                         <div class="border-bottom pb-4 mb-4">
                            <h2 class="h3 ff-primary mb-0 text-body-emphasis" style="font-size:1rem;font-weight:600">Return Details</h2>
                        </div>


                        {{-- arrival detail --}}
                                <div class="row">
                                     <div class="col-12 col-md-6">
                                        <div class="mb-2">
                                             <label class="form-label" for="pick_up_hour"  style="font-size:1rem">Arrival Pickup Date</label>  
                                             <div class="input-icon-group tour-date">
                                                <label class="input-icon hicon hicon-menu-calendar hicon-bold" for="pickup_date"></label>
                                                <input id="return_pickup_date" name="return_pickup_date" type="text" class="form-select shadow-sm" placeholder="Pick up date" data-input="" readonly="" value="">
                                            </div>                                                           
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="mb-2">
                                               <label class="form-label"   style="font-size:1rem">Arrival Time</label>
                                             @php
                                              // Generate times in 15-minute intervals
                                            $times = [];
                                            $start = strtotime('00:00');
                                            $end = strtotime('23:45');
                                            while ($start <= $end) {
                                                $times[] = date('H:i', $start);
                                                $start = strtotime('+15 minutes', $start);
                                            }

                                            // Default selected pickup time
                                            $initialHour = $fHour ?? '00';
                                            $initialMinute = $fMin ?? '00';
                                            $pickup_time = $initialHour . ':' . $initialMinute;
                                            @endphp

                                            <select id="roundtrippickup_time" name="roundtrippickup_time" class="form-control" autofocus="autofocus" onchange="updatereturntripRateWithTime()">
                                                @foreach ($times as $time)
                                                    <option value="{{ $time }}" {{ $time }}>{{ $time }}</option>
                                                @endforeach
                                            </select>
                                                        
                                        </div>
                                    </div>
                                </div>
                                                
                        {{-- paris pickup --}}
                        <div class="row" id="return_paris_airport_pickup" style="display:none">
                             <div class="col-12 col-md-6" >
                                <div class="mb-2">
                                    <label>Arrival Flight No</label>
                                    <input type="text" class="form-control shadow-sm" id="return_arrival_flight_no" name="return_arrival_flight_no" value="" >                                                    
                                </div>
                            </div> 
                            <div class="col-12 col-md-6"  >
                                <div class="mb-2">
                                    <label>Arrival Flight From</label>
                                    <input type="text" class="form-control shadow-sm" id="return_arrival_flight_from" name="return_arrival_flight_from" value=""  >                                                    
                                </div>
                            </div>
                        </div>
                                            
                            {{-- paris drop  --}}
                            <div class="row" id="return_paris_airport_destination" style="display:none">
                                <div class="col-12 col-md-6"  >
                                    <div class="mb-2">
                                        <label>Departure Flight No</label>
                                        <input type="text" class="form-control shadow-sm" id="retrun_departure_flight_no" name="return_departure_flight_no" value=""  >                                                    
                                    </div>
                                </div> 
                                <div class="col-12 col-md-6"  >
                                    <div class="mb-2">
                                        <label>Departure Flight To</label>
                                        <input type="text" class="form-control shadow-sm" id="return_departure_flight_to" name="return_departure_flight_to" value=""  >                                                    
                                    </div>
                                </div> 
                            </div>
                             {{-- return disney pickup location --}}
                             <div class="col-12 col-md-12" id="return_disney_paris_pickuplocation" style="display:none" >
                                <div class="mb-2">
                                    <label>Pickup Address</label>
                                    <input type="text" class="form-control shadow-sm" id="return_disney_paris_pickupaddress" name="return_disney_paris_pickupaddress" value=""  >                                                    
                                </div>
                            </div> 
                            {{-- paris to other all location --}}

                        <div class="col-12 col-md-12" id="return_other_all_location_destination_address" style="display:none"  >
                            <div class="mb-2">
                                <label>Destination Address</label>
                                <input type="text" class="form-control shadow-sm" id="return_destination_address" name="return_destination_address" value=""  >                                                    
                            </div>
                        </div> 
                           

                         <div class="col-12 col-md-12" id="return_special_notes_to_the_driver">
                            <div class="mb-2">
                                <label>Special Notes to the Driver</label>
                                <textarea type="text" class="form-control shadow-sm" id="return_special_notes_to_the_driver" name="return_special_notes_to_the_driver" value=""  > </textarea>                                                   
                            </div>
                        </div> 
                    </div>
                    {{-- round way trip  --}}

                    {{-- tour --}}
                    <div id="tours_section" style="display:none">                       
                            <div class="border-bottom pb-4 mb-4">
                                <h2 class="h3 ff-primary mb-0 text-body-emphasis" style="font-size:1rem;font-weight:600">Tour Details</h2>
                            </div>
                                            
                                                    <div class="row">
                                                         <div class="col-12 col-md-6">
                                                            <div class="mb-2">
                                                                 <label class="form-label" for="pick_up_hour"  style="font-size:1rem">Pickup Date</label>  
                                                                 <div class="input-icon-group tour-date">
                                                                    <label class="input-icon hicon hicon-menu-calendar hicon-bold" for="tour_pickup_date"></label>
                                                                    <input id="tour_pickup_date" name="tour_pickup_date" type="text" class="form-select shadow-sm" placeholder="Pick up date" data-input="" readonly="" value="">
                                                                </div>                                                           
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <div class="mb-2">
                                                                   <label class="form-label"   style="font-size:1rem">Pick Up Time</label>
                                                                 @php
                                                                  // Generate times in 15-minute intervals
                                                                $times = [];
                                                                $start = strtotime('00:00');
                                                                $end = strtotime('23:45');
                                                                while ($start <= $end) {
                                                                    $times[] = date('H:i', $start);
                                                                    $start = strtotime('+15 minutes', $start);
                                                                }

                                                                // Default selected pickup time
                                                                $initialHour = $fHour ?? '00';
                                                                $initialMinute = $fMin ?? '00';
                                                                $pickup_time = $initialHour . ':' . $initialMinute;
                                                                @endphp

                                                                <select id="tourpickup_time" name="tourpickup_time" class="form-control" autofocus="autofocus" >
                                                                    @foreach ($times as $time)
                                                                        <option value="{{ $time }}" {{ $time }}>{{ $time }}</option>
                                                                    @endforeach
                                                                </select>
                                                        
                                                            </div>
                                                        </div>
                                                    </div>                                
                                                 <div class="col-12 col-md-12" >
                                                    <div class="mb-2">
                                                        <label>Pickup Address</label>
                                                        <input type="text" class="form-control shadow-sm" id="tour_pickupaddress" name="tour_pickupaddress" value=""  >                                                    
                                                    </div>
                                                </div> 
                                                 <div class="col-12 col-md-12" id="return_special_notes_to_the_driver">
                                                <div class="mb-2">
                                                    <label>Special Notes to the Driver</label>
                                                    <textarea type="text" class="form-control shadow-sm" id="tour_special_notes_to_the_driver" name="tour_special_notes_to_the_driver" value=""  > </textarea>                                                   
                                                </div>
                                            </div> 
                                        </div>
                                        {{-- tour  --}}

                                         <div class="border-bottom pb-4 mb-4">
                                            <h2 class="h3 ff-primary mb-0 text-body-emphasis" style="font-size:1rem;font-weight:600">Customer Details</h2>
                                        </div>
                                        <div class="row g-3">

                                            <div class="col-12 col-md-6">
                                                <div class="mb-2">
                                                    <label class="form-label" for="first_name" style="font-size:1rem">First Name<span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-sm" id="first_name" name="first_name"  value="{{$cusfname ?? ''}}" >
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="mb-2">
                                                    <label class="form-label" for="last_name"  style="font-size:1rem">Last Name<span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-sm" id="last_name" name="last_name"  value="{{$cuslname ?? ''}}"  >
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="mb-2">
                                                    <label class="form-label" for="email"  style="font-size:1rem">Email<span class="text-danger">*</span></label>
                                                    <input type="email" class="form-control shadow-sm" id="email" name="email" value="{{$cusemail ?? ''}}" >
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="mb-2">
                                                    <label class="form-label" for="phone_no"  style="font-size:1rem">Phone<span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control shadow-sm" id="phone_no" name="phone_no"  value="{{$cusphoneno ?? ''}}"  >
                                                </div>
                                            </div>
                                       
                                    </div>
                                </div>
                            </div>
                          
                        </div>
                    </div>
                     <div class="col-12 col-xl-4">
                        <!-- Selected tours -->
                        <div class="pe-xl-4 me-xl-2">
                            <div class="card border-0 shadow-sm mb-4" data-aos="fade">
                                    <div class="card-body">
                                        <div class="border-bottom pb-4 mb-4">
                                            <h2 class="h3 ff-primary mb-0 text-body-emphasis" style="font-size:1rem;font-weight:600">Booking Summary</h2>
                                        </div> 
                                            {{-- tour summary --}}
                                            <div class="border-bottom pb-4 mb-4" id="summarytour_location" style="display:none">
                                            <span style="font-weight:bold">Pickup Location</span><br/>                                      
                                            <span id="pickuptour_location"></span><br/>
                                            <span style="font-weight:bold">Tour</span><br/>                                       
                                            <span id="tour_drop"></span><br/>                                  
                                            <span style="font-weight:bold">Passengers</span><br/>                                      
                                            <span id="passengers"></span>
                                    </div>


                                    <div class="border-bottom pb-4 mb-4" id="summary_location">
                                        <span style="font-weight:bold">Pickup Location</span><br/>
                                        <input type="hidden" id="pickup_from_hidden" name="pickup_from" value="{{ $parkingFrom }}">
                                        <span id="pickup_from_display">{{ $parkingFrom }}</span><br/>

                                        <span style="font-weight:bold">Destination</span><br/>
                                        <input type="hidden" id="drop_location_hidden" name="drop_location" value="{{ $destination }}">
                                        <span id="drop_location_display">{{ $destination }}</span>
                                    </div> 
                                    <div class="info-bar" id="summary_details">
                                      <div class="info-item">
                                        <i class="fa-solid fa-users"></i> <span id="info-passengers">0</span>
                                      </div>
                                      <div class="info-divider"></div>
                                      <div class="info-item">
                                        <input type="hidden" id="input-car" name="car_count" value="0">
                                        <i class="fa-solid fa-car-side"></i> <span id="info-car">0</span>
                                      </div>
                                      <div class="info-divider"></div>
                                      <div class="info-item">
                                         <input type="hidden" id="input-van" name="van_count" value="0">
                                        <i class="fa-solid fa-van-shuttle"></i> <span id="info-van">0</span>
                                      </div>
                                      <div class="info-divider"></div>
                                      <div class="info-item">
                                        <i class="fa-solid fa-suitcase-rolling"></i> <span id="info-luggage">0</span>
                                      </div>
                                    </div>

                                    <div class="border-bottom pb-4 mb-4">    
                                        <div id="errorview" style="color: red; font-weight: bold;"></div>         
                                        <div class="mt-1">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="h3 ff-primary mb-0 text-body-emphasis" style="font-weight:600">Total</h2>
                                                  <input type="hidden" class="form-control shadow-sm" id="total_rate" name="total_rate" value="{{ preg_replace('/[^\d.]/', '', $rate ?? '') }}"   >                                                    
                                                <h2 class="fw-semibold text-body-emphasis"  ><span id="price"  >€ {{$rate ?? ''}}</span></h2>
                                            </div>

                                             
                                        </div> 
                                             <h2 class="h3 ff-primary mb-0 text-body-emphasis" style="font-size:1rem;font-weight:600">Payment method</h2>
                                            <div class="border-bottom pb-4 mb-4"> </div>
                                           
                                      
                                        <div class="form-check fw-medium pb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="pay_cash_to_driver" value="pay_cash_to_driver" Checked>
                                            <label class="form-check-label d-inline-flex align-items-center" for="pay_cash_to_driver">
                                                <span class="me-2">Pay Cash to the Driver</span>                                                   
                                            </label>                                 
                                        </div>
                                          <div class="form-check fw-medium pb-3">
                                             <input class="form-check-input" type="radio" name="payment_method" id="pay_card_to_driver" value="pay_card_to_driver" >
                                            <label class="form-check-label d-inline-flex align-items-center" for="pay_card_to_driver">
                                                <span class="me-2">Pay Card to the Driver</span>                                                   
                                            </label>
                                        </div>
                                    </div>                                    
                                      
                                        <button type="submit"  class="btn btn-primary btn-uppercase w-100" id="loginsignupbtn">
                                        <i class="hicon hicon-mmb-my-booking hicon-md mr-1"></i>
                                        <span style="font-size:0.8rem">BOOK NOW</span>
                                    </button>
                                     </form>
                                </div>
                            </div>
                        </div>
                        <!-- /Selected tours -->
                    </div>
                </div>
               </section>
        </div>

    </main>
    <!-- /Main -->
    @endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>   

     const baseRate = {{$rate}};
            const maxAdults = 8;
            const maxKids = 8;
            const maxChecked = 8;
            const maxHand = 8;
            const maxTourAdults = 8;
            const maxTourChild = 8;
            // tour checked box
            let previousTourData = {};

           

            // tour pickup location

             function getTourRate() {
                const pickup = $('#tour_pickup').val();
                const tour = $('#tourdrop_location').val();

                const total_passenger = parseInt($('#touradult_count').val()) || 0;
                const child_count = parseInt($('#tourchild_count').val()) || 0;

           
                if (tour) {
                    updateTourHours(tour);
                }
           
                const hour = $('.tour-hour:visible').val();

                if (pickup && tour && hour && total_passenger) {
                    $.ajax({
                        url: '/get-tour-rate',
                        method: 'GET',
                        data: {
                            pickup_location: pickup,
                            tourdrop_location: tour,
                            hour: hour,
                            total_passenger: total_passenger
                        },
                        success: function(response) {
                            if (response.success) {
                                const pickupRate = response.pickup_rate;
                                const tourRate = response.tour_rate;
                                const pickup = response.pickup;
                                const destination = response.destination;

                                const totalRate = pickupRate + tourRate;

                                $('#pickuptour_location').text(pickup);
                                $('#tour_drop').text(destination);
                                $('#passengers').text(total_passenger + child_count);

                                $('#pickup_rate_display').text(pickupRate);
                                $('#tour_rate_display').text(tourRate);
                                $('#total_rate').val(totalRate);
                                $('#price').text(`€${totalRate}`);
                                $('#errorview').text('');

                                if (child_count >= 1) {
                                    $('#tour_child_booster_section').show();
                                }

                                $('#car_rate').text('0');
                                $('#van_rate').text('0');
                            } else {
                                $('#errorview').text(response.message || 'Tour rate not found');
                            }
                        },
                        error: function(xhr) {
                            $('#errorview').text(`Error: ${xhr.status} - ${xhr.statusText}`);
                        }
                    });
                }
            }
        
            function updateTourHours(destination) {
                  const dayHourOnlyDestinations = [
                    "Mont Saint-Michel", 
                    "D-Day Normandy", 
                    "Juno Beach", 
                    "Loire Valley",
                    "Reims Champagne", 
                    "Burgundy Wine Tasting Tour"
                ];
                const only3Hour = [
                    "Chartres",
                    "Giverny",
                     "Thoiry Zoo",
                    "Vaux Le Vicomte"
                ];
                const oneWayAndRoundWay = [
                    "Chantilly",
                    "Fontainebleau",
                    "Valle Village Shopping",
                    "Parc Asterix"
                ];
                const lowerDestination = destination.trim().toLowerCase();

                 if (dayHourOnlyDestinations.map(d => d.toLowerCase()).includes(lowerDestination)) {
                    $('#day_hour').show();
                     $('#hourslist').hide(); 
                     $('#hour_3h').hide();
                    $('#oneround').hide();
                } else if (only3Hour.map(d => d.toLowerCase()).includes(lowerDestination)) {
                    $('#hour_3h').show();
                     $('#day_hour').hide();
                     $('#hourslist').hide(); 
                     $('#oneround').hide();
                } else if (oneWayAndRoundWay.map(d => d.toLowerCase()).includes(lowerDestination)) {
                    $('#oneround').show();
                      $('#day_hour').hide();
                     $('#hourslist').hide(); 
                     $('#hour_3h').hide();
                } else {
                      $('#day_hour').hide();
                    $('#hourslist').show(); // Default full hour list
                     $('#hour_3h').hide();
                    $('#oneround').hide();
                }
            }

            // tour pickup hour change
            function changeTourTime(){
          
                getTourRate()
            }

            function changePassengerCount(fieldId, change) {
                const $input = $('#' + fieldId);
                let currentVal = parseInt($input.val()) || 0;

                // Current counts
                let adultCount = parseInt($('#touradult_count').val()) || 0;
                let childCount = parseInt($('#tourchild_count').val()) || 0;

                // Calculate new value for target field
                let newVal = currentVal + change;
                if (newVal < 0) newVal = 0;

                // Check if total exceeds 8
                let newTotal = 0;
                if (fieldId === 'touradult_count') {
                    newTotal = newVal + childCount;
                } else if (fieldId === 'tourchild_count') {
                    newTotal = adultCount + newVal;
                }

                if (newTotal > 8) {
                    return; // Block changes over 8
                }

                // Apply updated value
                $input.val(newVal);

                // Re-check totals and control buttons
                adultCount = parseInt($('#touradult_count').val()) || 0;
                childCount = parseInt($('#tourchild_count').val()) || 0;
                const total = adultCount + childCount;

                // Disable + buttons if total = 8
                if (total >= 8) {
                    $('button[data-target="touradult_count"][data-change="1"]').prop('disabled', true);
                    $('button[data-target="tourchild_count"][data-change="1"]').prop('disabled', true);
                } else {
                    $('button[data-target="touradult_count"][data-change="1"]').prop('disabled', false);
                    $('button[data-target="tourchild_count"][data-change="1"]').prop('disabled', false);
                }

                // Always enable - buttons
                $('button[data-change="-1"]').prop('disabled', false);

                // Show booster section if needed
                if (childCount > 0) {
                    $('#tour_child_booster_section').slideDown();
                } else {
                    $('#tour_child_booster_section').slideUp();
                    $('#tourchild_seats').val(0);
                    $('#tourbooster_seats').val(0);
                }

                // Update vehicle type selection logic
                handleVehicleTypeSelection(total);

                // Update rates
                getTourRate();
            }

            function handleVehicleTypeSelection(total_count) {
                 const $carCard = $('#car_card');
                const $vanCard = $('#van_card');
                const $carRate = $('#car_rate');
                const $vanRate = $('#van_rate');
                const $vehicleTypeInput = $('#vehicle_type');
           

                // Get extra data (e.g., luggage)
                const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;

                // Replace these with actual values if available
                const carRate = parseFloat($('#car_rate').text()) || 0;
                const vanRate = parseFloat($('#van_rate').text()) || 0;

                const needsVan = total_count > 3|| checked > 2 || hand > 2;

                if (total_count < 3 && !needsVan) {
                    // Car is default & selectable
                    $carCard.removeClass('disabled').addClass('selected');
                    $vanCard.removeClass('selected').addClass('disabled');
                    $vehicleTypeInput.val('Car');
              
                } else {
                    // Van is default and car disabled
                    $vanCard.removeClass('disabled').addClass('selected');
                    $carCard.removeClass('selected').addClass('disabled');
                    $vehicleTypeInput.val('Van');
              
                }
            }

            // tour child
            function increasetourchild(fieldId, change = 1) {
                const $input = $('#' + fieldId);
                let currentVal = parseInt($input.val()) || 0;

                currentVal += change;
                $input.val(currentVal);

                // Check if this is the child count field
                if (fieldId === 'tourchild_count') {
                    toggleChildBoosterSection(currentVal);
                }

                getTourRate(); // Optional: if you're recalculating rate
            }

            function decreasetourchild(fieldId, change = -1) {
                const $input = $('#' + fieldId);
                let currentVal = parseInt($input.val()) || 0;

                currentVal += change;
                if (currentVal < 0) currentVal = 0;

                $input.val(currentVal);

                // Check if this is the child count field
                if (fieldId === 'tourchild_count') {
                    toggleChildBoosterSection(currentVal);
                }

                getTourRate(); // Optional: if you're recalculating rate
            }

            // Show/hide booster section
            function toggleChildBoosterSection(childCount) {
                if (childCount > 0) {
                    $('#tour_child_booster_section').slideDown();
                } else {
                    $('#tour_child_booster_section').slideUp();
                    // Optional: Reset child booster/seat values
                    $('#tourchild_seats').val(0);
                    $('#tourbooster_seats').val(0);
                }
            }

            // toggleround trip      
            function toggleRoundTrip() {
                const $roundTripSection = $('#return_trip_section');
                const $pickup = $('#pickup_from');
                const $destination = $('#drop_location');
            
                const $returnPickup = $('#return_pickup_location');
                const $returnDestination = $('#return_destination');
                const $returnCarRate = $('#return_car_rate');
                const $returnVanRate = $('#return_van_rate');
                const $returnVehicleType = $('#return_vehicle_type');

                const $carCard = $('#car_card');
                const $vanCard = $('#van_card');
                const $carRate = $('#car_rate');
                const $vanRate = $('#van_rate');
                const $vehicleTypeInput = $('#vehicle_type');
                const $priceSpan = $('#price');
                const $totalRateInput = $('#total_rate');

                const adults = parseInt($('#adult_count').val()) || 0;
                const kids = parseInt($('#child_count').val()) || 0;
                const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;
                const total_count = adults + kids;

                const oneWayCarRate = parseFloat($carRate.text().replace('€', '')) || 0;
                const oneWayVanRate = parseFloat($vanRate.text().replace('€', '')) || 0;
                const oneWayTotal = parseFloat($totalRateInput.val()) || 0;

                if ($('#round_trip_checkbox').is(':checked')) {
                    $('#round_trip_checkbox').val(1);
                    $roundTripSection.show();
                     const pickupVal = $pickup.val();
                    const destinationVal = $destination.val();             
               
                     if ($('#return_pickup_location').length === 0 && $('#return_destination').length === 0) {
                        let returnHTML = `
                            <div class="col-12 col-md-6">
                                <div class="mb-2">
                                    <label class="form-label" style="font-size:1rem">Return Pickup Location</label>
                                    <div class="input-icon-group">
                                        <label class="input-icon hicon hicon-flights-pin"></label>
                                        <select class="form-select dropdown-select shadow-sm" id="return_pickup_location" name="return_pickup_location" onchange="getRate1()">
                                            <option value="">Return Pickup Location</option>
                                            ${generateOptions(destinationVal)} <!-- Set destination as return pickup -->
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="mb-2">
                                    <label class="form-label" style="font-size:1rem">Return Destination</label>
                                    <div class="input-icon-group">
                                        <label class="input-icon hicon hicon-flights-pin"></label>
                                        <select class="form-select dropdown-select shadow-sm" id="return_destination" name="return_destination" onchange="getRate1()">
                                            <option value="">Return Destination</option>
                                            ${generateOptions(pickupVal)} <!-- Set pickup as return destination -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                        `;

                        $('#return_trip_section').append(returnHTML);
                    }

                    // Optional: update value if already appended
                    $('#return_pickup_location').val(destinationVal);
                    $('#return_destination').val(pickupVal);
                    // round trip address row show
                    $('#round_way_trip').show();
                    const pickup = $('#return_pickup_location').val();
                    const destination = $('#return_destination').val();
                //   when loction chnage html input change 
                    const parisAirports = ['CDG', 'ORLY', 'Beauvais', 'Bourget Airport'];
                    const paris = ['Paris City', 'Paris Railway Station', 'Paris Hotels/Apartments'];
                    const euro_disney_paris = ['Disneyland', 'Hotel near Disneyland', 'Disneyland Apartment','Disneyland Airbnb'];
                    const other = ['La Defense', 'Versailles'];
                    const allDestinations = [...paris, ...euro_disney_paris, ...other];                        

                    // Hide all sections first
                    // $('#return_paris_airport_pickup, #return_paris_airport_destination, #return_other_all_location_destination_address, #return_disney_paris_pickuplocation, #disney_paris_droplocation','#paris_city_pickup_locaion','#paris_city_drop_locaion').hide();

                    // === Begin Logical Matching ===
                    if (parisAirports.includes(pickup) && parisAirports.includes(destination)) {
                        // Paris Airport → Paris Airport
                        $('#return_paris_airport_pickup').show();
                        $('#return_paris_airport_destination').show();
                        $('#return_special_notes_to_the_driver').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                    } 
                    else if (parisAirports.includes(pickup) && allDestinations.includes(destination)) {
                        // Paris Airport → Other
                        $('#return_paris_airport_pickup').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                        
                    } 
                    else if (euro_disney_paris.includes(pickup) && parisAirports.includes(destination)) {
                        // Disney → Paris Airport
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_paris_airport_destination').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (paris.includes(pickup) && paris.includes(destination)) {
                        // paris → paris
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (paris.includes(pickup) && parisAirports.includes(destination)) {
                        // paris → paris
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_paris_airport_destination').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                            
                    } 
                    else if (paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                        // paris → disney
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                        
                    else if (euro_disney_paris.includes(pickup) && paris.includes(destination)) {
                        //   disney->paris
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (euro_disney_paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                        // Disney → Disney
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (euro_disney_paris.includes(pickup) && other.includes(destination)) {
                        // Disney → other
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (other.includes(pickup) && euro_disney_paris.includes(destination)) {
                        // Disney → other
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (other.includes(pickup) && other.includes(destination)) {
                        // other → other
                        $('#return_disney_paris_pickuplocation').show();
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (euro_disney_paris.includes(pickup)) {
                        // Disney → anywhere
                        $('#return_disney_paris_pickuplocation').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (euro_disney_paris.includes(destination)) {
                        // anywhere → Disney
                        $('#return_other_all_location_destination_address').show();
                        $('#oneway_special_notes_to_the_driver').hide();
                        $('#return_special_notes_to_the_driver').show();
                    } 
                    else if (parisAirports.includes(destination)) {
                        // Anywhere → Paris Airport
                        $('#return_paris_airport_destination').show();
                    } 
                    else if (parisAirports.includes(pickup)) {
                        // Paris Airport → anywhere
                        $('#return_paris_airport_pickup').show();
                    }
         
                    $.ajax({
                        url: '/get-roundtrip-rate',
                        method: 'GET',
                        data: {
                            pickup: destinationVal,
                            destination: pickupVal,
                            total_count: total_count
                        },
                        success: function (response) {
                            if (response.success) {
                                let carRate = (response.ratecar === 'Not available' || response.ratecar == null) ? 0 : parseFloat(response.ratecar);
                                let vanRate = (response.ratevan === 'Not available' || response.ratevan == null) ? 0 : parseFloat(response.ratevan);

                                $returnCarRate.text(`€${carRate}`);
                                $returnVanRate.text(`€${vanRate}`);
                                $carRate.text(`€${carRate}`);
                                $vanRate.text(`€${vanRate}`);

                                const roundTripCarTotal = oneWayCarRate + carRate;
                                const roundTripVanTotal = oneWayVanRate + vanRate;

                                // Selection logic
                                if (total_count < 3 && checked <= 2 && hand <= 2) {
                                    $carCard.removeClass('disabled').addClass('selected');
                                    $vanCard.removeClass('selected').removeClass('disabled');
                                    $vehicleTypeInput.val('Car');
                                    $returnVehicleType.val('Car');
                                    $priceSpan.text(`€${roundTripCarTotal}`);
                                    $totalRateInput.val(roundTripCarTotal);
                                     $carRate.text(`€${roundTripCarTotal}`);
                                    $vanRate.text(`€${roundTripVanTotal}`);
                                } else if (total_count <= 3 && (checked > 2 || hand > 2)) {
                                    $carCard.addClass('disabled').removeClass('selected');
                                    $vanCard.removeClass('disabled').addClass('selected');
                                    $vehicleTypeInput.val('Van');
                                    $returnVehicleType.val('Van');
                                    $priceSpan.text(`€${roundTripVanTotal}`);
                                    $totalRateInput.val(roundTripVanTotal);
                                     $carRate.text(`€${roundTripCarTotal}`);
                                    $vanRate.text(`€${roundTripVanTotal}`);
                                } else {
                                    $carCard.addClass('disabled').removeClass('selected');
                                    $vanCard.removeClass('disabled').addClass('selected');
                                    $vehicleTypeInput.val('Van');
                                    $returnVehicleType.val('Van');
                                    $priceSpan.text(`€${roundTripVanTotal}`);
                                    $totalRateInput.val(roundTripVanTotal);
                                      $carRate.text(`€${roundTripCarTotal}`);
                                    $vanRate.text(`€${roundTripVanTotal}`);
                                }

                                // Info display
                                $('#info-passengers').text(total_count);
                                $('#info-luggage').text(checked + hand);

                                  // Car/Van count display
                                  if (total_count <= 3 ) {
                                    console.log(checked);
                                    if (checked > 2 || hand > 2) {
                                        // Use 1 van due to luggage overflow
                                        $('#info-car').text(0); $('#input-car').val(0);
                                        $('#info-van').text(1); $('#input-van').val(1);
                                    } else {
                                        // Normal case for car
                                        $('#info-car').text(1); $('#input-car').val(1);
                                        $('#info-van').text(0); $('#input-van').val(0);
                                    }
                                } else if (total_count <= 8) {
                                    $('#info-car').text(0); $('#input-car').val(0);
                                    $('#info-van').text(1); $('#input-van').val(1);
                                } else if (total_count <= 10) {
                                    $('#info-car').text(1); $('#input-car').val(1);
                                    $('#info-van').text(1); $('#input-van').val(1);
                                } else if (total_count <= 32) {
                                    $('#info-car').text(0); $('#input-car').val(0);
                                    $('#info-van').text(2); $('#input-van').val(2);
                                } else {
                                    $('#info-car').text(0); $('#input-car').val(0);
                                    $('#info-van').text(0); $('#input-van').val(0);
                                }


                            } else {
                                $returnCarRate.text('€0');
                                $returnVanRate.text('€0');
                                $totalRateInput.val(oneWayTotal);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching return trip rate:', error);
                            $returnCarRate.text('€0');
                            $returnVanRate.text('€0');
                            $totalRateInput.val(oneWayTotal);
                        }
                    });
                } else {
                    // Unchecked → Reset
                    $roundTripSection.hide();
                    $returnPickup.val('');
                    $returnDestination.val('');
                    $returnCarRate.text('');
                    $returnVanRate.text('');
                    $('#return_total_rate').val('');
                    $returnVehicleType.val('');

                    if (total_count <= 3 && checked <= 2 && hand <= 2) {
                        $vehicleTypeInput.val('Car');
                        $carCard.removeClass('disabled').addClass('selected');
                        $vanCard.addClass('disabled').removeClass('selected');
                        $priceSpan.text(`€${oneWayCarRate}`);
                        $totalRateInput.val(oneWayCarRate);
                     
                    } else {
                        $vehicleTypeInput.val('Van');
                        $carCard.addClass('disabled').removeClass('selected');
                        $vanCard.removeClass('disabled').addClass('selected');
                        $priceSpan.text(`€${oneWayVanRate}`);
                        $totalRateInput.val(oneWayVanRate);
                    
                    }
                }
            }

            function generateOptions(selectedValue) {
                const locations = {
                    "Paris Airports": ["CDG", "ORLY", "Beauvais", "Bourget Airport"],
                    "Paris": ["Paris City", "Paris Railway Station", "Paris Hotels/Apartments"],
                    "Euro Disney Paris": ["Disneyland","Hotel near Disneyland","Disneyland Apartment","Disneyland Airbnb"],
                    "Other": ["La Defense", "Versailles"],
                    "Tour":["Mont Saint-Michel","Giverny","Fontainebleau","Loire Valley","D-Day Normandy","Juno Beach"]
               
                

                };

                let html = '';
                for (const group in locations) {
                    html += `<optgroup label="${group}">`;
                    locations[group].forEach(loc => {
                        const selected = loc === selectedValue ? 'selected' : '';
                        html += `<option value="${loc}" ${selected}>${loc}</option>`;
                    });
                    html += `</optgroup>`;
                }
                return html;
            }


            function updateRateAndCardPageload() {
                const adults = parseInt($('#adult_count').val()) || 0;           
                const kids = parseInt($('#child_count').val()) || 0;            
                const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;
                const total_count = adults + kids;

                const $carCard = $('#car_card');
                const $vanCard = $('#van_card');
                const $carRate = $('#car_rate');
                const $vanRate = $('#van_rate');
                const $priceSpan = $('#price');
                const $totalRateInput = $('#total_rate');
                const $vehicleTypeInput = $('#vehicle_type');
                const $boosterSection = $('#child_booster_sec');

                $boosterSection.css('display', kids > 0 ? 'flex' : 'none');
                $carCard.removeClass('selected disabled');
                $vanCard.removeClass('selected disabled');

                const $pickup = $('#pickup_from');
                const $destination = $('#drop_location');
                const pickup = $pickup.val();
                const destination = $destination.val();

                const parisAirports = ['CDG', 'ORLY', 'Beauvais', 'Bourget Airport'];
                const paris = ['Paris City', 'Paris Railway Station', 'RParis Hotels/Apartments'];
                const euro_disney_paris = ['Disneyland', 'Hotel near Disneyland', 'Disneyland Apartment','Disneyland Airbnb'];
                const other = ['La Defense', 'Versailles'];
                const allDestinations = [...paris, ...euro_disney_paris, ...other];

                $('#paris_airport_pickup, #paris_airport_destination, #pickp_paris_airport_to_otherlocaion, #disney_paris_pickuplocation, #disney_paris_droplocation, #paris_city_pickup_locaion, #paris_city_drop_locaion').hide();

                if (parisAirports.includes(pickup) && parisAirports.includes(destination)) {
                    $('#paris_airport_pickup').show();
                    $('#paris_airport_destination').show();
                } else if (parisAirports.includes(pickup) && allDestinations.includes(destination)) {
                    $('#paris_airport_pickup').show();
                    $('#pickp_paris_airport_to_otherlocaion').show();
                } else if (euro_disney_paris.includes(pickup) && parisAirports.includes(destination)) {
                    $('#disney_paris_pickuplocation').show();
                    $('#paris_airport_destination').show();
                } else if (paris.includes(pickup) && paris.includes(destination)) {
                    $('#paris_city_pickup_locaion').show();
                    $('#paris_city_drop_locaion').show();
                } else if (paris.includes(pickup) && parisAirports.includes(destination)) {
                    $('#paris_city_pickup_locaion').show();
                    $('#paris_airport_destination').show();
                } else if (paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                    $('#paris_city_pickup_locaion').show();
                    $('#disney_paris_droplocation').show();
                } else if (euro_disney_paris.includes(pickup) && paris.includes(destination)) {
                    $('#disney_paris_pickuplocation').show();
                    $('#paris_city_drop_locaion').show();
                } else if (euro_disney_paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } else if (euro_disney_paris.includes(pickup) && other.includes(destination)) {
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } else if (other.includes(pickup) && euro_disney_paris.includes(destination)) {
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } else if (other.includes(pickup) && other.includes(destination)) {
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } else if (euro_disney_paris.includes(pickup)) {
                    $('#disney_paris_pickuplocation').show();
                } else if (euro_disney_paris.includes(destination)) {
                    $('#disney_paris_droplocation').show();
                } else if (parisAirports.includes(destination)) {
                    $('#paris_airport_destination').show();
                } else if (parisAirports.includes(pickup)) {
                    $('#paris_airport_pickup').show();
                }

                if (!pickup || !destination) return;

                // Ajax rate calculation
                $.ajax({
                    url: '/get-rate-upload',
                    method: 'GET',
                    data: { pickup, destination, total_count },
                    success: function (response) {
                        if (response.success) {
                            let carRate = response.ratecar;
                            let vanRate = response.ratevan;

                            carRate = (carRate === 'Not available' || carRate == null) ? 0 : parseFloat(carRate);
                            vanRate = (vanRate === 'Not available' || vanRate == null) ? 0 : parseFloat(vanRate);

                            const pickupTime = $('#pickup_time').val();
                            if (pickupTime) {
                                const hour = parseInt(pickupTime.split(':')[0]);
                                if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                                    carRate += 15;
                                    vanRate += 15;
                                }
                            }

                            $carRate.text(`€${carRate}`);
                            $vanRate.text(`€${vanRate}`);

                            const needsVan = total_count > 3 || checked > 2 || hand > 2;

                            if (total_count < 3 ) {
                                $carCard.removeClass('disabled').addClass('selected');
                                $vehicleTypeInput.val('Car');
                                $priceSpan.text(`€${carRate}`);
                                $totalRateInput.val(carRate);
                            } else if (!needsVan) {
                                $carCard.addClass('selected');
                                $vanCard.addClass('disabled');
                                $vehicleTypeInput.val('Car');
                                $priceSpan.text(`€${carRate}`);
                                $totalRateInput.val(carRate);
                            } else {
                                $vanCard.addClass('selected');
                                $carCard.addClass('disabled');
                                $vehicleTypeInput.val('Van');
                                $priceSpan.text(`€${vanRate}`);
                                $totalRateInput.val(vanRate);
                            }

                            if (total_count <= 3 ) {
                                if (checked > 2 || hand > 2) {
                                    $('#info-car').text(0); $('#input-car').val(0);
                                    $('#info-van').text(1); $('#input-van').val(1);
                                } else {
                                    $('#info-car').text(1); $('#input-car').val(1);
                                    $('#info-van').text(0); $('#input-van').val(0);
                                }
                            } else if (total_count <= 8) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 10) {
                                $('#info-car').text(1); $('#input-car').val(1);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 32) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(2); $('#input-van').val(2);
                            } else {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(0); $('#input-van').val(0);
                            }

                        } else {
                            $carRate.text('€0');
                            $vanRate.text('€0');
                            $priceSpan.text('€0');
                        }

                        $('#info-passengers').text(total_count);
                        $('#info-luggage').text(checked + hand);
                    }
                });
                const paris_paris_air_port =[
                'CDG', 'ORLY', 'Beauvais', 'Bourget Airport',
                    'Paris City', 'Paris Railway Station', 'Paris Hotels/Apartments'
                ];
                 const disney_other =[
                    'Disneyland', 'Hotel near Disneyland', 'Disneyland Apartment','Disneyland Airbnb',
                    'La Defense', 'Versailles'
                ];
                const tourDestinations = [
                    "Paris City Tour", "Mont Saint-Michel", "D-Day Normandy", "Juno Beach", "Loire Valley",
                    "Reims Champagne", "Burgundy Wine Tasting Tour", "Chantilly", "Chartres", "Fontainebleau",
                    "Giverny", "Parc Asterix", "Thoiry Zoo", "Vaux Le Vicomte", "Valle Village Shopping",
                     "Loire Valley"
                ];
                const dayHourOnlyDestinations = [
                    "Mont Saint-Michel", 
                    "D-Day Normandy", 
                    "Juno Beach", 
                    "Loire Valley",
                    "Reims Champagne", 
                    "Burgundy Wine Tasting Tour"
                ];
                const only3Hour = [
                    "Chartres",
                    "Giverny",
                     "Thoiry Zoo",
                    "Vaux Le Vicomte"
                ];
                const oneWayAndRoundWay = [
                    "Chantilly",
                    "Fontainebleau",
                    "Valle Village Shopping",
                    "Parc Asterix"
                ];


                if (paris_paris_air_port.includes(pickup) && tourDestinations.includes(destination) || disney_other.includes(pickup) && tourDestinations.includes(destination) || tourDestinations.includes(pickup) && tourDestinations.includes(destination) ) {
                    $('#summarytour_location').show();
                    $('#summary_location').hide();
                    $('#summary_details').hide();
                    $('#oneway_roundway_location').hide();
                    $('#tour_section').show();
                    $('#tours_section').show();
                    $('#onewaycount').hide();
                    $('#checkedhandcount').hide();
                    $('#child_booster_sec').hide();
                    $('#round_trip_checkbox').closest('.form-check').hide();
                    $('#oneway').hide();
                    $('#round_way_trip').hide();
                    $('#return_trip_section').hide();

                    $('#total_rate').val('0');
                    $('#price').text('0');
                    $('#car_rate').text('0');
                    $('#van_rate').text('0');
               
                    $('#touradult_count').val(adults);
                    $('#tourchild_count').val(kids);
              
                    $('#lauggage_count').val('0');
                    $('#hand_luggage_count').val('0');

                    if ($('#tour_pickup').length === 0 && $('#tourdrop_location').length === 0) {
                        let tourHTML = `
                            <div class="col-12 col-md-6">
                                <div class="mb-2">
                                    <label class="form-label" style="font-size:1rem">Pickup Location</label>
                                    <div class="input-icon-group">
                                        <label class="input-icon hicon hicon-flights-pin"></label>
                                        <select class="form-select dropdown-select shadow-sm" id="tour_pickup" name="tour_pickup" onchange="getTourRate()">
                                            <option value="">Pickup Location</option>
                                            ${generatetourpickuplocation(pickup)}
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="mb-2">
                                    <label class="form-label" style="font-size:1rem">Tour</label>
                                    <div class="input-icon-group">
                                        <label class="input-icon hicon hicon-flights-pin"></label>
                                        <select class="form-select dropdown-select shadow-sm" id="tourdrop_location" name="tourdrop_location" onchange="getTourRate()">
                                            <option value="">Tour</option>
                                            ${generatetourlocation(destination)}
                                        </select>
                                    </div>
                                </div>
                            </div>

                         {{-- hour --}}
                            <div class="row">
                                <div class="col-6 col-md-6">
                                        <div class="mb-2">
                                            <label class="form-label" for="drop_hour"  style="font-size:1rem">Hour</label>  
                                                <div class="input-icon-group">                                                            
                                                     <!-- Day hour -->
                                                    <select class="form-select dropdown-select shadow-sm tour-hour" id="day_hour" name="hours" onchange="changeTourTime()" style="display:none">
                                                      <option value="day_hour">Day hour</option>
                                                    </select>

                                                    <!-- 3 hour -->
                                                    <select class="form-select dropdown-select shadow-sm tour-hour" id="hour_3h" name="hours" onchange="changeTourTime()" style="display:none">
                                                      <option value="3h">3 hour</option>
                                                    </select>

                                                    <!-- One way / Round trip -->
                                                    <select class="form-select dropdown-select shadow-sm tour-hour" id="oneround" name="hours" onchange="changeTourTime()" style="display:none">
                                                      <option value="one_way">One Way</option>
                                                      <option value="round_trip">Round Trip</option>
                                                    </select>

                                                    <!-- General hours -->
                                                    <select class="form-select dropdown-select shadow-sm tour-hour" id="hourslist" name="hours" onchange="changeTourTime()" style="display:none">
                                                      <option value="">Select hour</option>
                                                      <option value="3h">3 hour</option>
                                                      <option value="4h">4 hour</option>
                                                      <option value="5h">5 hour</option>
                                                      <option value="6h">6 hour</option>
                                                      <option value="7h">7 hour</option>
                                                      <option value="8h">8 hour</option>
                                                      <option value="9h">9 hour</option>
                                                      <option value="10h">10 hour</option>
                                                    </select>

                                                </div>                                                       
                                        </div>
                                    </div>

                            </div>
                                                        

                            <div class="row">
                                                         
                            <!-- Adults Input -->
                            <div class="col-6 col-sm-6 col-md-3">
                                 <label>Adults</label>
                                  <input id="touradult_count" name="touraudult_count" type="text" class="form-control shadow-sm" value="${adults}">
                            </div>
                                               
                             <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                <button type="button" class="plusiconcheckout_page" onclick="changePassengerCount('touradult_count',1)">
                                    <i class="fa fa-plus"></i>
                                  </button>
                                  <button type="button" class="plusiconcheckout_page" onclick="changePassengerCount('touradult_count', -1)">
                                    <i class="fa fa-minus"></i>
                                  </button>
                            </div>
                                  <div class="col-6 col-sm-6 col-md-3">
                                      <label>Kids</label>
                                      <input id="tourchild_count" name="tourchild_count" type="text" class="form-control shadow-sm" value="${kids}">
                                  </div>
                                 <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                    <button type="button" class="plusiconcheckout_page" onclick="increasetourchild('tourchild_count',1)">
                                        <i class="fa fa-plus"></i>
                                      </button>
                                      <button type="button" class="plusiconcheckout_page" onclick="decreasetourchild('tourchild_count',-1)">
                                        <i class="fa fa-minus"></i>
                                      </button>
                                 </div>
                                                        
                            </div>
                            <!-- Kids -->
                             <div class="row" id="tour_child_booster_section" style="display: none;" >
                                 <div class="col-6 col-sm-6 col-md-3">
                                     <label>Child Seats</label>
                                    <input id="tourchild_seats" name="tourchildseats" type="text" class="form-control shadow-sm" value="0">
                                 </div>
                                 <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                    <button type="button" class="plusiconcheckout_page" onclick="increase('tourchild_seats')">
                                      <i class="fa fa-plus"></i>
                                    </button>
                                    <button type="button" class="plusiconcheckout_page" onclick="decrease('tourchild_seats')">
                                      <i class="fa fa-minus"></i>
                                    </button>
                                 </div>
                                <div class="col-6 col-sm-6 col-md-3">
                                     <label>Booster Seats</label>
                                    <input id="tourbooster_seats" name="tourboosterseats" type="text" class="form-control shadow-sm" value="0">
                                </div>
                                 <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                    <button type="button" class="plusiconcheckout_page" onclick="increase('tourbooster_seats')">
                                      <i class="fa fa-plus"></i>
                                    </button>
                                    <button type="button" class="plusiconcheckout_page" onclick="decrease('tourbooster_seats')">
                                      <i class="fa fa-minus"></i>
                                    </button>
                                 </div>
                             </div>
                                  <div class="row">                     
                             <div class="col-6 col-sm-6 col-md-3">
                                 <label>Checked Luggage</label>
                                <input type="text" class="form-control shadow-sm" id="tour_lauggage_count" name="tour_lauggage_count" value="0" >                                                     
                             </div>
                                 <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                    <button type="button" class="plusiconcheckout_page mt-4" onclick="increase('tour_lauggage_count',1)">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>                                         
                                    <button type="button" class="plusiconcheckout_page" onclick="decrease('tour_lauggage_count',-1)">
                                        <i class="fa-solid fa-minus"></i>
                                    </button> 
                                 </div>
                                 <div class="col-6 col-sm-6 col-md-3">
                                     <label>Hand Luggage</label>
                                    <input type="text" class="form-control shadow-sm" id="tour_hand_luggage_count" name="tour_hand_luggage_count" value="0" >                                                    
                                 </div>
                                  <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                    <button type="button" class="plusiconcheckout_page mt-4" onclick="increase('tour_hand_luggage_count',1)">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>                                         
                                    <button type="button" class="plusiconcheckout_page" onclick="decrease('tour_hand_luggage_count',-1)">
                                        <i class="fa-solid fa-minus"></i>
                                    </button> 
                                                              
                             </div>   

                        </div>
                        `;
                        $('#tourpage_loadsection').append(tourHTML);

                          updateTourHours(destination);
                        getTourRate() 
                    }

            
                }else{
                
                    $('#round_trip_checkbox').closest('.form-check').show();
              
                    $('#summary_location').show();
                    $('#summary_details').show();
                    $('#oneway_roundway_location').show();
                    $('#tour_section').hide();
                    $('#tours_section').hide();
                    $('#oneway').show();
                    $('#onewaycount').show();
                    $('#checkedhandcount').show();
                    // $('#child_booster_sec').show();

                    // if (previousTourData.round_trip_checked) {
                    //     $('#round_way_trip').show();
                    //     $('#return_trip_section').show();
                    // } else {
                    //     $('#round_way_trip').show();
                    //     $('#return_trip_section').hide();
                    // }
                }
            }

            // Helper: pickup options
            function generatetourpickuplocation(selectedValue) {
                const locations = {
                    "Paris Airports": ["CDG", "ORLY", "Beauvais", "Bourget Airport"],
                    "Paris": ["Paris City", "Paris Railway Station", "Paris Hotels/Apartments"]
                };
                let html = '';
                for (const group in locations) {
                    html += `<optgroup label="${group}">`;
                    locations[group].forEach(loc => {
                        const selected = loc === selectedValue ? 'selected' : '';
                        html += `<option value="${loc}" ${selected}>${loc}</option>`;
                    });
                    html += `</optgroup>`;
                }
                return html;
            }

            // Helper: tour destination options
            function generatetourlocation(selectedValue) {
                const locations = {
                    "Tour": [
                        "Paris City Tour", "Mont Saint-Michel", "D-Day Normandy", "Juno Beach", "Loire Valley",
                        "Burgundy Wine Tasting Tour", "Chantilly", "Chartres", "Fontainebleau", "Giverny",
                        "Parc Asterix", "Thoiry Zoo", "Vaux Le Vicomte", "Valle Village Shopping"
                    ]
                };
                let html = '';
                for (const group in locations) {
                    html += `<optgroup label="${group}">`;
                    locations[group].forEach(loc => {
                        const selected = loc === selectedValue ? 'selected' : '';
                        html += `<option value="${loc}" ${selected}>${loc}</option>`;
                    });
                    html += `</optgroup>`;
                }
                return html;
            }



         


            function selectVehicle(type) {
                if (type === 'Car') {
                    if ($('#car_card').hasClass('disabled')) return;

                    $('#car_card').addClass('selected');
                    $('#van_card').removeClass('selected');

                    const rate = parseFloat($('#car_rate').text().replace('€', '')) || 0;
                    $('#price').text(`€${rate}`);
                    $('#total_rate').val(rate);
                    $('#vehicle_type').val('Car');

                    $('#info-car').text(1);
                    $('#input-car').val(1);
                    $('#info-van').text(0);
                    $('#input-van').val(0);
                }

                if (type === 'Van') {
                    if ($('#van_card').hasClass('disabled')) return;

                    $('#van_card').addClass('selected');
                    $('#car_card').removeClass('selected');

                    const rate = parseFloat($('#van_rate').text().replace('€', '')) || 0;
                    $('#price').text(`€${rate}`);
                    $('#total_rate').val(rate);
                    $('#vehicle_type').val('Van');

                    $('#info-car').text(0);
                    $('#input-car').val(0);
                    $('#info-van').text(1);
                    $('#input-van').val(1);
                }
            }
       
            // location change

            // Define globally
            let lastCarRate = 0;
            let lastVanRate = 0;

   

            function getRate() {
                const adults = parseInt($('#adult_count').val()) || 0;
                const kids = parseInt($('#child_count').val()) || 0;
                const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;
                const total_count = adults + kids;

                const pickup = $('#pickup_from').val();
                const destination = $('#drop_location').val();
                const pickupTimeone = $('#pickup_time').val();
                const pickupTimeround = $('#roundtrippickup_time').val();

                const $carRate = $('#car_rate');
                const $vanRate = $('#van_rate');
                const $priceSpan = $('#price');
                const $totalRateInput = $('#total_rate');
                const $vehicleTypeInput = $('#vehicle_type');
                const $carCard = $('#car_card');
                const $vanCard = $('#van_card');
                const $boosterSection = $('#child_booster_sec');

                const isRoundTrip = $('#round_trip_checkbox').is(':checked');
                const needsVan = total_count > 3 || checked > 2 || hand > 2;

                $boosterSection.css('display', kids > 0 ? 'flex' : 'none');
                $carCard.removeClass('selected disabled');
                $vanCard.removeClass('selected disabled');

                if (!pickup || !destination) return;

                 let nightChargeone = 0;
                if (pickupTimeone) {
                    const hour = parseInt(pickupTimeone.split(':')[0]);
                    if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                        nightChargeone = 15;
                    }
                }
                let nightChargeround = 0;
                if (pickupTimeround) {
                    const hour = parseInt(pickupTimeone.split(':')[0]);
                    if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                        nightChargeround = 15;
                    }
                }


                 const parisAirports = ['CDG', 'ORLY', 'Beauvais', 'Bourget Airport'];
                const paris = ['Paris City', 'Paris Railway Station', 'Paris Hotels/Apartments'];
                const euro_disney_paris = ['Disneyland', 'Hotel near Disneyland', 'Disneyland Apartment','Disneyland Airbnb'];
                const other = ['La Defense', 'Versailles'];
                const allDestinations = [...paris, ...euro_disney_paris, ...other];               

                // Hide all sections first
                $('#paris_airport_pickup, #paris_airport_destination, #pickp_paris_airport_to_otherlocaion, #disney_paris_pickuplocation, #disney_paris_droplocation','#paris_city_pickup_locaion','#paris_city_drop_locaion').hide();

                // === Begin Logical Matching ===
                if (parisAirports.includes(pickup) && parisAirports.includes(destination)) {
                    // Paris Airport → Paris Airport
                    $('#paris_airport_pickup').show();
                    $('#paris_airport_destination').show();
                } 
                else if (parisAirports.includes(pickup) && allDestinations.includes(destination)) {
                    // Paris Airport → Other
                    $('#paris_airport_pickup').show();
                    $('#pickp_paris_airport_to_otherlocaion').show();
                } 
                else if (euro_disney_paris.includes(pickup) && parisAirports.includes(destination)) {
                    // Disney → Paris Airport
                    $('#disney_paris_pickuplocation').show();
                    $('#paris_airport_destination').show();
                } 
                else if (paris.includes(pickup) && paris.includes(destination)) {
                    // paris → paris
                    $('#paris_city_pickup_locaion').show();
                    $('#paris_city_drop_locaion').show();
                } 
                else if (paris.includes(pickup) && parisAirports.includes(destination)) {
                    // paris → paris
                    $('#paris_city_pickup_locaion').show();
                    $('#paris_airport_destination').show();
                } 
                else if (paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                    // paris → disney
                    $('#paris_city_pickup_locaion').show();
                    $('#disney_paris_droplocation').show();
                } 
                    
                else if (euro_disney_paris.includes(pickup) && paris.includes(destination)) {
                    //   disney->paris
                    $('#disney_paris_pickuplocation').show();
                    $('#paris_city_drop_locaion').show();
                } 
                else if (euro_disney_paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                    // Disney → Disney
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } 
                else if (euro_disney_paris.includes(pickup) && other.includes(destination)) {
                    // Disney → other
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } 
                else if (other.includes(pickup) && euro_disney_paris.includes(destination)) {
                    // Disney → other
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } 
                else if (other.includes(pickup) && other.includes(destination)) {
                    // other → other
                    $('#disney_paris_pickuplocation').show();
                    $('#disney_paris_droplocation').show();
                } 
                else if (euro_disney_paris.includes(pickup)) {
                    // Disney → anywhere
                    $('#disney_paris_pickuplocation').show();
                } 
                else if (euro_disney_paris.includes(destination)) {
                    // anywhere → Disney
                    $('#disney_paris_droplocation').show();
                } 
                else if (parisAirports.includes(destination)) {
                    // Anywhere → Paris Airport
                    $('#paris_airport_destination').show();
                } 
                else if (parisAirports.includes(pickup)) {
                    // Paris Airport → anywhere
                    $('#paris_airport_pickup').show();
                }
                // First AJAX: One-way rate (pickup → drop)
                 if (parisAirports.includes(pickup) && parisAirports.includes(destination) || 
                euro_disney_paris.includes(pickup) && parisAirports.includes(destination)||
                 parisAirports.includes(pickup) && allDestinations.includes(destination)||
                paris.includes(pickup) && paris.includes(destination)||paris.includes(pickup) && parisAirports.includes(destination)
                ||paris.includes(pickup) && euro_disney_paris.includes(destination)||
                euro_disney_paris.includes(pickup) && paris.includes(destination)||
                euro_disney_paris.includes(pickup) && euro_disney_paris.includes(destination)||
                euro_disney_paris.includes(pickup) && other.includes(destination)||
                other.includes(pickup) && euro_disney_paris.includes(destination)||
                other.includes(pickup) && other.includes(destination)

                 ){
                      $.ajax({
                        url: '/get-rate-upload',
                        method: 'GET',
                        data: {
                            pickup: pickup,
                            destination: destination,
                            total_count: total_count
                        },
                        success: function(onewayRes) {
                            let carRate = (onewayRes.ratecar === 'Not available' || onewayRes.ratecar == null) ? lastCarRate : parseFloat(onewayRes.ratecar);
                            let vanRate = (onewayRes.ratevan === 'Not available' || onewayRes.ratevan == null) ? lastVanRate : parseFloat(onewayRes.ratevan);

                            lastCarRate = carRate;
                            lastVanRate = vanRate;

                            carRate += nightChargeone;
                            vanRate += nightChargeone;

                            $carRate.text(`€${carRate}`);
                            $vanRate.text(`€${vanRate}`);

                            // If round trip, fetch return rates too
                                if (isRoundTrip) {
                                    // Read the current return pickup/drop values
                                    const returnPickup = $('#return_pickup_location').val();
                                    const returnDestination = $('#return_destination').val();
                                    console.log(returnPickup);
                                    console.log(returnDestination);

                                    $.ajax({
                                        url: '/get-roundtrip-rate',
                                        method: 'GET',
                                        data: {
                                            pickup: returnPickup,
                                            destination: returnDestination,
                                            total_count: total_count
                                        },
                                        success: function(returnRes) {
                                            let returnCarRate = (returnRes.ratecar === 'Not available' || returnRes.ratecar == null) ? 0 : parseFloat(returnRes.ratecar);
                                            let returnVanRate = (returnRes.ratevan === 'Not available' || returnRes.ratevan == null) ? 0 : parseFloat(returnRes.ratevan);

                                            returnCarRate += nightChargeround;
                                            returnVanRate += nightChargeround;

                                            const roundTripCarTotal = carRate + returnCarRate;
                                            const roundTripVanTotal = vanRate + returnVanRate;

                                             $carRate.text(`€${roundTripCarTotal}`);
                                              $vanRate.text(`€${roundTripVanTotal}`);

                                            $('#return_car_rate').text(`€${returnCarRate}`);
                                            $('#return_van_rate').text(`€${returnVanRate}`);
                                            $('#return_total_rate').val(needsVan ? roundTripVanTotal : roundTripCarTotal);
                                            $('#return_vehicle_type').val(needsVan ? 'Van' : 'Car');

                                            // Select card and update price
                                            if (total_count < 3) {
                                                $carCard.removeClass('disabled');
                                                $vanCard.removeClass('selected');

                                                  $carCard.addClass('selected'); 
                                                $vehicleTypeInput.val('Car');
                                                $priceSpan.text(`€${roundTripCarTotal}`);
                                                $totalRateInput.val(roundTripCarTotal);
                                            } else if (!needsVan) {
                                                $carCard.addClass('selected');
                                                $vanCard.addClass('disabled');
                                                $vehicleTypeInput.val('Car');
                                                $priceSpan.text(`€${roundTripCarTotal}`);
                                                $totalRateInput.val(roundTripCarTotal);
                                            } else {
                                                $vanCard.addClass('selected');
                                                $carCard.addClass('disabled');
                                                $vehicleTypeInput.val('Van');
                                                $priceSpan.text(`€${roundTripVanTotal}`);
                                                $totalRateInput.val(roundTripVanTotal);
                                            }
                                        }
                                    });
                                } else {
                                // One-way only
                                if (total_count < 3 ) {
                                    $carCard.removeClass('disabled').addClass('selected');
                                    $vanCard.removeClass('selected');
                                    $vehicleTypeInput.val('Car');
                                    $priceSpan.text(`€${carRate}`);
                                    $totalRateInput.val(carRate);
                                      $carCard.addClass('selected');
                                } else if (!needsVan) {
                                    $carCard.addClass('selected');
                                    $vanCard.addClass('disabled');
                                    $vehicleTypeInput.val('Car');
                                    $priceSpan.text(`€${carRate}`);
                                    $totalRateInput.val(carRate);
                                } else {
                                    $vanCard.addClass('selected');
                                    $carCard.addClass('disabled');
                                    $vehicleTypeInput.val('Van');
                                    $priceSpan.text(`€${vanRate}`);
                                    $totalRateInput.val(vanRate);
                                }
                         
                            }
                        }
                    });
              
                 }else{
                       // Update info panels
                    $('#pickup_from_hidden').val(pickup);
                    $('#pickup_from_display').text(pickup);
                    $('#drop_location_hidden').val(destination);
                    $('#drop_location_display').text(destination);
                    $('#info-passengers').text(total_count);
                    $('#info-luggage').text(checked + hand);

                      if (total_count <= 3) {
                        console.log(checked);
                        if (checked > 2 || hand > 2) {
                            // Use 1 van due to luggage overflow
                            $('#info-car').text(0); $('#input-car').val(0);
                            $('#info-van').text(1); $('#input-van').val(1);
                        } else {
                            // Normal case for car
                            $('#info-car').text(1); $('#input-car').val(1);
                            $('#info-van').text(0); $('#input-van').val(0);
                        }
                    } else if (total_count <= 8) {
                        $('#info-car').text(0); $('#input-car').val(0);
                        $('#info-van').text(1); $('#input-van').val(1);
                    } else if (total_count <= 10) {
                        $('#info-car').text(1); $('#input-car').val(1);
                        $('#info-van').text(1); $('#input-van').val(1);
                    } else if (total_count <= 32) {
                        $('#info-car').text(0); $('#input-car').val(0);
                        $('#info-van').text(2); $('#input-van').val(2);
                    } else {
                        $('#info-car').text(0); $('#input-car').val(0);
                        $('#info-van').text(0); $('#input-van').val(0);
                    }
                 }
          
                const parisandAirports =['CDG', 'ORLY', 'Beauvais', 'Bourget Airport','Paris City', 'Paris Railway Station', 'Paris Hotels/Apartments'];
                 const disney_other =['Disneyland', 'Hotel near Disneyland', 'Disneyland Apartment','Disneyland Airbnb','La Defense', 'Versailles'];
                 const tourDestinations = [
                    "Paris City Tour", "Mont Saint-Michel", "D-Day Normandy", "Juno Beach", "Loire Valley",
                    "Reims Champagne", "Burgundy Wine Tasting Tour", "Chantilly", "Chartres", "Fontainebleau",
                    "Giverny", "Parc Asterix", "Thoiry Zoo", "Vaux Le Vicomte", "Valle Village Shopping",
                 "Loire Valley"
                ];
             const dayHourOnlyDestinations = [
                "Mont Saint-Michel", 
                "D-Day Normandy", 
                "Juno Beach", 
                "Loire Valley",
                "Reims Champagne", 
                "Burgundy Wine Tasting Tour"
            ];
            const only3Hour = [
                "Chartres",
                "Giverny",
                 "Thoiry Zoo",
                "Vaux Le Vicomte"
            ];
            const oneWayAndRoundWay = [
                "Chantilly",
                "Fontainebleau",
                "Valle Village Shopping",
                "Parc Asterix"
            ];


            if (parisandAirports.includes(pickup) && tourDestinations.includes(destination) || disney_other.includes(pickup) && tourDestinations.includes(destination) || tourDestinations.includes(pickup) && tourDestinations.includes(destination) ) {
                $('#summarytour_location').show();
                $('#summary_location').hide();
                $('#summary_details').hide();
                $('#oneway_roundway_location').hide();
                $('#tour_section').show();
                $('#tours_section').show();
                $('#onewaycount').hide();
                $('#checkedhandcount').hide();
                $('#child_booster_sec').hide();
                $('#round_trip_checkbox').closest('.form-check').hide();
                $('#oneway').hide();
                $('#round_way_trip').hide();
                $('#return_trip_section').hide();

                $('#total_rate').val('0');
                $('#price').text('0');
                $('#car_rate').hide();
                $('#van_rate').hide();
               
                $('#touradult_count').val(adults);
                $('#tourchild_count').val(kids);
              
                $('#lauggage_count').val('0');
                $('#hand_luggage_count').val('0');

                if ($('#tour_pickup').length === 0 && $('#tourdrop_location').length === 0) {
                    let tourHTML = `
                        <div class="col-12 col-md-6">
                            <div class="mb-2">
                                <label class="form-label" style="font-size:1rem">Pickup Location</label>
                                <div class="input-icon-group">
                                    <label class="input-icon hicon hicon-flights-pin"></label>
                                    <select class="form-select dropdown-select shadow-sm" id="tour_pickup" name="tour_pickup" onchange="getTourRate()">
                                        <option value="">Pickup Location</option>
                                        ${generatetourpickuplocation(pickup)}
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="mb-2">
                                <label class="form-label" style="font-size:1rem">Tour</label>
                                <div class="input-icon-group">
                                    <label class="input-icon hicon hicon-flights-pin"></label>
                                    <select class="form-select dropdown-select shadow-sm" id="tourdrop_location" name="tourdrop_location" onchange="getTourRate()">
                                        <option value="">Tour</option>
                                        ${generatetourlocation(destination)}
                                    </select>
                                </div>
                            </div>
                        </div>

                     {{-- hour --}}
                        <div class="row">
                            <div class="col-6 col-md-6">
                                    <div class="mb-2">
                                        <label class="form-label" for="drop_hour"  style="font-size:1rem">Hour</label>  
                                            <div class="input-icon-group">                                                            
                                                 <!-- Day hour -->
                                                <select class="form-select dropdown-select shadow-sm tour-hour" id="day_hour" name="hours" onchange="changeTourTime()" style="display:none">
                                                  <option value="day_hour">Day hour</option>
                                                </select>

                                                <!-- 3 hour -->
                                                <select class="form-select dropdown-select shadow-sm tour-hour" id="hour_3h" name="hours" onchange="changeTourTime()" style="display:none">
                                                  <option value="3h">3 hour</option>
                                                </select>

                                                <!-- One way / Round trip -->
                                                <select class="form-select dropdown-select shadow-sm tour-hour" id="oneround" name="hours" onchange="changeTourTime()" style="display:none">
                                                  <option value="one_way">One Way</option>
                                                  <option value="round_trip">Round Trip</option>
                                                </select>

                                                <!-- General hours -->
                                                <select class="form-select dropdown-select shadow-sm tour-hour" id="hourslist" name="hours" onchange="changeTourTime()" style="display:none">
                                                  <option value="">Select hour</option>
                                                  <option value="3h">3 hour</option>
                                                  <option value="4h">4 hour</option>
                                                  <option value="5h">5 hour</option>
                                                  <option value="6h">6 hour</option>
                                                  <option value="7h">7 hour</option>
                                                  <option value="8h">8 hour</option>
                                                  <option value="9h">9 hour</option>
                                                  <option value="10h">10 hour</option>
                                                </select>

                                            </div>                                                       
                                    </div>
                                </div>

                        </div>
                                                        

                        <div class="row">
                                                         
                        <!-- Adults Input -->
                        <div class="col-6 col-sm-6 col-md-3">
                             <label>Adults</label>
                              <input id="touradult_count" name="touraudult_count" type="text" class="form-control shadow-sm" value="${adults}">
                        </div>
                                               
                         <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                            <button type="button" class="plusiconcheckout_page" onclick="changePassengerCount('touradult_count',1)">
                                <i class="fa fa-plus"></i>
                              </button>
                              <button type="button" class="plusiconcheckout_page" onclick="changePassengerCount('touradult_count', -1)">
                                <i class="fa fa-minus"></i>
                              </button>
                        </div>
                              <div class="col-6 col-sm-6 col-md-3">
                                  <label>Kids</label>
                                  <input id="tourchild_count" name="tourchild_count" type="text" class="form-control shadow-sm" value="${kids}">
                              </div>
                             <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                <button type="button" class="plusiconcheckout_page" onclick="increasetourchild('tourchild_count',1)">
                                    <i class="fa fa-plus"></i>
                                  </button>
                                  <button type="button" class="plusiconcheckout_page" onclick="decreasetourchild('tourchild_count',-1)">
                                    <i class="fa fa-minus"></i>
                                  </button>
                             </div>
                                                        
                        </div>
                        <!-- Kids -->
                         <div class="row" id="tour_child_booster_section" style="display: none;" >
                             <div class="col-6 col-sm-6 col-md-3">
                                 <label>Child Seats</label>
                                <input id="tourchild_seats" name="tourchildseats" type="text" class="form-control shadow-sm" value="0">
                             </div>
                             <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                <button type="button" class="plusiconcheckout_page" onclick="increase('tourchild_seats')">
                                  <i class="fa fa-plus"></i>
                                </button>
                                <button type="button" class="plusiconcheckout_page" onclick="decrease('tourchild_seats')">
                                  <i class="fa fa-minus"></i>
                                </button>
                             </div>
                            <div class="col-6 col-sm-6 col-md-3">
                                 <label>Booster Seats</label>
                                <input id="tourbooster_seats" name="tourboosterseats" type="text" class="form-control shadow-sm" value="0">
                            </div>
                             <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                <button type="button" class="plusiconcheckout_page" onclick="increase('tourbooster_seats')">
                                  <i class="fa fa-plus"></i>
                                </button>
                                <button type="button" class="plusiconcheckout_page" onclick="decrease('tourbooster_seats')">
                                  <i class="fa fa-minus"></i>
                                </button>
                             </div>
                         </div>
                        <div class="row">                     
                         <div class="col-6 col-sm-6 col-md-3">
                             <label>Checked Luggage</label>
                            <input type="text" class="form-control shadow-sm" id="tour_lauggage_count" name="tour_lauggage_count" value="0" >                                                     
                         </div>
                             <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                <button type="button" class="plusiconcheckout_page mt-4" onclick="increase('tour_lauggage_count',1)">
                                    <i class="fa-solid fa-plus"></i>
                                </button>                                         
                                <button type="button" class="plusiconcheckout_page" onclick="decrease('tour_lauggage_count',-1)">
                                    <i class="fa-solid fa-minus"></i>
                                </button> 
                             </div>
                             <div class="col-6 col-sm-6 col-md-3">
                                 <label>Hand Luggage</label>
                                <input type="text" class="form-control shadow-sm" id="tour_hand_luggage_count" name="tour_hand_luggage_count" value="0" >                                                    
                             </div>
                              <div class="col-6 col-sm-6 col-md-3 d-flex align-items-end">
                                <button type="button" class="plusiconcheckout_page mt-4" onclick="increase('tour_hand_luggage_count',1)">
                                    <i class="fa-solid fa-plus"></i>
                                </button>                                         
                                <button type="button" class="plusiconcheckout_page" onclick="decrease('tour_hand_luggage_count',-1)">
                                    <i class="fa-solid fa-minus"></i>
                                </button> 
                                                              
                         </div>   

                    </div>
                    `;
                    $('#tourpage_loadsection').append(tourHTML);
                      updateTourHours(destination);

                    getTourRate() 
                }

                 }else{
                
                    $('#round_trip_checkbox').closest('.form-check').show();
              
                    $('#summary_location').show();
                    $('#summary_details').show();
                    $('#oneway_roundway_location').show();
                    $('#tour_section').hide();
                    $('#tours_section').hide();
                    $('#oneway').show();
                    $('#onewaycount').show();
                    $('#checkedhandcount').show();
                    // $('#child_booster_sec').show();

                
              
                }
           
            }


    // round trip location change


            function getRate1() {
                const adults = parseInt($('#adult_count').val()) || 0;
                const kids = parseInt($('#child_count').val()) || 0;
                const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;
                const total_count = adults + kids;

                const pickup = $('#pickup_from').val();
                const destination = $('#drop_location').val();
                 const pickupTimeone = $('#pickup_time').val();
                const pickupTimeround = $('#roundtrippickup_time').val();

                const $carRate = $('#car_rate');
                const $vanRate = $('#van_rate');
                const $priceSpan = $('#price');
                const $totalRateInput = $('#total_rate');
                const $vehicleTypeInput = $('#vehicle_type');
                const $carCard = $('#car_card');
                const $vanCard = $('#van_card');
                const $boosterSection = $('#child_booster_sec');

                const isRoundTrip = $('#round_trip_checkbox').is(':checked');
                const needsVan = total_count > 3 || checked > 2 || hand > 2;

                $boosterSection.css('display', kids > 0 ? 'flex' : 'none');
                $carCard.removeClass('selected disabled');
                $vanCard.removeClass('selected disabled');

                if (!pickup || !destination) return;

                let nightChargeone = 0;
                if (pickupTimeone) {
                    const hour = parseInt(pickupTimeone.split(':')[0]);
                    if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                        nightChargeone = 15;
                    }
                }
                let nightChargeround = 0;
                if (pickupTimeround) {
                    const hour = parseInt(pickupTimeround.split(':')[0]);
                    if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                        nightChargeround = 15;
                    }
                }
             
                //   when loction chnage html input change 
                const parisAirports = ['CDG', 'ORLY', 'Beauvais', 'Bourget Airport'];
                const paris = ['Paris City', 'Paris Railway Station', 'Paris Hotels/Apartments'];
                const euro_disney_paris = ['Disneyland', 'Hotel near Disneyland', 'Disneyland Apartment','Disneyland Airbnb'];
                const other = ['La Defense', 'Versailles'];
                const allDestinations = [...paris, ...euro_disney_paris, ...other];

                        

                // Hide all sections first
                // $('#return_paris_airport_pickup, #return_paris_airport_destination, #return_other_all_location_destination_address, #return_disney_paris_pickuplocation, #disney_paris_droplocation','#paris_city_pickup_locaion','#paris_city_drop_locaion').hide();

                // === Begin Logical Matching ===
                if (parisAirports.includes(pickup) && parisAirports.includes(destination)) {
                    // Paris Airport → Paris Airport
                    $('#return_paris_airport_pickup').show();
                    $('#return_paris_airport_destination').show();
                    $('#return_special_notes_to_the_driver').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                } 
                else if (parisAirports.includes(pickup) && allDestinations.includes(destination)) {
                    // Paris Airport → Other
                    $('#return_paris_airport_pickup').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                        
                } 
                else if (euro_disney_paris.includes(pickup) && parisAirports.includes(destination)) {
                    // Disney → Paris Airport
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_paris_airport_destination').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (paris.includes(pickup) && paris.includes(destination)) {
                    // paris → paris
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (paris.includes(pickup) && parisAirports.includes(destination)) {
                    // paris → paris
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_paris_airport_destination').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                            
                } 
                else if (paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                    // paris → disney
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                        
                else if (euro_disney_paris.includes(pickup) && paris.includes(destination)) {
                    //   disney->paris
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (euro_disney_paris.includes(pickup) && euro_disney_paris.includes(destination)) {
                    // Disney → Disney
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (euro_disney_paris.includes(pickup) && other.includes(destination)) {
                    // Disney → other
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (other.includes(pickup) && euro_disney_paris.includes(destination)) {
                    // Disney → other
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (other.includes(pickup) && other.includes(destination)) {
                    // other → other
                    $('#return_disney_paris_pickuplocation').show();
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (euro_disney_paris.includes(pickup)) {
                    // Disney → anywhere
                    $('#return_disney_paris_pickuplocation').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (euro_disney_paris.includes(destination)) {
                    // anywhere → Disney
                    $('#return_other_all_location_destination_address').show();
                    $('#oneway_special_notes_to_the_driver').hide();
                    $('#return_special_notes_to_the_driver').show();
                } 
                else if (parisAirports.includes(destination)) {
                    // Anywhere → Paris Airport
                    $('#return_paris_airport_destination').show();
                } 
                else if (parisAirports.includes(pickup)) {
                    // Paris Airport → anywhere
                    $('#return_paris_airport_pickup').show();
                }

                // First AJAX: One-way rate (pickup → drop)
                $.ajax({
                    url: '/get-rate-upload',
                    method: 'GET',
                    data: {
                        pickup: pickup,
                        destination: destination,
                        total_count: total_count
                    },
                    success: function(onewayRes) {
                        let carRate = (onewayRes.ratecar === 'Not available' || onewayRes.ratecar == null) ? lastCarRate : parseFloat(onewayRes.ratecar);
                        let vanRate = (onewayRes.ratevan === 'Not available' || onewayRes.ratevan == null) ? lastVanRate : parseFloat(onewayRes.ratevan);

                        lastCarRate = carRate;
                        lastVanRate = vanRate;

                        carRate += nightChargeone;
                        vanRate += nightChargeone;

                        $carRate.text(`€${carRate}`);
                        $vanRate.text(`€${vanRate}`);

                        // If round trip, fetch return rates too
                            if (isRoundTrip) {
                                // Read the current return pickup/drop values
                                const returnPickup = $('#return_pickup_location').val();
                                const returnDestination = $('#return_destination').val();
                                console.log(returnPickup);
                                console.log(returnDestination);

                                $.ajax({
                                    url: '/get-roundtrip-rate',
                                    method: 'GET',
                                    data: {
                                        pickup: returnPickup,
                                        destination: returnDestination,
                                        total_count: total_count
                                    },
                                    success: function(returnRes) {
                                        let returnCarRate = (returnRes.ratecar === 'Not available' || returnRes.ratecar == null) ? 0 : parseFloat(returnRes.ratecar);
                                        let returnVanRate = (returnRes.ratevan === 'Not available' || returnRes.ratevan == null) ? 0 : parseFloat(returnRes.ratevan);

                                        returnCarRate += nightChargeround;
                                        returnVanRate += nightChargeround;

                                        const roundTripCarTotal = carRate + returnCarRate;
                                        const roundTripVanTotal = vanRate + returnVanRate;

                                         $carRate.text(`€${roundTripCarTotal}`);
                                          $vanRate.text(`€${roundTripVanTotal}`);

                                        $('#return_car_rate').text(`€${returnCarRate}`);
                                        $('#return_van_rate').text(`€${returnVanRate}`);
                                        $('#return_total_rate').val(needsVan ? roundTripVanTotal : roundTripCarTotal);
                                        $('#return_vehicle_type').val(needsVan ? 'Van' : 'Car');

                                        // Select card and update price
                                        if (total_count < 3 ) {
                                            $carCard.removeClass('disabled');
                                            $vanCard.removeClass('selected');
                                              $carCard.addClass('selected');
                                            $vehicleTypeInput.val('Car');
                                            $priceSpan.text(`€${roundTripCarTotal}`);
                                            $totalRateInput.val(roundTripCarTotal);
                                        } else if (!needsVan) {
                                            $carCard.addClass('selected');
                                            $vanCard.addClass('disabled');
                                            $vehicleTypeInput.val('Car');
                                            $priceSpan.text(`€${roundTripCarTotal}`);
                                            $totalRateInput.val(roundTripCarTotal);
                                        } else {
                                            $vanCard.addClass('selected');
                                            $carCard.addClass('disabled');
                                            $vehicleTypeInput.val('Van');
                                            $priceSpan.text(`€${roundTripVanTotal}`);
                                            $totalRateInput.val(roundTripVanTotal);
                                        }
                                    }
                                });
                            } else {
                            // One-way only
                            if (total_count < 3) {
                                $carCard.removeClass('disabled').addClass('selected');
                                $vanCard.removeClass('selected');
                                $vehicleTypeInput.val('Car');
                                $priceSpan.text(`€${carRate}`);
                                $totalRateInput.val(carRate);
                            } else if (!needsVan) {
                                $carCard.addClass('selected');
                                $vanCard.addClass('disabled');
                                $vehicleTypeInput.val('Car');
                                $priceSpan.text(`€${carRate}`);
                                $totalRateInput.val(carRate);
                            } else {
                                $vanCard.addClass('selected');
                                $carCard.addClass('disabled');
                                $vehicleTypeInput.val('Van');
                                $priceSpan.text(`€${vanRate}`);
                                $totalRateInput.val(vanRate);
                            }
                        }
                    }
                });

                // Update info panels
                $('#pickup_from_hidden').val(pickup);
                $('#pickup_from_display').text(pickup);
                $('#drop_location_hidden').val(destination);
                $('#drop_location_display').text(destination);
                $('#info-passengers').text(total_count);
                $('#info-luggage').text(checked + hand);

                  if (total_count <= 3 ) {
                    console.log(checked);
                    if (checked > 2 || hand > 2) {
                        // Use 1 van due to luggage overflow
                        $('#info-car').text(0); $('#input-car').val(0);
                        $('#info-van').text(1); $('#input-van').val(1);
                    } else {
                        // Normal case for car
                        $('#info-car').text(1); $('#input-car').val(1);
                        $('#info-van').text(0); $('#input-van').val(0);
                    }
                } else if (total_count <= 8) {
                    $('#info-car').text(0); $('#input-car').val(0);
                    $('#info-van').text(1); $('#input-van').val(1);
                } else if (total_count <= 10) {
                    $('#info-car').text(1); $('#input-car').val(1);
                    $('#info-van').text(1); $('#input-van').val(1);
                } else if (total_count <= 32) {
                    $('#info-car').text(0); $('#input-car').val(0);
                    $('#info-van').text(2); $('#input-van').val(2);
                } else {
                    $('#info-car').text(0); $('#input-car').val(0);
                    $('#info-van').text(0); $('#input-van').val(0);
                }
            }

             // plus button click
            let forceVan = false; // GLOBAL flag to prevent switching back to Car

            // Update rates and UI
            function updateRateAndCard() {
                const adults = parseInt($('#adult_count').val()) || 0;
                const kids = parseInt($('#child_count').val()) || 0;
                   const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;
                console.log(checked);
                console.log(hand);
                const total_count = adults + kids;

                const pickup = $('#pickup_from').val();
                const destination = $('#drop_location').val();
                const returnPickup = $('#return_pickup_location').val();
                const returnDestination = $('#return_destination').val();
                const pickupTimeone = $('#pickup_time').val();
                const pickupTimeround = $('#roundtrippickup_time').val();

                const $carCard = $('#car_card');
                const $vanCard = $('#van_card');
                const $carRate = $('#car_rate');
                const $vanRate = $('#van_rate');
                const $priceSpan = $('#price');
                const $totalRateInput = $('#total_rate');
                const $vehicleTypeInput = $('#vehicle_type');
                const $boosterSection = $('#child_booster_sec');

                const isRoundTrip = $('#round_trip_checkbox').is(':checked');
                const needsVan = total_count > 3 || checked > 2 || hand > 2;

                $boosterSection.css('display', kids > 0 ? 'flex' : 'none');
                $carCard.removeClass('selected disabled');
                $vanCard.removeClass('selected disabled');

                if (!pickup || !destination) return;

                let nightChargeone = 0;
                if (pickupTimeone) {
                    const hour = parseInt(pickupTimeone.split(':')[0]);
                    if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                        nightChargeone = 15;
                    }
                }
                let nightChargeround = 0;
                if (pickupTimeround) {
                    const hour = parseInt(pickupTimeround.split(':')[0]);
                    if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                        nightChargeround = 15;
                    }
                }

                // If round trip: first get return rate
                if (isRoundTrip && returnPickup && returnDestination) {
                    $.ajax({
                        url: '/get-roundtrip-rate',
                        method: 'GET',
                        data: {
                            pickup: returnPickup,
                            destination: returnDestination,
                            total_count: total_count
                        },
                        success: function(returnRes) {
                            let returnCarRate = (returnRes.ratecar === 'Not available' || returnRes.ratecar == null) ? 0 : parseFloat(returnRes.ratecar);
                            let returnVanRate = (returnRes.ratevan === 'Not available' || returnRes.ratevan == null) ? 0 : parseFloat(returnRes.ratevan);

                            returnCarRate += nightChargeround;
                            returnVanRate += nightChargeround;

                            // Then get one-way rate
                            $.ajax({
                                url: '/get-rate-upload',
                                method: 'GET',
                                data: {
                                    pickup: pickup,
                                    destination: destination,
                                    total_count: total_count
                                },
                                success: function(response) {
                                    let carRate = (response.ratecar === 'Not available' || response.ratecar == null) ? lastCarRate : parseFloat(response.ratecar);
                                    let vanRate = (response.ratevan === 'Not available' || response.ratevan == null) ? lastVanRate : parseFloat(response.ratevan);

                                    lastCarRate = carRate;
                                    lastVanRate = vanRate;

                                    carRate += nightChargeone;
                                    vanRate += nightChargeone;

                                    const totalCar = carRate + returnCarRate;
                                    const totalVan = vanRate + returnVanRate;

                                    $carRate.text(`€${totalCar}`);
                                    $vanRate.text(`€${totalVan}`);
                                    $('#return_car_rate').text(`€${returnCarRate}`);
                                    $('#return_van_rate').text(`€${returnVanRate}`);
                                    $('#return_total_rate').val(needsVan ? totalVan : totalCar);
                                    $('#return_vehicle_type').val(needsVan ? 'Van' : 'Car');

                                    if (needsVan) {
                                        $vanCard.addClass('selected');
                                        $carCard.addClass('disabled');
                                        $vehicleTypeInput.val('Van');
                                        $priceSpan.text(`€${totalVan}`);
                                        $totalRateInput.val(totalVan);
                                    } else {
                                        $carCard.addClass('selected');
                                        $vanCard.removeClass('selected').removeClass('disabled');
                                        $vehicleTypeInput.val('Car');
                                        $priceSpan.text(`€${totalCar}`);
                                        $totalRateInput.val(totalCar);
                                    }

                               
                                }
                            });
                              // Car/Van count display
                              if (total_count <= 3 ) {
                                console.log(checked);
                                if (checked > 2 || hand > 2) {
                                    // Use 1 van due to luggage overflow
                                    $('#info-car').text(0); $('#input-car').val(0);
                                    $('#info-van').text(1); $('#input-van').val(1);
                                } else {
                                    // Normal case for car
                                    $('#info-car').text(1); $('#input-car').val(1);
                                    $('#info-van').text(0); $('#input-van').val(0);
                                }
                            } else if (total_count <= 8) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 10) {
                                $('#info-car').text(1); $('#input-car').val(1);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 32) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(2); $('#input-van').val(2);
                            } else {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(0); $('#input-van').val(0);
                            }

                        }
                    });
                } else {
                    // One-way only
                    $.ajax({
                        url: '/get-rate-upload',
                        method: 'GET',
                        data: {
                            pickup: pickup,
                            destination: destination,
                            total_count: total_count
                        },
                        success: function(response) {
                            let carRate = (response.ratecar === 'Not available' || response.ratecar == null) ? lastCarRate : parseFloat(response.ratecar);
                            let vanRate = (response.ratevan === 'Not available' || response.ratevan == null) ? lastVanRate : parseFloat(response.ratevan);

                            lastCarRate = carRate;
                            lastVanRate = vanRate;

                            carRate += nightChargeone;
                            vanRate += nightChargeone;

                            $carRate.text(`€${carRate}`);
                            $vanRate.text(`€${vanRate}`);

                            if (needsVan) {
                                $vanCard.addClass('selected');
                                $carCard.addClass('disabled');
                                $vehicleTypeInput.val('Van');
                                $priceSpan.text(`€${vanRate}`);
                                $totalRateInput.val(vanRate);
                            } else {
                                $carCard.addClass('selected');
                                $vanCard.removeClass('selected').removeClass('disabled');
                                $vehicleTypeInput.val('Car');
                                $priceSpan.text(`€${carRate}`);
                                $totalRateInput.val(carRate);
                            }

                              // Car/Van count display
                              if (total_count <= 3) {
                                console.log(checked);
                                if (checked > 2 || hand > 2) {
                                    // Use 1 van due to luggage overflow
                                    $('#info-car').text(0); $('#input-car').val(0);
                                    $('#info-van').text(1); $('#input-van').val(1);
                                } else {
                                    // Normal case for car
                                    $('#info-car').text(1); $('#input-car').val(1);
                                    $('#info-van').text(0); $('#input-van').val(0);
                                }
                            } else if (total_count <= 8) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 10) {
                                $('#info-car').text(1); $('#input-car').val(1);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 32) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(2); $('#input-van').val(2);
                            } else {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(0); $('#input-van').val(0);
                            }

                        }
                    });
                }

                // Limit buttons
                $("button[onclick*=\"changeCount('adult_count', 1)\"]").prop('disabled', adults >= maxAdults);
                $("button[onclick*=\"changeCount('child_count', 1)\"]").prop('disabled', kids >= maxKids);

                $('#info-passengers').text(total_count);
                $('#info-luggage').text(checked + hand);
            }

            // // Helper: updates car/van display counts
            // function updateVehicleInfo(total_count) {
            //       if (total_count <= 4) {
            //         console.log(checked);
            //         if (checked > 2 || hand > 2) {
            //             // Use 1 van due to luggage overflow
            //             $('#info-car').text(0); $('#input-car').val(0);
            //             $('#info-van').text(1); $('#input-van').val(1);
            //         } else {
            //             // Normal case for car
            //             $('#info-car').text(1); $('#input-car').val(1);
            //             $('#info-van').text(0); $('#input-van').val(0);
            //         }
            //     } else if (total_count <= 8) {
            //         $('#info-car').text(0); $('#input-car').val(0);
            //         $('#info-van').text(1); $('#input-van').val(1);
            //     } else if (total_count <= 10) {
            //         $('#info-car').text(1); $('#input-car').val(1);
            //         $('#info-van').text(1); $('#input-van').val(1);
            //     } else if (total_count <= 32) {
            //         $('#info-car').text(0); $('#input-car').val(0);
            //         $('#info-van').text(2); $('#input-van').val(2);
            //     } else {
            //         $('#info-car').text(0); $('#input-car').val(0);
            //         $('#info-van').text(0); $('#input-van').val(0);
            //     }
            // }

            // Change adult or child count
            function changeCount(id, delta) {
                const $input = $('#' + id);
                let value = parseInt($input.val()) || 0;

                const max = (id === 'adult_count') ? maxAdults : (id === 'child_count') ? maxKids : 8;

                if ((delta === 1 && value >= max) || (delta === -1 && value <= 0)) return;

                value += delta;
                $input.val(value);
                updateRateAndCard();
            }      

             function increase(id) {
                let input = document.getElementById(id);
                let value = parseInt(input.value) || 0;
                input.value = value + 1;
            }

            function decrease(id) {
                let input = document.getElementById(id);
                let value = parseInt(input.value) || 0;
                if (value > 0) {
                    input.value = value - 1;
                }
            }


            // change time one way

            function updateRateWithTime() {
                getRate();
            }      

            // change time round way

            function updatereturntripRateWithTime(){
                getRate1();
            }


            function updateRateAndCardluggage() {
                const adults = parseInt($('#adult_count').val()) || 0;
                const kids = parseInt($('#child_count').val()) || 0;
                   const checked = parseInt($('#lauggage_count').val()) || 0;
                const hand = parseInt($('#hand_luggage_count').val()) || 0;
                const total_count = adults + kids;

                const pickup = $('#pickup_from').val();
                const destination = $('#drop_location').val();
                const returnPickup = $('#return_pickup_location').val();
                const returnDestination = $('#return_destination').val();
                const pickupTime = $('#pickup_time').val();
                const roundPickupTime = $('#roundtrippickup_time').val();

                const isRoundTrip = $('#round_trip_checkbox').is(':checked');
                const needsVan = total_count > 3|| checked > 2 || hand > 2;

                const $carCard = $('#car_card');
                const $vanCard = $('#van_card');
                const $carRate = $('#car_rate');
                const $vanRate = $('#van_rate');
                const $priceSpan = $('#price');
                const $totalRateInput = $('#total_rate');
                const $vehicleTypeInput = $('#vehicle_type');
                const $boosterSection = $('#child_booster_sec');

                $boosterSection.css('display', kids > 0 ? 'flex' : 'none');
                $carCard.removeClass('selected disabled');
                $vanCard.removeClass('selected disabled');

                if (!pickup || !destination) return;

                // Utility to calculate night charge
                const getNightCharge = (timeStr) => {
                    if (!timeStr) return 0;
                    const hour = parseInt(timeStr.split(':')[0]);
                    return (hour >= 21 || hour < 6) ? 15 : 0;
                };

                const nightChargeOne = getNightCharge(pickupTime);
                const nightChargeRound = getNightCharge(roundPickupTime);

                // AJAX Call
                const fetchRate = (url, pickup, destination, total_count, callback) => {
                    $.ajax({
                        url: url,
                        method: 'GET',
                        data: { pickup, destination, total_count },
                        success: function (res) {
                            const carRate = (res.ratecar === 'Not available' || res.ratecar == null) ? 0 : parseFloat(res.ratecar);
                            const vanRate = (res.ratevan === 'Not available' || res.ratevan == null) ? 0 : parseFloat(res.ratevan);
                            callback(carRate, vanRate);
                        },
                        error: function () {
                            callback(0, 0);
                        }
                    });
                };

                if (isRoundTrip && returnPickup && returnDestination) {
                    // Round trip flow
                    fetchRate('/get-roundtrip-rate', returnPickup, returnDestination, total_count, (returnCar, returnVan) => {
                        returnCar += nightChargeRound;
                        returnVan += nightChargeRound;

                        fetchRate('/get-rate-upload', pickup, destination, total_count, (oneWayCar, oneWayVan) => {
                            oneWayCar += nightChargeOne;
                            oneWayVan += nightChargeOne;

                            const totalCar = oneWayCar + returnCar;
                            const totalVan = oneWayVan + returnVan;

                            $carRate.text(`€${totalCar}`);
                            $vanRate.text(`€${totalVan}`);
                            $('#return_car_rate').text(`€${returnCar}`);
                            $('#return_van_rate').text(`€${returnVan}`);
                            $('#return_total_rate').val(needsVan ? totalVan : totalCar);
                            $('#return_vehicle_type').val(needsVan ? 'Van' : 'Car');

                            if (needsVan) {
                                $vanCard.addClass('selected');
                                $carCard.addClass('disabled');
                                $vehicleTypeInput.val('Van');
                                $priceSpan.text(`€${totalVan}`);
                                $totalRateInput.val(totalVan);
                            } else {
                                $carCard.addClass('selected');
                                $vanCard.removeClass('selected').removeClass('disabled');
                                $vehicleTypeInput.val('Car');
                                $priceSpan.text(`€${totalCar}`);
                                $totalRateInput.val(totalCar);
                            }

                              // Car/Van count display
                              if (total_count <= 3 ) {
                                console.log(checked);
                                if (checked > 2 || hand > 2) {
                                    // Use 1 van due to luggage overflow
                                    $('#info-car').text(0); $('#input-car').val(0);
                                    $('#info-van').text(1); $('#input-van').val(1);
                                } else {
                                    // Normal case for car
                                    $('#info-car').text(1); $('#input-car').val(1);
                                    $('#info-van').text(0); $('#input-van').val(0);
                                }
                            } else if (total_count <= 8) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 10) {
                                $('#info-car').text(1); $('#input-car').val(1);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else if (total_count <= 32) {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(2); $('#input-van').val(2);
                            } else {
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(0); $('#input-van').val(0);
                            }
                        });
                    });
                } else {
                    // One-way flow
                    fetchRate('/get-rate-upload', pickup, destination, total_count, (carRate, vanRate) => {
                        carRate += nightChargeOne;
                        vanRate += nightChargeOne;

                        $carRate.text(`€${carRate}`);
                        $vanRate.text(`€${vanRate}`);

                        if (needsVan) {
                            $vanCard.addClass('selected');
                            $carCard.addClass('disabled');
                            $vehicleTypeInput.val('Van');
                            $priceSpan.text(`€${vanRate}`);
                            $totalRateInput.val(vanRate);
                        } else {
                            $carCard.addClass('selected');
                            $vanCard.removeClass('selected').removeClass('disabled');
                            $vehicleTypeInput.val('Car');
                            $priceSpan.text(`€${carRate}`);
                            $totalRateInput.val(carRate);
                        }

                          // Car/Van count display
                          if (total_count <= 3) {
                            console.log(checked);
                            if (checked > 2 || hand > 2) {
                                // Use 1 van due to luggage overflow
                                $('#info-car').text(0); $('#input-car').val(0);
                                $('#info-van').text(1); $('#input-van').val(1);
                            } else {
                                // Normal case for car
                                $('#info-car').text(1); $('#input-car').val(1);
                                $('#info-van').text(0); $('#input-van').val(0);
                            }
                        } else if (total_count <= 8) {
                            $('#info-car').text(0); $('#input-car').val(0);
                            $('#info-van').text(1); $('#input-van').val(1);
                        } else if (total_count <= 10) {
                            $('#info-car').text(1); $('#input-car').val(1);
                            $('#info-van').text(1); $('#input-van').val(1);
                        } else if (total_count <= 32) {
                            $('#info-car').text(0); $('#input-car').val(0);
                            $('#info-van').text(2); $('#input-van').val(2);
                        } else {
                            $('#info-car').text(0); $('#input-car').val(0);
                            $('#info-van').text(0); $('#input-van').val(0);
                        }
                    });
                }

                // Luggage + passenger UI limits
                $("button[onclick*=\"changeCountlugagge('lauggage_count', 1)\"]").prop('disabled', checked >= maxChecked);
                $("button[onclick*=\"changeCountlugagge('hand_luggage_count', 1)\"]").prop('disabled', hand >= maxHand);

                $('#info-passengers').text(total_count);
                $('#info-luggage').text(checked + hand);
            }

            function changeCountlugagge(id, delta) {
                const $input = $('#' + id);
                let value = parseInt($input.val()) || 0;

                const max = (id === 'lauggage_count') ? maxChecked :
                            (id === 'hand_luggage_count') ? maxHand : 16;

                // Don't go below 0
                if (delta === -1 && value <= 0) return;

                // Don't go above max
                if (delta === 1 && value >= max) return;

                value += delta;
                $input.val(value);

                updateRateAndCardluggage();
            }

            $(document).ready(function () {       
                updateRateAndCardPageload();
            });


</script>
       










     


