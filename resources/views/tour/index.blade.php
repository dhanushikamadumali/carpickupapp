@extends('layouts.main.master')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Tour</h3>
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
                                    <form action="{{ route('storetours') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center">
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
                                 <a href="{{route('createtour')}}">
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
                    @php
                        $columns = [
                            'pickup_location', 'tour',
                            '1pax_3h_pr', '1pax_3h_to',
                            '1pax_4h_pr', '1pax_4h_to',
                            '1pax_5h_pr', '1pax_5h_to',
                            '1pax_6h_pr', '1pax_6h_to',
                            '1pax_7h_pr', '1pax_7h_to',
                            '1pax_8h_pr', '1pax_8h_to',
                            '1pax_9h_pr', '1pax_9h_to',
                            '1pax_10h_pr', '1pax_10h_to',
                            '1pax_dh_pr', '1pax_dh_to',
                            '1pax_ow_pr', '1pax_ow_to',
                            '1pax_rw_pr', '1pax_rw_to',
                        ];
                    @endphp
                    <div class="card-body">
                        <div class="table-responsive">
                             <table  class="display table table-striped table-hover">
                                 <thead>
                                    <tr>
                                        @foreach ($columns as $col)
                                            <th style="text-align:center">
                                                {{ Str::ucfirst(str_replace(['1pax_', '_pr', '_to'], ['1 Pax '], $col)) }}
                                            </th>
                                        @endforeach
                                        <th style="text-align:center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tours as $tour)
                                        <tr>
                                            @foreach ($columns as $col)
                                                @php
                                                    // Determine if value is price
                                                    $isPrice = Str::contains($col, ['_pr', '_to']);
                                                @endphp
                                                <td style="text-align:center">
                                                    {{ $isPrice ? '€ ' . ($tour->$col ?? '-') : ($tour->$col ?? '-') }}
                                                </td>
                                            @endforeach
                                            <td style="text-align:center">
                                                <a href="{{ route('edittour', Crypt::encryptString($tour->id)) }}">
                                                    <i class="fa fa-edit" style="color:red"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{$tours->links()}}
                       
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

