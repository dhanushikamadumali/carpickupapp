@extends('layouts.main.master')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Edit Booking</h3>
            <ul class="breadcrumbs mb-3">
                <li class="separator">
                    <i class="icon-arrow-left"></i>
                </li>
                <li class="nav-item">
                     <a href="{{ URL::previous() }}">Back</a>
                </li>
            </ul>
        </div>
        <form action="{{route('updatebooking')}}" method="POST" >
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <h2>Customer Information</h2>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <input type="hidden" class="form-control" id="id"  name="id" value="{{$booking[0]->id}}"/>
                                    <input type="hidden" class="form-control" id="customer_id"  name="customer_id" value="{{$booking[0]->customer_id}}"/>                         
                                    <div class="form-group">
                                        <label>Customer First Name</label>
                                        <input type="text" class="form-control"  value="{{$booking[0]->first_name}}" readonly/>
                                        @error('first_name')
                                        <div style="color:red" >{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="form-group">
                                        <label>Customer Last Name</label>
                                        <input type="text" class="form-control"  value="{{$booking[0]->last_name}}" readonly/>
                                        @error('last_name')
                                        <div style="color:red">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                          <input type="eamil" class="form-control"  value="{{$booking[0]->email}}" readonly/>
                                         @error('email')
                                        <div style="color:red">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="form-group">
                                        <label>Phone No</label>
                                         <input type="text" class="form-control"  value="{{$booking[0]->phone_no}}" readonly/>
                                         @error('phone_no')
                                        <div style="color:red">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>                           
                                <div class="row">
                                     <h2>Flight Information</h2>
                                </div>
                                 <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>Pickup Form</label>                      
                                           

                                             <select class="form-select dropdown-select shadow-sm" id="pickup_location" name="pickup_location" required autofocus onchange="getRate()">
                                               


                                                <!-- Paris Airports -->
                                                <optgroup label="Paris Airports">
                                                    <option value="CDG" {{ $booking[0]->pickup_location == 'CDG' ? 'selected' : '' }}>CDG</option>
                                                    <option value="ORLY" {{ $booking[0]->pickup_location == 'ORLY' ? 'selected' : '' }}>ORLY</option>
                                                    <option value="Beauvais" {{ $booking[0]->pickup_location == 'Beauvais' ? 'selected' : '' }}>Beauvais</option>
                                                    <option value="Bourget Airport" {{ $booking[0]->pickup_location == 'Bourget Airport' ? 'selected' : '' }}>Bourget Airport</option>
                                                </optgroup>

                                                <!-- Paris -->
                                                <optgroup label="Paris">
                                                    <option value="Paris City" {{ $booking[0]->pickup_location == 'Paris City' ? 'selected' : '' }}>Paris City</option>
                                                    <option value="Paris Railway Station" {{ $booking[0]->pickup_location == 'Paris Railway Station' ? 'selected' : '' }}>Paris Railway Station</option>
                                                    <option value="Paris Hotels/Apartments" {{ $booking[0]->pickup_location == 'Paris Hotels/Apartments' ? 'selected' : '' }}>Paris Hotels/Apartments</option>
                                                </optgroup>

                                                <!-- Euro Disney Paris -->
                                                <optgroup label="Euro Disney Paris">
                                                    <option value="Disneyland" {{ $booking[0]->pickup_location == 'Disneyland' ? 'selected' : '' }}>Disneyland</option>
                                                    <option value="Hotel near Disneyland"{{ $booking[0]->pickup_location == 'Hotel near Disneyland' ? 'selected' : '' }}>Hotel near Disneyland</option>
                                                      <option value="Disneyland Apartment"{{ $booking[0]->pickup_location == 'Disneyland Apartment' ? 'selected' : '' }}>Disneyland Apartment</option>
                                                      <option value="Disneyland Airbnb"{{ $booking[0]->pickup_location == 'Disneyland Airbnb' ? 'selected' : '' }}>Disneyland Airbnb</option>
                                           
                                                </optgroup>

                                                <!-- Other -->
                                                <optgroup label="Other">
                                                    <option value="La Defense" {{ $booking[0]->pickup_location == 'La Defense' ? 'selected' : '' }}>La Defense</option>
                                                    <option value="Versailles" {{ $booking[0]->pickup_location == 'Versailles' ? 'selected' : '' }}>Versailles</option>
                                                </optgroup>
                                                {{-- Tour  --}}
                                                <optgroup label="Tour">
                                                    <option value="Mont Saint-Michel" {{ $booking[0]->pickup_location == 'Mont Saint-Michel' ? 'selected' : '' }}> Mont Saint-Michel</option>
                                                    <option value="Giverny Jardin Des Monet" {{ $booking[0]->pickup_location == 'Giverny Jardin Des Monet' ? 'selected' : '' }}>Giverny Jardin Des Monet</option>
                                                    <option value="Fontainebleau" {{ $booking[0]->pickup_location == 'Fontainebleau' ? 'selected' : '' }}> Fontainebleau</option>
                                                    <option value="Loire Valley Castle" {{ $booking[0]->pickup_location == 'Loire Valley Castle' ? 'selected' : '' }}> Loire Valley Castle </option>
                                                    <option value="Normandy" {{ $booking[0]->pickup_location == 'Normandy' ? 'selected' : '' }}>  Normandy </option>
                                                    <option value="Omah Beach" {{ $booking[0]->pickup_location == 'Omah Beach' ? 'selected' : '' }}>  Omah Beach </option>
                                                  
                                                </optgroup>  
                                            </select>
                                        </div>
                                    </div>
                                     <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                             <label>Destination</label>                                             
                                       

                                             <select class="form-select dropdown-select shadow-sm" id="drop_location" name="drop_location" required autofocus onchange="getRate()">
                                               

                                        

                                                 <!-- Paris Airports -->
                                                <optgroup label="Paris Airports">
                                                    <option value="CDG" {{ $booking[0]->drop_location == 'CDG' ? 'selected' : '' }}>CDG</option>
                                                    <option value="ORLY" {{ $booking[0]->drop_location == 'ORLY' ? 'selected' : '' }}>ORLY</option>
                                                    <option value="Beauvais" {{ $booking[0]->drop_location == 'Beauvais' ? 'selected' : '' }}>Beauvais</option>
                                                    <option value="Bourget Airport" {{ $booking[0]->drop_location == 'Bourget Airport' ? 'selected' : '' }}>Bourget Airport</option>
                                                </optgroup>

                                                <!-- Paris -->
                                                <optgroup label="Paris">
                                                    <option value="Paris City" {{ $booking[0]->drop_location == 'Paris City' ? 'selected' : '' }}>Paris City</option>
                                                    <option value="Paris Railway Station" {{ $booking[0]->drop_location == 'Paris Railway Station' ? 'selected' : '' }}>Paris Railway Station</option>
                                                    <option value="Paris Hotels/Apartments" {{ $booking[0]->drop_location == 'Paris Hotels/Apartments' ? 'selected' : '' }}>Paris Hotels/Apartments</option>
                                                </optgroup>

                                                <!-- Euro Disney Paris -->
                                                <optgroup label="Euro Disney Paris">
                                                    <option value="Disneyland" {{ $booking[0]->drop_location == 'Disneyland' ? 'selected' : '' }}>Disneyland</option>
                                                    <option value="Hotel near Disneyland"{{ $booking[0]->drop_location == 'Hotel near Disneyland' ? 'selected' : '' }}>Hotel near Disneyland</option>
                                                      <option value="Disneyland Apartment"{{ $booking[0]->drop_location == 'Disneyland Apartment' ? 'selected' : '' }}>Disneyland Apartment</option>
                                                      <option value="Disneyland Airbnb"{{ $booking[0]->drop_location == 'Disneyland Airbnb' ? 'selected' : '' }}>Disneyland Airbnb</option>
                                           
                                                </optgroup>

                                                <!-- Other -->
                                                <optgroup label="Other">
                                                    <option value="La Defense" {{ $booking[0]->drop_location == 'La Defense' ? 'selected' : '' }}>La Defense</option>
                                                    <option value="Versailles" {{ $booking[0]->drop_location == 'Versailles' ? 'selected' : '' }}>Versailles</option>
                                                </optgroup>
                                                {{-- Tour  --}}
                                                <optgroup label="Tour">
                                                    <option value="Mont Saint-Michel" {{ $booking[0]->drop_location == 'Mont Saint-Michel' ? 'selected' : '' }}> Mont Saint-Michel</option>
                                                    <option value="Giverny Jardin Des Monet" {{ $booking[0]->drop_location == 'Giverny Jardin Des Monet' ? 'selected' : '' }}>Giverny Jardin Des Monet</option>
                                                    <option value="Fontainebleau" {{ $booking[0]->drop_location == 'Fontainebleau' ? 'selected' : '' }}> Fontainebleau</option>
                                                    <option value="Loire Valley Castle" {{ $booking[0]->drop_location == 'Loire Valley Castle' ? 'selected' : '' }}> Loire Valley Castle </option>
                                                    <option value="Normandy" {{ $booking[0]->drop_location == 'Normandy' ? 'selected' : '' }}>  Normandy </option>
                                                    <option value="Omah Beach" {{ $booking[0]->drop_location == 'Omah Beach' ? 'selected' : '' }}>  Omah Beach </option>
                                                    
                                                </optgroup>  
                                            </select>                                       
                                        </div>
                                    </div>
                                </div>
                               
                                <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>Pickup Date</label>
                                            <input type="date" class="form-control" id="pickup_date"  name="pickup_date" value="{{$booking[0]->pickup_date}}"/>
                                            @error('pickup_date')
                                            <div style="color:red" >{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                 
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                         
                                            @php
                                                // Generate 15-minute interval times
                                                $times = [];
                                                $start = strtotime('00:00');
                                                $end = strtotime('23:45');
                                                while ($start <= $end) {
                                                    $times[] = date('H:i', $start);
                                                    $start = strtotime('+15 minutes', $start);
                                                }

                                                // Get pickup time from database (e.g. "15:30")
                                                $pickup_time = old('pickup_time',date('H:i', strtotime($booking[0]->pickup_time))??'00:00'); 
                                            @endphp

                                            <div class="form-group">
                                                <label>Pickup Time</label>
                                                <select id="pickup_time" name="pickup_time" class="form-control" required autofocus onchange="updateRateWithTime()">
                                                    @foreach ($times as $time)
                                                        <option value="{{ $time }}" {{ $time == $pickup_time ? 'selected' : '' }}>
                                                            {{ $time }}
                                                        </option>
                                                    @endforeach
                                                </select>
    
                                                @error('pickup_time')
                                                    <div style="color:red">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>                                    
                                </div>
                                <div class="row">                                                                  
                                    <div class="col-md-3 col-lg-3">  
                                        <div class="form-group">                               
                                        <label style="font-size:15px">Adults</label>                                               
                                            <input id="adultcount" name="adultcount" type="text" class="form-control shadow-sm" placeholder="Adults" value="{{$booking[0]->audult_count}}"
                                             >                                     
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3">     
                                        <div class="form-group">                          
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10" class="plusiconhome_page mt-10"
                                             onclick="changeCount('adultcount',1)"
                                         >
                                            <i class="fa-solid fa-plus"></i>
                                        </button>                                         
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10"  onclick="changeCount('adultcount',-1)">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>   
                                        </div>                                         
                                    </div>                                    
                                    <div class="col-md-3 col-lg-3">  
                                        <div class="form-group">
                                         <label style="font-size:15px">Kids</label>   
                                         <input id="childcount" name="childcount" type="text" class="form-control shadow-sm" placeholder="Kids" value="{{$booking[0]->child_count}}">                                                   
                                    </div>
                                    </div>
                                     <div class="col-md-3 col-lg-3">   
                                        <div class="form-group">                                                                       
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10"  onclick="changeCount('childcount',1)">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>                                         
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10" onclick="changeCount('childcount',-1)">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>                                
                                    </div>
                                    </div>
                                </div>
                                  <div class="row" id="child_booster_section"  style="display: {{ $booking[0]->child_count > 0 ? 'flex' : 'none' }};">                       
                                   
                                    <div class="col-md-3 col-lg-3">  
                                        <div class="form-group">                               
                                        <label style="font-size:15px">Child Seats</label>                                               
                                            <input  id="child_seats" name="child_seats" type="text" class="form-control shadow-sm" placeholder="Child Seats" value="{{$booking[0]->childseats}}">                                     
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3">     
                                        <div class="form-group">                          
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10" onclick="increase('child_seats')" >
                                            <i class="fa-solid fa-plus"></i>
                                        </button>                                         
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10"onclick="decrease('child_seats')">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>   
                                        </div>                                         
                                    </div>                                    
                                    <div class="col-md-3 col-lg-3">  
                                        <div class="form-group">
                                         <label style="font-size:15px">Booster Seats</label>   
                                         <input id="booster_seats" name="booster_seats" type="text" class="form-control shadow-sm" placeholder="Booster Seats" value="{{$booking[0]->boosterseats}}">                                                   
                                    </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3">   
                                        <div class="form-group">                                                                       
                                        <button  type="button" class="btn rounded-button plusiconhome_page mt-10" onclick="increase('booster_seats')">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>                                         
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10"onclick="decrease('booster_seats')">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>                                
                                    </div>
                                        
                                    </div>
                                </div>
                                <div class="row">                                  
                                    <div class="col-md-3 col-lg-3">  
                                        <div class="form-group">                               
                                        <label style="font-size:15px">Checked Luggage</label>                                               
                                            <input  id="lauggage_count" name="lauggage_count" type="text" class="form-control shadow-sm" placeholder="Checked Luggage" value="{{$booking[0]->lauggage_count}}" >                                     
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3">     
                                        <div class="form-group">                          
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10" onclick="changeCountlugagge('lauggage_count', 1)" >
                                            <i class="fa-solid fa-plus"></i>
                                        </button>                                         
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10" onclick="changeCountlugagge('lauggage_count', -1)">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>   
                                        </div>                                         
                                    </div>                                    
                                    <div class="col-md-3 col-lg-3">  
                                        <div class="form-group">
                                         <label style="font-size:15px">Hand Luggage</label>   
                                         <input id="hand_luggage_count" name="hand_luggage_count" type="text" class="form-control shadow-sm" placeholder="Hand Luggage" value="{{$booking[0]->hand_luggage_count}}">                                                   
                                    </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3">   
                                        <div class="form-group">                                                                       
                                        <button  type="button" class="btn rounded-button plusiconhome_page mt-10" onclick="changeCountlugagge('hand_luggage_count', 1)">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>                                         
                                        <button type="button" class="btn rounded-button plusiconhome_page mt-10"onclick="changeCountlugagge('hand_luggage_count', -1)">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>                                
                                    </div>
                                        
                                    </div>
                                </div> 
                                   <div class="row">
                                     <div class="col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label>Total Rate</label>
                                            <input type="text" class="form-control shadow-sm" id="total_rate" name="total_rate" value="{{$booking[0]->total_rate}}"  required >                                                    
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label>Car Count</label>
                                            <input type="text" class="form-control shadow-sm" id="car_count" name="car_count" value="{{$booking[0]->car_count}}"  required >                                                    
                                        </div>
                                    </div>                                  
                                    <div class="col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label>Van Count</label>
                                            <input type="text" class="form-control shadow-sm" id="van_count" name="van_count" value="{{$booking[0]->van_count}}"  required >                                                    
                                        </div>
                                    </div>
                                     
                                    </div>
                                </div>                                        
                                <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>Arrival Flight No</label>
                                            <input type="text" class="form-control shadow-sm" id="arrival_flight_no" name="arrival_flight_no" value="{{$booking[0]->arrival_flight_no}}" >                                                    
                                        </div>
                                    </div>
                                     <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>Arrival Flight From</label>
                                            <input type="text" class="form-control shadow-sm" id="arrival_flight_from" name="arrival_flight_from" value="{{$booking[0]->arrival_flight_from}}"  >                                                    
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>Departure Flight Number</label>
                                            <input type="text" class="form-control shadow-sm" id="departure_flight_no" name="departure_flight_no" value="{{$booking[0]->departure_flight_no}}"  required >                                                    
                                        </div>
                                    </div>
                                       <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>Departure Flight To</label>
                                            <input type="text" class="form-control shadow-sm" id="departure_flight_to" name="departure_flight_to" value="{{$booking[0]->departure_flight_to}}"  required >                                                    
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>Special Notes to the Driver</label>
                                             <textarea type="text" class="form-control shadow-sm" id="description" name="description" value=""  required >{{$booking[0]->description}} </textarea>                                                   
                                        </div>
                                    </div>
                                      
                                </div>
                             
                             
                               
                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <div class="form-group">
                                         <label>Payment Method</label>
                                         

                                        <div class="form-check fw-medium pb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="pay_cash_to_driver"
                                                value="pay_cash_to_driver"
                                                {{ $booking[0]->payment_method == 'pay_cash_to_driver' ? 'checked' : '' }}>
                                            <label class="form-check-label d-inline-flex align-items-center" for="pay_cash_to_driver">
                                                <span class="me-2">Pay Cash to the Driver</span>
                                            </label>
                                        </div>
                                         <div class="form-check fw-medium pb-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="pay_card_to_driver" value="pay_card_to_driver" {{ $booking[0]->payment_method == 'pay_card_to_driver' ? 'checked' : '' }}>
                                            <label class="form-check-label d-inline-flex align-items-center" for="pay_card_to_driver">
                                                <span class="me-2">Pay Card to the Driver</span>
                                            </label>
                                        </div>
                                          
                                    </div>
                                    </div>
                                    </div>
                                                              
                                 
                            </div>
                        </div>

                        <div class="card-action">
                            <button class="btn btn page_btn" type="submit">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>


    
    </div>
</div>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
      const maxAdults = 16;
    const maxKids = 16;
    const maxChecked = 6;
    const maxHand = 5;
      
    // Run on load
    $(document).ready(function () {
      
    });

    // count change

  function updateRateAndCard() {
            const adults = parseInt($('#adultcount').val()) || 0;
            const kids = parseInt($('#childcount').val()) || 0;
            const checked = parseInt($('#lauggage_count').val()) || 0;
            const hand = parseInt($('#hand_luggage_count').val()) || 0;
            const total = adults + kids;
          
            const $totalRateInput = $('#total_rate');
          
            const $boosterSection = $('#child_booster_section');

            const carRate = parseInt($('#total_rate').val()) || 0;
            console.log(carRate);
            // let finalRate = carRate;

            // Booster seat display
            $boosterSection.css('display', kids > 0 ? 'flex' : 'none');

           

            // Base case - no input
            // if (total === 0 && checked === 0 && hand === 0) {
            //   console.log("no");
            //   $priceSpan.text(`€ ${carRate}`);
            //   $totalRateInput.val(carRatee);
            //   $vehicleTypeInput.val('');
            //   $carRate.text(`€${carRate}`);
            //   $vanRate.text(`€${carRate}`);
            //   return;
            // }

            const needsVan = total > 3 || checked > 2 || hand > 2;     
                    

            if (!needsVan) {
                 $totalRateInput.val(carRate);
                        
            } else {              
                    
                let vanExtra = 0;

                    if (total ===4 ){                       
                        vanExtra = 20;
                        let finalRate = carRate;                                          
                        finalRate += vanExtra;       
                       
                        $totalRateInput.val(finalRate);
                            
                    } else if (total === 8) {
                        vanExtra = 10;

                        let finalRate =   carRate;
                        finalRate += vanExtra;                      
                        $totalRateInput.val(finalRate);

                        }else if (total === 9) {
                        vanExtra = 115;

                        let finalRate =   carRate;
                        finalRate += vanExtra;                      
                        $totalRateInput.val(finalRate);

                    }else if (total === 12) {
                        vanExtra = 15;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                            
                    }else if (total === 13) {

                        vanExtra = 20;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                       
                        $totalRateInput.val(finalRate);

                    }else if (total === 16) {

                        vanExtra = 10;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                    }else if (total === 17) {

                        vanExtra = 115;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                            
                    }else if (total === 20) {

                        vanExtra = 15;
                        let finalRate =  carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);

                    }else if (total === 21) {

                        vanExtra = 20;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                       
                        $totalRateInput.val(finalRate);

                    }else if (total === 24) {

                        vanExtra = 10;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                    }else if (total === 25) {

                        vanExtra = 115;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                    }else if (total === 28) {

                        vanExtra = 15;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                    }else if (total === 29) {

                        vanExtra = 20;
                        let finalRate =  carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                    }else if (total === 32) {

                        vanExtra = 20;
                        let finalRate =   carRate;
                        finalRate += vanExtra;
                        
                        $totalRateInput.val(finalRate);
                    }
                    console.log(total);           
                    
            }       
            // Disable + buttons based on limits
            $("button[onclick*=\"changeCount('adult_count', 1)\"]").prop('disabled', adults >= maxAdults);
            $("button[onclick*=\"changeCount('child_count', 1)\"]").prop('disabled', kids >= maxKids);          

                     
            if (total <= 3 ) {              
                $('#car_count').val(1);              
                $('#van_count').val(0);
            } else if (total >= 4 && total <= 8) {              
                $('#car_count').val(0);              
                $('#van_count').val(1);
            } else if (total <= 10) {               
                $('#car_count').val(1);               
                $('#van_count').val(1);
            } else if (total >= 11 && total <= 32) {               
                $('#car_count').val(0);               
                $('#van_count').val(2);
            } else {
                 $('#car_count').val(0);               
                $('#van_count').val();
            }
    
    }
    function changeCount(id, delta) {
    const $input = $('#' + id);
    let value = parseInt($input.val()) || 0;

    if ((delta === 1 && value >= 16) || (delta === -1 && value <= 0)) return;

    value += delta;
    $input.val(value);
    updateRateAndCard();
    }

    // luggage change

      function updateRateAndCardluggage() {

      const adults = parseInt($('#adult_count').val()) || 0;
      const kids = parseInt($('#child_count').val()) || 0;
      const checked = parseInt($('#lauggage_count').val()) || 0;
      const hand = parseInt($('#hand_luggage_count').val()) || 0;
      const total = adults + kids;
     
      const $totalRateInput = $('#total_rate');

      const carRate = parseInt($('#total_rate').val()) || 0;
      console.log(carRate); 

      // Base case - no input
      if (total === 0 && checked === 0 && hand === 0) {
     
        $totalRateInput.val(carRate);
      
        return;
      }

      const needsVan = total > 3|| checked > 2 || hand > 2;     
          

      if (!needsVan) {
     
            
           
            
      } else {
      
         if(checked > 2 || hand > 2){
          
            $totalRateInput.val(carRate);
             $('#car_count').val(0);              
            $('#van_count').val(1);
              
        }                 
          
      }       
    
      $("button[onclick*=\"changeCountlugagge('lauggage_count', 1)\"]").prop('disabled', checked >= maxChecked);
      $("button[onclick*=\"changeCountlugagge('hand_luggage_count', 1)\"]").prop('disabled', hand >= maxHand);
 
    }
    function changeCountlugagge(id, delta) {
        // alert();
      const $input = $('#' + id);
      let value = parseInt($input.val()) || 0;    

      if ((delta === 1 && value >= 16) || (delta === -1 && value <= 0)) return;

      value += delta;
      $input.val(value);
      updateRateAndCardluggage();
    }
     
    // gate rate
    function getRate() {
        const pickup = $('#pickup_location').val();
        const destination = $('#drop_location').val();
        const pickupTime = $('#pickup_time').val();

        if (pickup && destination) {
          $.get(`/get-rate?pickup=${encodeURIComponent(pickup)}&destination=${encodeURIComponent(destination)}`, function (data) {
            if (data.success) {
              let baseRate = parseFloat(data.rate.replace(/[^\d.]/g, '')) || 0;
             
                  const adults = parseInt($('#adultcount').val())||0;
                  const kids = parseInt($('#childcount').val()) || 0;
                  const checked = parseInt($('#lauggage_count').val()) || 0;
                  const hand = parseInt($('#hand_luggage_count').val()) || 0;
                  const total = adults + kids;           
             
                  const $totalRateInput = $('#total_rate');              
                //   const $boosterSection = $('#child_booster_section');

                  if (pickupTime) {
                      const [hour] = pickupTime.split(':').map(Number);
                      if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                        baseRate += 15;
                      }
                  }

                  // Booster seat display
                //   $boosterSection.css('display', kids > 0 ? 'flex' : 'none');             

                    // Base case - no input
                    if (total === 0 && checked === 0 && hand === 0) {                  
                      $totalRateInput.val(baseRate);                   
                      return;
                    }
                      const needsVan = total > 3|| checked > 2 || hand > 2;
                      if (!needsVan) {                                 
                        $totalRateInput.val(baseRate);
                       
                      } else {                      
                        if(checked > 2 || hand > 2){                        
                          $totalRateInput.val(baseRate);
                         }                       
                        let vanExtra = 0;

                      if (total ===5){
                        vanExtra = 20;
                        let finalRate = baseRate;                     
                        finalRate += vanExtra;               
                        $totalRateInput.val(finalRate);

                      } else if (total === 8) {
                          vanExtra = 10;

                         let finalRate =   baseRate;
                         finalRate += vanExtra;                         
                          $totalRateInput.val(finalRate);
                    }else if (total === 9) {
                        vanExtra = 115;
                        let finalRate =  baseRate;
                        finalRate += vanExtra;                    
                        $totalRateInput.val(finalRate);

                      }else if (total === 12) {

                        vanExtra = 15;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;             
                        $totalRateInput.val(finalRate);
  
                      }else if (total === 13) {

                        vanExtra = 20;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;                       
                        $totalRateInput.val(finalRate);

                      }else if (total === 16) {

                        vanExtra = 10;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;                       
                        $totalRateInput.val(finalRate);

                     }else if (total === 17) {

                        vanExtra = 115;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;            
                        $totalRateInput.val(finalRate);
  
                      }else if (total === 20) {

                        vanExtra = 15;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;              
                        $totalRateInput.val(finalRate);

                      }else if (total === 21) {

                        vanExtra = 20;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;             
                        $totalRateInput.val(finalRate);

                        }else if (total === 24) {

                        vanExtra = 10;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;                      
                        $totalRateInput.val(finalRate);

                      }else if (total === 25) {

                        vanExtra = 115;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;                       
                        $totalRateInput.val(finalRate);

                      }else if (total === 28) {

                        vanExtra = 15;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;                        
                        $totalRateInput.val(finalRate);

                      }else if (total === 29) {

                        vanExtra = 20;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;                        
                        $totalRateInput.val(finalRate);

                      }else if (total === 32) {

                        vanExtra = 20;
                        let finalRate =   baseRate;
                        finalRate += vanExtra;                       
                        $totalRateInput.val(finalRate);
                     }

            }
              

              $('#pickup_from_hidden').val(pickup);
              $('#pickup_from_display').text(pickup);
  
              $('#drop_location_hidden').val(destination);
              $('#drop_location_display').text(destination);
            }
          });
        }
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

      function updateRateWithTime() {
          const pickupTime = $('#pickup_time').val();

          const adults = parseInt($('#adult_count').val()) || 0;
          const kids = parseInt($('#child_count').val()) || 0;
          const checked = parseInt($('#lauggage_count').val()) || 0;
          const hand = parseInt($('#hand_luggage_count').val()) || 0;
          const total = adults + kids;

        
          const $totalRateInput = $('#total_rate');
         
          let rate = parseInt($('#total_rate').val()) || 0;
          console.log(rate);

          if (pickupTime) {
              const [hour] = pickupTime.split(':').map(Number);
              if ((hour >= 21 && hour <= 23) || (hour >= 0 && hour < 6)) {
                  rate += 15;

                // const needsVan = total > 4 || checked > 2 || hand > 2;

               
                 $totalRateInput.val(rate);
               
                  $priceSpan.text(`€${rate}`);
                  $carRate.text(`€${rate}`);
                  //  $vanRate.hide();  
               
                  
          
                
          } else {
            // console.log(rate);
              rate -=15;
             
             
              $totalRateInput.val(rate);
            }

        
          }

      }
</script>