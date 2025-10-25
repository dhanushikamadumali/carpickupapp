@extends('layouts.main.master')
    @section('content')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Create Tour Rate</h3>
                    <ul class="breadcrumbs mb-3">
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="{{ URL::previous() }}">Back</a>
                        </li>
                    </ul>
            </div>
            <form action="{{route('storetourform')}}" method="POST" >
                @csrf                 
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>Pickup Form</label>                                             
                                                  
                                              <select class="form-select dropdown-select shadow-sm" id="pickup_location" name="pickup_location" required autofocus>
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

                                                 
                                            </select>                          
                                            @error('pickup_from')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>tour</label>
                                            <select class="form-select dropdown-select shadow-sm" id="tour" name="tour" required autofocus >
                                                     
                                                 <option value="Paris City Tour" >Paris City Tour</option>
                                                <option value="Mont Saint-Michel" >Mont Saint-Michel</option>
                                                <option value="D-Day Normandy" >D-Day Normandy</option>
                                                <option value="Juno Beach" >Juno Beach</option>                                                         
                                                <option value="Loire Valley" >Loire Valley</option>
                                                <option value="Reims Champagne" >Reims Champagne</option>
                                                <option value="Burgundy Wine Tasting Tour" >Burgundy Wine Tasting Tour</option>                                                         
                                                <option value="Chantilly" >Chantilly</option>
                                                <option value="Chartres" >Chartres</option>
                                                  <option value="Fontainebleau" >Fontainebleau</option>
                                                  <option value="Giverny" >Giverny</option>                                                          
                                                <option value="Parc Asterix" >Parc Asterix</option>
                                                <option value="Thoiry Zoo" >Thoiry Zoo</option>                                                        
                                                <option value="Vaux Le Vicomte" > Vaux Le Vicomte</option>
                                                <option value="Valle Village Shopping"   >Valle Village Shopping</option>                                   
                                            </select>                                       
                                            @error('tour')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $timeSlots = ['3h', '4h', '5h', '6h', '7h', '8h', '9h', '10h', 'dh', 'ow', 'rw'];
                                @endphp

                                @foreach ($timeSlots as $slot)
                                <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>1pax {{ strtoupper($slot) }} Pickup Rate</label>
                                            <input id="1pax_{{ $slot }}_pr" type="text" class="form-control" name="1pax_{{ $slot }}_pr" value="{{ old('1pax_'.$slot.'_pr') }}">
                                            @error('1pax_'.$slot.'_pr')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>1pax {{ strtoupper($slot) }} Tour Rate</label>
                                            <input id="1pax_{{ $slot }}_to" type="text" class="form-control" name="1pax_{{ $slot }}_to" value="{{ old('1pax_'.$slot.'_to') }}">
                                            @error('1pax_'.$slot.'_to')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                @endforeach 
                                 <div class="card-action">
                                    <button class="btn btn page_btn" type="submit">Submit</button>
                                </div>                              
                            </div>
                           
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
