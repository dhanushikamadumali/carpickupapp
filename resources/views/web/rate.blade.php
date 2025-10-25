@extends('layouts.web.master')
@section('content')

<main>
    <!-- Tour details -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient">
        <div class="container">
            <!-- Tour Tab -->
            <ul class="nav tab-menu tour-nav shadow-sm mb-4" id="tour-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button style="font-size:12px" class="nav-link active" id="overview-tab" data-bs-toggle="pill" data-bs-target="#overview" type="button" role="tab" aria-controls="overview" aria-selected="true">
                        One Way
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button style="font-size:12px" class="nav-link" id="photos-tab" data-bs-toggle="pill" data-bs-target="#photos" type="button" role="tab" aria-controls="photos" aria-selected="false">
                        Round trip
                    </button>
                </li>
               
               
            </ul>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab" tabindex="0">
                    @foreach ($groupedRates as $pickup => $rates)
                        <div class="card border-0 p-xl-3 shadow-sm mb-4" data-aos="fade">
                            <div class="card-body">                            
                                <h3 class="h4">FROM {{ strtoupper($pickup) }} ONE WAY TRIP RATES</h3>

                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="text-center">
                                            <tr class="table-light">
                                                <th scope="col"><strong>Pickup From</strong></th>
                                                <th scope="col"><strong>Destination</strong></th>
                                                   <th scope="col"><strong>1paxcar</strong></th>                                                
                                                  <th scope="col"><strong>2paxcar</strong></th>                                               
                                                  <th scope="col"><strong>3paxcar</strong></th>                                               
                                                  <th scope="col"><strong>4paxvan</strong></th>
                                                  <th scope="col"><strong>5paxvan</strong></th>
                                                  <th scope="col"><strong>6paxvan</strong></th>
                                                  <th scope="col"><strong>7paxvan</strong></th>
                                                 <th scope="col"><strong>8paxvan</strong></th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($rates as $rate)
                                                <tr>
                                                    <td class="text-center">{{ $rate->pickup_from }}</td>
                                                    <td class="text-center">{{ $rate->destination }}</td>
                                                    @php
                                                        $columns = ['1paxcar', '2paxcar', '3paxcar', '4paxvan', '5paxvan', '6paxvan', '7paxvan', '8paxvan'];
                                                    @endphp

                                                    @foreach ($columns as $key)
                                                        @php
                                                            $adultCount = (int) preg_replace('/\D/', '', $key); // Extract number
                                                            $price = preg_replace('/[^\d.]/', '', $rate->{$key}); // Clean price
                                                        @endphp

                                                        <td class="rate-td">
                                                            <div class="price-container">
                                                                <a href="{{ route('showcheckoutratelist', [
                                                                    'pickup' => $rate->pickup_from,
                                                                    'destination' => $rate->destination,
                                                                    'adultcount' => $adultCount,
                                                                    'price' => $price
                                                                ]) }}" class="price-link">
                                                                    € {{ $rate->{$key} }}
                                                                </a>
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                   


                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="tab-pane fade" id="photos" role="tabpanel" aria-labelledby="photos-tab" tabindex="0">
                     @foreach ($groupedRoundRates as $pickup => $rates)
                        <div class="card border-0 p-xl-3 shadow-sm mb-4" data-aos="fade">
                            <div class="card-body">                            
                                <h3 class="h4">FROM {{ strtoupper($pickup) }} ROUND  TRIP RATES</h3>
                                 <div class="table-responsive">
                                    <table class="table">
                                        <thead class="text-center">
                                            <tr class="table-light">
                                                <th scope="col"><strong>Pickup From</strong></th>
                                                <th scope="col"><strong>Destination</strong></th>
                                                   <th scope="col"><strong>1paxcar</strong></th>                                                
                                                  <th scope="col"><strong>2paxcar</strong></th>                                               
                                                  <th scope="col"><strong>3paxcar</strong></th>                                               
                                                  <th scope="col"><strong>4paxvan</strong></th>
                                                  <th scope="col"><strong>5paxvan</strong></th>
                                                  <th scope="col"><strong>6paxvan</strong></th>
                                                  <th scope="col"><strong>7paxvan</strong></th>
                                                 <th scope="col"><strong>8paxvan</strong></th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($rates as $rate)
                                                <tr>
                                                    <td class="text-center">{{ $rate->pickup_from }}</td>
                                                    <td class="text-center">{{ $rate->destination }}</td>
                                                   
                                                     @php
                                                        $columns = ['1paxcar', '2paxcar', '3paxcar', '4paxvan', '5paxvan', '6paxvan', '7paxvan', '8paxvan'];
                                                    @endphp

                                                    @foreach ($columns as $key)
                                                        @php
                                                            $adultCount = (int) preg_replace('/\D/', '', $key); // Extract number
                                                            $price = preg_replace('/[^\d.]/', '', $rate->{$key}); // Clean price
                                                        @endphp

                                                        <td class="rate-td">
                                                            <div class="price-container">
                                                                <a href="{{ route('showcheckoutratelist', [
                                                                    'pickup' => $rate->pickup_from,
                                                                    'destination' => $rate->destination,
                                                                    'adultcount' => $adultCount,
                                                                    'price' => $price
                                                                ]) }}" class="price-link">
                                                                    € {{ $rate->{$key} }}
                                                                </a>
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                   


                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
              
            </div>
            <!-- Tour Tab -->
        </div>
    </section>
    <!-- /Tour details -->


   
</main>
<!-- /Main -->
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.price-link').forEach(function(link) {
            link.addEventListener('click', function() {
                // Remove 'clicked' class from all tds
                document.querySelectorAll('.rate-td').forEach(function(td) {
                    td.classList.remove('clicked');
                });

                // Add 'clicked' class to the parent td
                const td = this.closest('.rate-td');
                if (td) {
                    td.classList.add('clicked');
                }
            });
        });
    });
</script>