@extends('layouts.main.master')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Current Month Report</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                         <a href="{{ URL::previous() }}">Back</a>
                    </li>
                </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                         <a href="{{asset('admin/currentmonthpdf')}}">
                            <button class="btn page_btn" >
                                    PDF
                            </button>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover">
                            <thead>
                            <tr>  
                                <th>Customer Name</th>
                                <th>Pickup Location</th>
                                <th>Drop Location</th>
                                <th>Email</th>
                                <th>Phone no</th>
                            </tr>
                            </thead>
                            <tbody>
                              @foreach ($currentmonthbookinglists as $currentmonthbookinglist)
                            <tr>
                             
                                <td>{{$currentmonthbookinglist->first_name}} {{$currentmonthbookinglist->last_name}}</td>
                                 <td>{{$currentmonthbookinglist->pickup_location}}</td>
                                 <td>{{$currentmonthbookinglist->drop_location}}</td>
                                 <td>{{$currentmonthbookinglist->email}}</td>
                                <td>{{$currentmonthbookinglist->phone_no}}</td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

