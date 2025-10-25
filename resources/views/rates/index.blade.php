@extends('layouts.main.master')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Rate</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Back</a>
                    </li>
                </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                     <div class="card-header">
                        <div class="row g-3">
                            <div class="d-flex flex-wrap align-items-center justify-content-between w-100">
                                <!-- Add New Button on Right Side -->
                                    <form action="{{ route('storerates') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center">
                                        @csrf
                                         <div class="col-10 col-md-6 mb-2">
                                             <input type="file" name="csv_file" id="csv_file" required>
                                         </div>
                                         <div class="col-2 col-md-6 mb-2">
                                            <button type="submit" class="btn page_btn w-100 d-flex align-items-center justify-content-center">
                                                Upload Csv
                                            </button>
                                         </div>
                                    </form>                         
                                 <a href="{{route('createrate')}}">
                                <button
                                    class="btn page_btn"
                               
                                >
                                    <i class="fa fa-plus"></i>
                                    Add Rate
                                </button>
                                </a>
                            </div>
                        </div>                        
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                             <table  class="display table table-striped table-hover">
                                <thead>
                                     <tr>
                                        <th style="text-align:center">pickup from</th>
                                        <th style="text-align:center">destination</th>
                                        <th style="text-align:center">1paxcar</th>
                                           <th style="text-align:center">1paxvan</th>
                                          <th style="text-align:center">2paxcar</th>
                                          <th style="text-align:center">2paxvan</th>
                                          <th style="text-align:center">3paxcar</th>
                                          <th style="text-align:center">3paxvan</th>
                                          <th style="text-align:center">4paxvan</th>
                                          <th style="text-align:center">5paxvan</th>
                                          <th style="text-align:center">6paxvan</th>
                                          <th style="text-align:center">7paxvan</th>
                                         <th style="text-align:center">8paxvan</th>
                                         <th style="text-align:center">action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($rates as $rate)
                                 <tr>
                                    <td style="text-align:center">{{$rate->pickup_from }}</td>
                                    <td style="text-align:center">{{$rate->destination}}</td>
                                    <td style="text-align:center">€ {{ $rate->{'1paxcar'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'1paxvan'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'2paxcar'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'2paxvan'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'3paxcar'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'3paxvan'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'4paxvan'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'5paxvan'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'6paxvan'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'7paxvan'} }}</td>
                                    <td style="text-align:center">€ {{ $rate->{'8paxvan'} }}</td>
                                  
                                   
                                     <td>
                                    <a href="{{ route('editrate',Crypt::encryptString($rate->id))}}">
                                        <i class="fa fa-edit" style="color:red"></i>
                                    </a> 
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                            {{$rates->links()}}
                       
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

