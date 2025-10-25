<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Exception;
use Illuminate\Support\Facades\Redirect;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Confirmationemail;
use App\Notifications\BookingConfirmationemail;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('search') || $request->has('status')) {
            // Check if status is set
            if ($request->has('status')) {
                // Validate the status to ensure it's either 0 or 1
                $status = in_array($request->status, [0, 1]) ? $request->status : null;
            }
            $allbookinglists = Booking::with('customer:id,first_name,email,phone_no')
                ->when($request->search, function ($query) use ($request) {
                    $query->where(function ($query) use ($request) {
                        $query->WhereHas('customer', function ($query) use ($request) {
                                  $query->where('first_name', 'LIKE', '%' . $request->search . '%');
                              });
                    });
                })
                ->when(isset($status), function ($query) use ($status) {
                    $query->where('status', $status); // Filter by status if provided
                })
                ->orderBy('created_at', 'desc')
                ->paginate(6);
        } else {
            // Default: Show all bookings if no filters are applied
            $allbookinglists = Booking::with('customer:id,first_name,email,phone_no')
                ->orderBy('created_at', 'desc')
                ->paginate(6);
        }
        return view('booking.index', compact('allbookinglists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */

    //  public function store(Request $request)
    //  {       
    //     // dd($request);
    //      try {   
    //          // Step 3: Create the booking
    //          Booking::create($request->all());
 
    //          notify()->success('Payment successful! Booking confirmed.', 'Success');
    //          return redirect()->route('completepage');
 
    //      } catch (\Throwable $e) {
    //          Log::error('Booking creation failed: ' . $e->getMessage());
    //          notify()->error('An error occurred while booking');
    //          return redirect()->route('showcheckout');
    //      }
    //  }
 
     
    
        public function store(StoreBookingRequest $request)
        {         
          
// dd($request);
            try {
                // Step 1: Check if customer_id is missing or 0, then register new customer
                if (!$request->customer_id || $request->customer_id == 0) {
                    $validated = $request->validate([
                        'first_name' => 'required|string',
                        'last_name' => 'required|string',
                        'email' => 'required',                       
                        'phone_no' => 'required',
                    ]);
                   
    
                    // Create the customer
                    $customer = Customer::create([
                        'first_name' => $validated['first_name'],
                        'last_name' => $validated['last_name'],
                        'phone_no' => $validated['phone_no'],
                        'email' => $validated['email'],
                        'password' => Hash::make('123@Abcd'),
                    ]);
    
                    // Login the newly created customer
                    Auth::guard('account')->login($customer);
    
                    // Merge customer ID into the request
                    $request->merge(['customer_id' => $customer->id]);
                }
    
                // Step 2: Normalize pickup_date to Y-m-d format
                if ($request->has('pickup_date')) {
                    try {
                        $pickupDate = \Carbon\Carbon::parse($request->pickup_date)->format('Y-m-d');
                        $request->merge(['pickup_date' => $pickupDate]);
                    } catch (\Exception $e) {
                        Log::error('Invalid pickup_date format: ' . $e->getMessage());
                        notify()->error('Invalid pickup date format.');
                        return redirect()->route('showcheckout');
                    }
                }

               
                if ($request->has('return_pickup_date')) {
                    try {
                        $returnPickupDate = \Carbon\Carbon::parse($request->return_pickup_date)->format('Y-m-d');
                        $request->merge(['return_pickup_date' => $returnPickupDate]);
                    } catch (\Exception $e) {
                        Log::error('Invalid return_pickup_date format: ' . $e->getMessage());
                        notify()->error('Invalid return pickup date format.');
                        return redirect()->route('showcheckout');
                    }
                }

                 if ($request->has('tour_pickup_date')) {
                    try {
                        $returnPickupDate = \Carbon\Carbon::parse($request->tour_pickup_date)->format('Y-m-d');
                        $request->merge(['tour_pickup_date' => $returnPickupDate]);
                    } catch (\Exception $e) {
                        Log::error('Invalid return_pickup_date format: ' . $e->getMessage());
                        notify()->error('Invalid return pickup date format.');
                        return redirect()->route('showcheckout');
                    }
                }
  
                // Step 3: Create the booking
                Booking::create($request->all());
                 $users = [
                    $request->input('email'),// Customer's email (assuming you store it in the booking model)
                    "info@bestdisneytransfer.com"// Admin's email (set in the .env file)
                ];
                Notification::route('mail',$users)->notify(new BookingConfirmationemail($request->all()));
                notify()->success('successful! Booking confirmed.', 'Success');
                return redirect()->route('completepage');
    
            } catch (\Throwable $e) {
                Log::error('Booking creation failed: ' . $e->getMessage());
                notify()->error('An error occurred while booking');
                return redirect()->route('showcheckout');
            }
        }
    
    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking,$id)
    {
        $booking = $booking::editbookingdetailsbyid(Crypt::decryptString($id));           

        return view('booking.edit', compact('booking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookingRequest $request, Booking $booking)
    {
      
        try{
            $data = $request->all();
            $booking = $booking::findOrFail($request->id);
            $booking->update($data);
            notify()->success('Sucessfully Updated booking!');
        }catch(Exception $e){
            notify()->error('Failed to Update booking');
        }
        return Redirect::route('allbooking');
    }

     /**
     * date filter .
     */
    public function datefilter(Booking $booking)
    {
        return view('booking.datefilterbooking');
    }
     /**
     * get fileter date booking details .
     */
    public function  getfilterbookingdate(Request $request, Booking $booking)
    {
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');
       
        
        $filterdata =Booking::getfilterdatedetails($from_date,$to_date);
        
        // // Transform data into the format required by DataTables
        $data =  $filterdata->map(function($booking) {
            // Encrypt ID for the action URLs
            $encryptedId = Crypt::encryptString($booking->id);
            // Create HTML for action buttons
            $buttons = '
             <a href="' . route('editbooking', Crypt::encryptString($booking->id)) . '">
                <i class="fa fa-edit editbtn"></i>
            </a>          
          
            <button class="btn p-0 cancle" onclick="bookingdetailscancle(\'' . Crypt::encryptString($booking->id) . '\')">
                <i class="fas fa-ban canclebtn"></i>
            </button>
            <button class="btn p-0 delete" onclick="bookingdetailsdelete(\'' . Crypt::encryptString($booking->id) . '\')">
                <i class="fa fa-times deletebtn"></i>
            </button>
             
            ';
            $statusBadge = '';
            if ($booking->status == 0) {
                $statusBadge = '<span class="badge badge-danger">Cancel</span>';
            } elseif ($booking->status == 1) {
                $statusBadge = '<span class="badge badge-success">Success</span>';
            }

            return [
              
                $booking->first_name,
                $booking->email,
                $booking->phone_no,
                $statusBadge,
                $buttons

            ];
        });

        // Return as JSON
        return response()->json(['data' => $data]);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }

      /**
     * today registered booking .
     */
    public function todayregisteredbooking()
    {
        $today = Carbon::today()->toDateString();
        $filterdata =Booking::getfiltertodayregisterdbooking($today);      
        return view('booking.todayregisteredbooking',compact('filterdata'));
    }
}
