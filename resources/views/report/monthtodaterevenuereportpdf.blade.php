
<!DOCTYPE html>
<html>
<head>
    <title>Month to Date Revenue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>
<style>
    .table {
        border: 1px solid black;
        border-collapse: collapse;
    }
    .table th, .table td {
        border: 1px solid black;
        padding: 8px;
    }
</style>
<body>
    <h1>Month to Date Revenue</h1>
    <p>Month : {{ $month }}</p>
    <br/>
    <br/>
    <table class="table table-bordered">
        <thead>
            <tr>              
                <th>CNAME</th>
                  <th>PLOCATION</th>
                <th>DLOCATION</th>
                
                <th>PHONE NO</th>
                <th>P DATE</th>
                <th>PRICE</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>               
                <td>{{ $booking->first_name }}</td>
                 <td>{{ $booking->pickup_location }}</td>
                <td>{{ $booking->drop_location }}</td>
                
                <td>{{ $booking->phone_no}}</td>
                <td>{{ $booking->pickup_date}}</td>
                <td>{{$booking->total_rate}}</td>
            </tr>
            @endforeach
             <tfoot>
                  <tr>
                    <td colspan="5" style="font-weight: bold;text-align:center">Month to date revenue</td>
                    <td style="font-weight: bold">€ {{$allrevenue}}</td>
                  </tr>
            </tfoot>
        </tbody>
    </table>


</body>
</html>
