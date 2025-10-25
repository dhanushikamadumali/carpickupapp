@extends('layouts.main.master')
    @section('content')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Edit Tour</h3>
                    <ul class="breadcrumbs mb-3">
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="{{ URL::previous() }}">Back</a>
                        </li>
                    </ul>
            </div>
            <form action="{{route('edittours')}}" method="POST">
                @csrf
                @method('PUT')                 
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                 <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                           
                                         <input type="hidden" class="form-control" id="id"  name="id" value="{{$tours[0]->id}}"/>
                                            <label>Pickup Form</label> 
                                            <select class="form-select dropdown-select shadow-sm" id="pickup_location" name="pickup_location" required autofocus onchange="getRate()">
                                               

                                                                                                   
                                                   <!-- Paris Airports -->
                                                <optgroup label="Paris Airports">
                                                    <option value="CDG" {{ $tours[0]->pickup_location == 'CDG' ? 'selected' : '' }}>CDG</option>
                                                    <option value="ORLY" {{ $tours[0]->pickup_location == 'ORLY' ? 'selected' : '' }}>ORLY</option>
                                                    <option value="Beauvais" {{ $tours[0]->pickup_location == 'Beauvais' ? 'selected' : '' }}>Beauvais</option>
                                                    <option value="Bourget Airport" {{ $tours[0]->pickup_location == 'Bourget Airport' ? 'selected' : '' }}>Bourget Airport</option>
                                                </optgroup>

                                                <!-- Paris -->
                                                <optgroup label="Paris">
                                                    <option value="Paris City" {{ $tours[0]->pickup_location == 'Paris City' ? 'selected' : '' }}>Paris City</option>
                                                    <option value="Paris Railway Station" {{ $tours[0]->pickup_location == 'Paris Railway Station' ? 'selected' : '' }}>Paris Railway Station</option>
                                                    <option value="Paris Hotels/Apartments" {{ $tours[0]->pickup_location == 'Paris Hotels/Apartments' ? 'selected' : '' }}>Paris Hotels/Apartments</option>
                                                </optgroup>

                                            </select>                                                                      
                                            @error('pickup_location')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>destination</label>
                                         <select class="form-select" id="tour" name="tour" required autofocus="autofocus">
                                                  <option value="Paris City Tour" {{ $tours[0]->tour == 'Paris City Tour' ? 'selected' : '' }}>Paris City Tour</option>
                                                <option value="Mont Saint-Michel" {{ $tours[0]->tour == 'Mont Saint-Michel' ? 'selected' : '' }}>Mont Saint-Michel</option>
                                                <option value="D-Day Normandy" {{ $tours[0]->tour == 'D-Day Normandy' ? 'selected' : '' }}>D-Day Normandy</option>
                                                <option value="Juno Beach" {{ $tours[0]->tour == 'Juno Beach' ? 'selected' : '' }}>Juno Beach</option>                                                         
                                                <option value="Loire Valley" {{ $tours[0]->tour == 'Loire Valley' ? 'selected' : '' }}>Loire Valley</option>
                                                <option value="Reims Champagne" {{ $tours[0]->tour == 'Reims Champagne' ? 'selected' : '' }}>Reims Champagne</option>
                                                <option value="Burgundy Wine Tasting Tour" {{ $tours[0]->tour == 'Burgundy Wine Tasting Tour' ? 'selected' : '' }}>Burgundy Wine Tasting Tour</option>                                                         
                                                <option value="Chantilly" {{ $tours[0]->tour == 'Chantilly' ? 'selected' : '' }}>Chantilly</option>
                                                <option value="Chartres" {{ $tours[0]->tour == 'Chartres' ? 'selected' : '' }}>Chartres</option>
                                                  <option value="Fontainebleau" {{ $tours[0]->tour == 'Fontainebleau' ? 'selected' : '' }}>Fontainebleau</option>
                                                  <option value="Giverny" {{ $tours[0]->tour == 'Giverny' ? 'selected' : '' }}>Giverny</option>                                                          
                                                <option value="Parc Asterix" {{ $tours[0]->tour == 'Parc Asterix' ? 'selected' : '' }}>Parc Asterix</option>
                                                <option value="Thoiry Zoo" {{ $tours[0]->tour == 'Thoiry Zoo' ? 'selected' : '' }}>Thoiry Zoo</option>                                                        
                                                <option value="Vaux Le Vicomte" {{ $tours[0]->tour == 'Vaux Le Vicomte' ? 'selected' : '' }}> Vaux Le Vicomte</option>
                                                <option value="Valle Village Shopping" {{ $tours[0]->tour == 'Valle Village Shopping' ? 'selected' : '' }}  >Valle Village Shopping</option>
                                            </select>     
                                       
                                            @error('tour')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                 

                                {{-- Hourly Rates Loop --}}
                                @php
                                    $timeSlots = ['3h', '4h', '5h', '6h', '7h', '8h', '9h', '10h', 'dh', 'ow', 'rw'];
                                @endphp

                                @foreach ($timeSlots as $slot)
                                    <div class="row">
                                        <div class="col-md-6 col-lg-6">
                                            <div class="form-group">
                                                <label>1pax {{ strtoupper($slot) }} Pickup Rate</label>
                                                <input type="text" name="1pax_{{ $slot }}_pr" class="form-control @error('1pax_'.$slot.'_pr') is-invalid @enderror" value="{{ old('1pax_'.$slot.'_pr', $tours[0]->{'1pax_'.$slot.'_pr'} ?? '') }}">
                                                @error('1pax_'.$slot.'_pr')
                                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-lg-6">
                                            <div class="form-group">
                                                <label>1pax {{ strtoupper($slot) }} Tour Rate</label>
                                                <input type="text" name="1pax_{{ $slot }}_to" class="form-control @error('1pax_'.$slot.'_to') is-invalid @enderror" value="{{ old('1pax_'.$slot.'_to', $tours[0]->{'1pax_'.$slot.'_to'} ?? '') }}">
                                                @error('1pax_'.$slot.'_to')
                                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endforeach                              
                            </div>
                            <div class="card-action">
                                <button class="btn btn page_btn" type="submit">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
