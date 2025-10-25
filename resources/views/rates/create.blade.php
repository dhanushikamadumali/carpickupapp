@extends('layouts.main.master')
    @section('content')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Create Rate</h3>
                    <ul class="breadcrumbs mb-3">
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="{{ URL::previous() }}">Back</a>
                        </li>
                    </ul>
            </div>
            <form action="{{route('storerateform')}}" method="POST" >
                @csrf                 
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                        <label>Pickup Form</label>                                             
                                                  
                                              <select class="form-select dropdown-select shadow-sm" id="pickup_from" name="pickup_from" required autofocus>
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
                                                    <option value="Giverny">Giverny</option>
                                                    <option value="Fontainebleau"> Fontainebleau</option>
                                                    <option value="Loire Valley"> Loire Valley </option>
                                                    <option value="D-Day Normandy">  D-Day Normandy </option>
                                                    <option value="Juno Beach">  Juno Beach </option>
                                                    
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
                                                    <option value="Loire Valley"> Loire Valley </option>
                                                    <option value="D-Day Normandy">  D-Day Normandy </option>
                                                    <option value="Juno Beach">  Juno Beach </option>
                                                   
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
                                        <input id="1paxcar" type="text" class="form-control" name="1paxcar">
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
                                        <input id="1paxvan" type="text" class="form-control" name="1paxvan">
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
                                            <input id="2paxcar" type="text" class="form-control" name="2paxcar">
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
                                            <input id="2paxvan" type="text" class="form-control" name="2paxvan">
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
                                        <input id="3paxcar" type="text" class="form-control" name="3paxcar">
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
                                        <input id="3paxvan" type="text" class="form-control" name="3paxvan">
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
                                            <input id="4paxvan" type="text" class="form-control" name="4paxvan">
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
                                        <input id="5paxvan" type="text" class="form-control" name="5paxvan">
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
                                            <input id="6paxvan" type="text" class="form-control" name="6paxvan">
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
                                        <input id="7paxvan" type="text" class="form-control" name="7paxvan">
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
                                            <input id="8paxvan" type="text" class="form-control" name="8paxvan">
                                                @error('8paxvan')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>
                                </div>  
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
