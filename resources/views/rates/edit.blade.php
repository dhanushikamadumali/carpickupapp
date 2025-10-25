@extends('layouts.main.master')
    @section('content')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Edit Rate</h3>
                    <ul class="breadcrumbs mb-3">
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="{{ URL::previous() }}">Back</a>
                        </li>
                    </ul>
            </div>
            <form action="{{route('updaterate')}}" method="POST">
                @csrf
                @method('PUT')                 
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                 <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                           
                                         <input type="hidden" class="form-control" id="id"  name="id" value="{{$rates[0]->id}}"/>
                                            <label>Pickup Form</label> 
                                            <select class="form-select dropdown-select shadow-sm" id="pickup_from" name="pickup_from" required autofocus onchange="getRate()">
                                               

                                                                                                   
                                                 <!-- Paris Airports -->
                                                <optgroup label="Paris Airports">
                                                    <option value="CDG" {{  $rates[0]->pickup_from == 'CDG' ? 'selected' : '' }}>CDG</option>
                                                    <option value="ORLY" {{  $rates[0]->pickup_from == 'ORLY' ? 'selected' : '' }}>ORLY</option>
                                                    <option value="Beauvais" {{  $rates[0]->pickup_from == 'Beauvais' ? 'selected' : '' }}>Beauvais</option>
                                                    <option value="Bourget Airport" {{  $rates[0]->pickup_from == 'Bourget Airport' ? 'selected' : '' }}>Bourget Airport</option>
                                                </optgroup>

                                                <!-- Paris -->
                                                <optgroup label="Paris" >
                                                    <option value="Paris City" {{  $rates[0]->pickup_from == 'Paris City' ? 'selected' : '' }}>Paris City</option>
                                                    <option value="Paris Railway Station" {{  $rates[0]->pickup_from == 'Paris Railway Station' ? 'selected' : '' }}>Paris Railway Station</option>
                                                    <option value="Paris Hotels/Apartments" {{  $rates[0]->pickup_from == 'Paris Hotels/Apartments' ? 'selected' : '' }}>Paris Hotels/Apartments</option>
                                                </optgroup>

                                                <!-- Euro Disney Paris -->
                                                <optgroup label="Euro Disney Paris">
                                                    <option value="Disneyland" {{  $rates[0]->pickup_from == 'Disneyland' ? 'selected' : '' }}>Disneyland</option>
                                                    <option value="Hotel near Disneyland" {{  $rates[0]->pickup_from == 'Hotel near Disneyland' ? 'selected' : '' }}>Hotel near Disneyland</option>
                                                      <option value="Disneyland Apartment"{{  $rates[0]->pickup_from == 'Disneyland Apartment' ? 'selected' : '' }}>Disneyland Apartment</option>
                                                      <option value="Disneyland Airbnb" {{  $rates[0]->pickup_from == 'Disneyland Airbnb' ? 'selected' : '' }}>Disneyland Airbnb</option>
                                           
                                                </optgroup>

                                                <!-- Other -->
                                                <optgroup label="Other">
                                                    <option value="La Defense" {{  $rates[0]->pickup_from == 'La Defense' ? 'selected' : '' }}>La Defense</option>
                                                    <option value="Versailles" {{  $rates[0]->pickup_from == 'Versailles' ? 'selected' : '' }}>Versailles</option>
                                                </optgroup>
                                                {{-- Tour  --}}
                                                <optgroup label="Tour">
                                                    <option value="Mont Saint-Michel" {{  $rates[0]->pickup_from == 'Mont Saint-Michel' ? 'selected' : '' }}> Mont Saint-Michel</option>
                                                    <option value="Giverny"{{  $rates[0]->pickup_from == 'Giverny' ? 'selected' : '' }}>Giverny</option>
                                                    <option value="Fontainebleau" {{  $rates[0]->pickup_from == 'Fontainebleau' ? 'selected' : '' }}> Fontainebleau</option>
                                                    <option value="Loire Valley"{{  $rates[0]->pickup_from == 'Loire Valley' ? 'selected' : '' }}> Loire Valley</option>
                                                    <option value="D-Day Normandy" {{  $rates[0]->pickup_from == 'D-Day Normandy' ? 'selected' : '' }}>  D-Day Normandy </option>
                                                    <option value="Juno Beach"{{  $rates[0]->pickup_from == 'Juno Beach' ? 'selected' : '' }}>  Juno Beach </option>
                                                 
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
                                        <label>destination</label>
                                         <select class="form-select" id="destination" name="destination" required autofocus="autofocus">
                                       
                                               
                                            
                                            

                                                  <!-- Paris Airports -->
                                                <optgroup label="Paris Airports">
                                                    <option value="CDG"  {{ $rates[0]->destination == 'CDG' ? 'selected' : '' }}>CDG</option>
                                                    <option value="ORLY" {{ $rates[0]->destination == 'ORLY' ? 'selected' : '' }}>ORLY</option>
                                                    <option value="Beauvais" {{ $rates[0]->destination == 'Beauvais' ? 'selected' : '' }}>Beauvais</option>
                                                    <option value="Bourget Airport" {{ $rates[0]->destination == 'Bourget Airport' ? 'selected' : '' }}>Bourget Airport</option>
                                                </optgroup>

                                                <!-- Paris -->
                                                <optgroup label="Paris">
                                                    <option value="Paris City" {{ $rates[0]->destination == 'Paris City' ? 'selected' : '' }}>Paris City</option>
                                                    <option value="Paris Railway Station" {{ $rates[0]->destination == 'Paris Railway Station' ? 'selected' : '' }}>Paris Railway Station</option>
                                                    <option value="Paris Hotels/Apartments" {{ $rates[0]->destination == 'Paris Hotels/Apartments' ? 'selected' : '' }}>Paris Hotels/Apartments</option>
                                                </optgroup>

                                                <!-- Euro Disney Paris -->
                                                <optgroup label="Euro Disney Paris">
                                                    <option value="Disneyland" {{ $rates[0]->destination == 'Disneyland' ? 'selected' : '' }}>Disneyland</option>
                                                    <option value="Hotel near Disneyland" {{ $rates[0]->destination == 'Hotel near Disneyland' ? 'selected' : '' }}>Hotel near Disneyland</option>
                                                      <option value="Disneyland Apartment" {{ $rates[0]->destination == 'Disneyland Apartment' ? 'selected' : '' }}>Disneyland Apartment</option>
                                                      <option value="Disneyland Airbnb" {{ $rates[0]->destination == 'Disneyland Airbnb' ? 'selected' : '' }}>Disneyland Airbnb</option>
                                           
                                                </optgroup>

                                                <!-- Other -->
                                                <optgroup label="Other">
                                                    <option value="La Defense" {{ $rates[0]->destination == 'La Defense' ? 'selected' : '' }}>La Defense</option>
                                                    <option value="Versailles" {{ $rates[0]->destination == 'Versailles' ? 'selected' : '' }}>Versailles</option>
                                                </optgroup>
                                                {{-- Tour  --}}
                                                <optgroup label="Tour">
                                                    <option value="Mont Saint-Michel" {{ $rates[0]->destination == 'Mont Saint-Michel' ? 'selected' : '' }}> Mont Saint-Michel</option>
                                                    <option value="Giverny" {{ $rates[0]->destination == 'Giverny' ? 'selected' : '' }}>Giverny</option>
                                                    <option value="Fontainebleau" {{ $rates[0]->destination == 'Fontainebleau' ? 'selected' : '' }}> Fontainebleau</option>
                                                    <option value="Loire Valley" {{ $rates[0]->destination == 'Loire Valley' ? 'selected' : '' }}> Loire Valley </option>
                                                    <option value="D-Day Normandy" {{ $rates[0]->destination == 'D-Day Normandy' ? 'selected' : '' }}>  D-Day Normandy </option>
                                                    <option value="Juno Beach" {{ $rates[0]->destination == 'Juno Beach' ? 'selected' : '' }}>  Juno Beach </option>
                                                   
                                                </optgroup> 
                                            
                                            </select>     
                                       
                                            @error('destination')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>1paxcar</label>
                                        <input id="1paxcar" type="text" class="form-control" name="1paxcar" value="{{ $rates[0]->{'1paxcar'} }}">
                                            @error('1paxcar')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>1paxvan</label>
                                        <input id="1paxvan" type="text" class="form-control" name="1paxvan" value="{{ $rates[0]->{'1paxvan'} }}">
                                            @error('1paxvan')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                </div>
                                   <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>2paxcar</label>
                                            <input id="2paxcar" type="text" class="form-control" name="2paxcar"  value="{{ $rates[0]->{'2paxcar'} }}">
                                                @error('2paxcar')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>
                                     <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>2paxvan</label>
                                            <input id="2paxvan" type="text" class="form-control" name="2paxvan"  value="{{ $rates[0]->{'2paxvan'} }}">
                                                @error('2paxvan')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>
                                   </div>
                                 <div class="row">
                                     <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>3paxcar</label>
                                        <input id="3paxcar" type="text" class="form-control" name="3paxcar" value="{{ $rates[0]->{'3paxcar'} }}">
                                            @error('3paxcar')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>3paxvan</label>
                                        <input id="3paxvan" type="text" class="form-control" name="3paxvan" value="{{ $rates[0]->{'3paxvan'} }}">
                                            @error('3paxvan')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                 </div>
                                <div class="row">
                                   
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>4paxvan</label>
                                            <input id="4paxvan" type="text" class="form-control" name="4paxvan" value="{{ $rates[0]->{'4paxvan'} }}">
                                                @error('4paxvan')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>
                                      <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>5paxvan</label>
                                        <input id="5paxvan" type="text" class="form-control" name="5paxvan" value="{{ $rates[0]->{'5paxvan'} }}">
                                            @error('5paxvan')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">
                                  
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>6paxvan</label>
                                            <input id="6paxvan" type="text" class="form-control" name="6paxvan" value="{{ $rates[0]->{'6paxvan'} }}">
                                                @error('6paxvan')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>7paxvan</label>
                                        <input id="7paxvan" type="text" class="form-control" name="7paxvan" value="{{ $rates[0]->{'7paxvan'} }}">
                                            @error('7paxvan')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                 <div class="row">                                    
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label>8paxvan</label>
                                            <input id="8paxvan" type="text" class="form-control" name="8paxvan" value="{{ $rates[0]->{'8paxvan'} }}">
                                                @error('8paxvan')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>
                                </div>                                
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
