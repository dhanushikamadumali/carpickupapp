<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rate;
use App\Models\Vehicle;
use App\Http\Requests\StoreCustomerRequest;
use App\Models\Customer;
use App\Models\Booking;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Exception;
use Illuminate\Support\Facades\Session;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use App\Models\AcoountPasswordResetToken;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Str;
use App\Mail\ResetPasswordMail;
use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use App\Http\Middleware\CompanySettings;
use App\Models\Ratesone;
use App\Notifications\sendmail;
use Illuminate\Support\Facades\Notification;
use App\Models\SendEmail;
use App\Models\Roundrate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Notifications\Contactemail;
use App\Notifications\Customercontactconfirm;
use App\Models\Tours;

class WebController extends Controller
{
    public function __construct(){
        $this->middleware(CompanySettings::class);       
    }
    public function index()
    {       
        return view('web.index');
    }

     // customer login view
     public function showlogin(){
        return view('web.login');
    }

    // customer store login
    public function authenticate(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('account')->attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->intended(route('/'));
            // return property_exists($this, 'redirectTo') ? $this->redirectTo : session('pre-url');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // customer register view
    public function showregister(){
        return view('web.register');
    }

    // insert customer
    public function storeregister(StoreCustomerRequest $request){
        $validatedData = $request->all();
        $account = Customer::create([
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'phone_no' => $validatedData['phone_no'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);
        Auth::guard('account')->login($account);
        notify()->success('Register successfully.', 'Success');
        return Redirect::route('showlogin');
        // return redirect()->route('customer.dashboard');
    }
    public function accountLogout(Request $request)
    {
         // Log out the user using the 'account' guard
         Auth::guard('account')->logout();  // <-- Correct way to access the guard
         // Invalidate the session
         $request->session()->invalidate();
         // Regenerate the session token to prevent session fixation attacks
         $request->session()->regenerateToken();
         // Redirect to the login page (or any other page you prefer)
         return redirect('/account/login')->with('success', 'You have been logged out.');

    }

    public function storecheckout(Request $request){         
     
        try {
            $validatedData = $request->validate([
                'pickup_from'    => 'required|string',
                'destination'    => 'required|string',
                'pick_up_date'   => 'required|date',
                'pickup_time'    => 'required',
                'adultcount'     => '',
                'childcount'     => '',
                'rate'           => ''
            ]);

            $pickupDate = Carbon::parse($validatedData['pick_up_date'])->format('Y-m-d');

            session()->put('pickup_from', $validatedData['pickup_from']);
            session()->put('destination', $validatedData['destination']);
            session()->put('pick_up_date', $pickupDate);
            session()->put('pickup_time', $validatedData['pickup_time']);
            session()->put('adultcount', $validatedData['adultcount']);
            session()->put('childcount', $validatedData['childcount']);
            session()->put('rate', $validatedData['rate']);

            return Redirect::route('showcheckout');

        } catch (ValidationException $e) {
            return redirect()->back()
                             ->withErrors($e->validator)
                             ->withInput();
        } catch (\Exception $e) {
            // Any other exception
            return redirect()->back()
                             ->with('error', 'Something went wrong: ' . $e->getMessage())
                             ->withInput();
        }
    }

    public function showcheckout(Request $request){

          $parkingFrom = Session::get('pickup_from');
        $destination = Session::get('destination');
        $pickUpDate = Session::get('pick_up_date');
        $pickUpTime = Session::get('pickup_time');

        $adultCount = Session::get('adultcount');
        $childCount = Session::get('childcount');

        $rate = Session::get('rate');

        $totalPassengers = $adultCount + $childCount;
        $rate  =  Session::get('rate');  
        if (empty($rate)) {
            $rate = $request->input('price', 0);
        }   
        // Initialize variables
         $cusid = null;
         $cusfname = null;
         $cuslname = null;
         $cusemail = null;
         $cusphoneno = null;

         // Check if the customer is logged in
         if (Auth::guard('account')->check()) {
             $customer = Auth::guard('account')->user();
             $cusid = $customer->id;
             $cusfname = $customer->first_name;
             $cuslname = $customer->last_name;
             $cusemail = $customer->email;
             $cusphoneno = $customer->phone_no;

             // Store in session
             Session::put('cusid', $cusid);
             Session::put('cusfirstname', $cusfname);
             Session::put('cuslastname', $cuslname);
             Session::put('cusemail', $cusemail);
             Session::put('cusphoneno', $cusphoneno);
         } elseif (Session::has('cusid')) {
             // Retrieve existing session data
             $cusid = Session::get('cusid');
             $cusfname = Session::get('cusfirstname');
             $cuslname = Session::get('cuslastname');
             $cusemail = Session::get('cusemail');
             $cusphoneno = Session::get('cusphoneno');
         }
        return view('web.checkout',compact('parkingFrom','destination','pickUpDate','pickUpTime','adultCount','childCount','rate','cusfname','cuslname','cusemail','cusphoneno','cusid'));
    }

      public function showcheckoutratelist(Request $request){
       
          // Values from the URL query parameters
        $parkingFrom = $request->input('pickup');
        $destination = $request->input('destination');
        $adultCount = $request->input('adultcount', 1); // default to 1 if not provided
        $rate = $request->input('price', 0); // default to 0 if not provided

         // Save to session if needed
        Session::put('pickup_from', $parkingFrom);
        Session::put('destination', $destination);
        Session::put('adultcount', $adultCount);
        Session::put('rate', $rate);
        $totalPassengers = $adultCount;
      
        if (empty($rate)) {
            $rate = $request->input('price', 0);
        }        

         // Initialize variables
         $cusid = null;
         $cusfname = null;
         $cuslname = null;
         $cusemail = null;
         $cusphoneno = null;

         // Check if the customer is logged in
         if (Auth::guard('account')->check()) {
             $customer = Auth::guard('account')->user();
             $cusid = $customer->id;
             $cusfname = $customer->first_name;
             $cuslname = $customer->last_name;
             $cusemail = $customer->email;
             $cusphoneno = $customer->phone_no;

             // Store in session
             Session::put('cusid', $cusid);
             Session::put('cusfirstname', $cusfname);
             Session::put('cuslastname', $cuslname);
             Session::put('cusemail', $cusemail);
             Session::put('cusphoneno', $cusphoneno);
         } elseif (Session::has('cusid')) {
             // Retrieve existing session data
             $cusid = Session::get('cusid');
             $cusfname = Session::get('cusfirstname');
             $cuslname = Session::get('cuslastname');
             $cusemail = Session::get('cusemail');
             $cusphoneno = Session::get('cusphoneno');
         }
        return view('web.checkoutratelist',compact('parkingFrom','destination','adultCount','rate','cusfname','cuslname','cusemail','cusphoneno','cusid'));
    }

    public function viewrates()
    {
        $groupedRates = Ratesone::all()->groupBy('pickup_from');
       
        $groupedRoundRates = Roundrate::all()->groupBy('pickup_from');
        return view('web.rate', compact('groupedRates','groupedRoundRates'));
    }
   

    public function getRate(Request $request)
    {
        $pickup = $request->query('pickup');
        $destination = $request->query('destination');

        // Search rates table for matching pickup_from and destination
        $rate = Ratesone::where('pickup_from', $pickup)
                    ->where('destination', $destination)
                    ->first();

        if ($rate) {
            return response()->json([
                'success' => true,
                'rate' => $rate->{'1pax'} ?? 'Not set'
            ]);
        } else {
            return response()->json([
                'success' => false
            ]);
        }
    }

   

    //show resetpassword page
    public function resetpassword(){
        return view('web.resetpassword');
    }

    public function sendresetpassword(Request $request){

        $request->validate([
            'email' => 'required|email|exists:customer,email'
        ]);
        $token = Str::random(60);

        AcoountPasswordResetToken::updateOrCreate(
            [
                'email' => $request->email
            ],
            [
                'email' => $request->email,
                'token' => $token,
            ]
        );

        Mail::to($request->email)->send(new ResetPasswordMail($token));
        notify()->success('Check your mail,We have emailed your password reset link.', 'Success');
        return Redirect::route('resetpassword');
    }
    //show validatereset password
    public function validateresetpassword(Request $request,$token){
       $oldtoken  =  AcoountPasswordResetToken::where('token',$token)->first();
       $oldtoken = $oldtoken->token;
       if(!$token){

            notify()->error('Email is invalid', 'Erorr');
            return Redirect::route('showlogin');
       }
        return view('web.validateresetpassword',compact('token'));
    }

    public function sendvalidateresetpassword(Request $request){

        $validatedData = $request->validate([
            'password' =>'required|confirmed|min:8'
        ]);

        $token =  AcoountPasswordResetToken::where('token',$request->token)->first();

        if(!$token){
            notify()->error('Token is invallid', 'Erorr');
            return Redirect::route('showlogin');
        }
        $customer = Customer::where('email',$token->email)->first();

        if(!$customer){
            notify()->error('Email is invalid', 'Erorr');
            return Redirect::route('showlogin');
        }

        $customer->update([
            'password' => Hash::make($request->password)
        ]);

        $token->delete();
        notify()->success('Password Reset Scuccessfully', 'Success');
        return Redirect::route('showlogin');

    }

     //show complete page
     public function completepage(){
        return view('web.completed');
    }
    public function booknow(Request $request){
        $parkingFrom =  Session::get('pickup_from');
        $destination =  Session::get('destination');
        $pickUpDate  =  Session::get('pick_up_date');
        $pickUpTime  =  Session::get('pickup_time');     
        $adultCount = Session::get('adultcount', 1);
        $childCount = Session::get('childcount', 0);
        $totalPassengers = $adultCount + $childCount;

        $rate  =  Session::get('rate');  
        if (empty($rate)) {
            $rate = $request->input('price', 0);
        }   
        $vehicles = Vehicle::all();
    
        $selectedVehicle = Vehicle::where('max_passenger', '>=', $totalPassengers)
                            ->orderBy('max_passenger', 'asc')
                            ->first();

         // Initialize variables
         $cusid = null;
         $cusfname = null;
         $cuslname = null;
         $cusemail = null;
         $cusphoneno = null;

         // Check if the customer is logged in
         if (Auth::guard('account')->check()) {
             $customer = Auth::guard('account')->user();
             $cusid = $customer->id;
             $cusfname = $customer->first_name;
             $cuslname = $customer->last_name;
             $cusemail = $customer->email;
             $cusphoneno = $customer->phone_no;

             // Store in session
             Session::put('cusid', $cusid);
             Session::put('cusfirstname', $cusfname);
             Session::put('cuslastname', $cuslname);
             Session::put('cusemail', $cusemail);
             Session::put('cusphoneno', $cusphoneno);
         } elseif (Session::has('cusid')) {
             // Retrieve existing session data
             $cusid = Session::get('cusid');
             $cusfname = Session::get('cusfirstname');
             $cuslname = Session::get('cuslastname');
             $cusemail = Session::get('cusemail');
             $cusphoneno = Session::get('cusphoneno');
         }
        return view('web.booknow',compact('parkingFrom','destination','pickUpDate','pickUpTime','adultCount','childCount','rate','vehicles','selectedVehicle','cusfname','cuslname','cusemail','cusphoneno','cusid'));
    }


     //show contact us page
     public function contactus(){

        return view('web.contact');
    }
    // show about us
    public function aboutus(){

        return view('web.aboutus');
    }
     // show about us
     public function destinations(){

        return view('web.destinations');
    }

    // show terms and condition page
    public function termsandcondition(){
        return view('web.termsandcondition');
    }
    //show privacypolicy page
    public function privacypolicy(){
        return view('web.privacypolice');
    }

    public function getRateone(Request $request)
    {
       
        $pickup = $request->query('pickup');
        $destination = $request->query('destination');
        $totalCount = (int) $request->query('total_count', 1); // default to 1



        $rate = Ratesone::where('pickup_from', $pickup)
                        ->where('destination', $destination)
                        ->first();
  

        if (!$rate) {
            return response()->json([
                'success' => false,
                'message' => 'Rate not found'
            ]);
        }

        // Define rate keys based on totalCount
        switch ($totalCount) {
            case 0:
             $rateValue = $rate->{'1paxcar'} ?? null;
            break;
           
            case 1:
                $rateValue = $rate->{'1paxcar'} ?? null;
                break;
            case 2:
                $rateValue = $rate->{'2paxcar'} ?? null;
                break;
            case 3:
                $rateValue = $rate->{'3paxcar'} ?? null;
                break;
            case 4:
                $rateValue = $rate->{'4paxvan'} ?? null;
                break;
            case 5:
                $rateValue = $rate->{'5paxvan'} ?? null;
                break;
            case 6:
                $rateValue = $rate->{'6paxvan'} ?? null;
                break;
            case 7:
                $rateValue = $rate->{'7paxvan'} ?? null;
                break;
             case 8:
            $rateValue = $rate->{'8paxvan'} ?? null;
            break;
             
             case 9:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'1paxcar'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
             case 10:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'2paxcar'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
              case 11:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'3paxcar'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
             case 12:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'4paxvan'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
             case 13:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'5paxvan'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
             case 14:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'6paxvan'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
             case 15:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'7paxvan'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
             case 16:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'8paxvan'} ?? null;
            $rateValue = $rate1 + $rate2;
            break;
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported pax count'
                ]);
        }

        return response()->json([
            'success' => true,
            'rate' => $rateValue !== null ? $rateValue : 'Not set'
        ]);
    }

    public function getRatePageLoad(Request $request)
    {
        $pickup = $request->query('pickup');
        $destination = $request->query('destination');
        $totalCount = (int) $request->query('total_count', 1); // default to 1

        $rate = Ratesone::where('pickup_from', $pickup)
                        ->where('destination', $destination)
                        ->first();

        if (!$rate) {
            return response()->json([
                'success' => false,
                'message' => 'Rate not found'
            ]);
        }

        $rateValueCar = null;
        $rateValueVan = null;

        switch ($totalCount) {
            case 0:
            case 1:
                $rateValueCar = $rate->{'1paxcar'} ?? null;
                $rateValueVan = $rate->{'1paxvan'} ?? null;
                break;
            case 2:
                $rateValueCar = $rate->{'2paxcar'} ?? null;
                $rateValueVan = $rate->{'2paxvan'} ?? null;
                break;
            case 3:
                $rateValueCar = $rate->{'3paxcar'} ?? null;
                $rateValueVan = $rate->{'3paxvan'} ?? null;
                break;
            case 4:
                $rateValueVan = $rate->{'4paxvan'} ?? null;
                break;
            case 5:
                $rateValueVan = $rate->{'5paxvan'} ?? null;
                break;
            case 6:
                $rateValueVan = $rate->{'6paxvan'} ?? null;
                break;
            case 7:
                $rateValueVan = $rate->{'7paxvan'} ?? null;
                break;
            case 8:
                $rateValueVan = $rate->{'8paxvan'} ?? null;
                break;
            case 9:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'1paxcar'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 10:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'2paxcar'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
              case 11:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'3paxcar'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 12:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'4paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 13:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'5paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 14:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'6paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 15:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'7paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 16:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'8paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
           
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported pax count'
                ]);
        }

        // Fallback for car rate (when not defined for 4 to 8 pax)
        if (in_array($totalCount, [4, 5, 6, 7, 8,9,10,11,12,13,14,15,16]) && $rateValueCar === null) {
            $rateValueCar = $rate->{'3paxcar'} ?? $rate->{'2paxcar'} ?? $rate->{'1paxcar'} ?? null;
        }

        return response()->json([
            'success' => true,
            'ratecar' => $rateValueCar !== null ? $rateValueCar : 'Not available',
            'ratevan' => $rateValueVan !== null ? $rateValueVan : 'Not available'
        ]);
    }

    public function getRoundTripRatePageLoad(Request $request)
    {
     
        $pickup = $request->query('pickup');
        $destination = $request->query('destination');
        $totalCount = (int) $request->query('total_count', 1); // default to 1

        $rate = Roundrate::where('pickup_from', $pickup)
                        ->where('destination', $destination)
                        ->first();
                       

        if (!$rate) {
            return response()->json([
                'success' => false,
                'message' => 'Round trip rate not found'
            ]);
        }

        $rateValueCar = null;
        $rateValueVan = null;

        switch ($totalCount) {
            case 0:
            case 1:
                $rateValueCar = $rate->{'1paxcar'} ?? null;
                $rateValueVan = $rate->{'1paxvan'} ?? null;
                break;
            case 2:
                $rateValueCar = $rate->{'2paxcar'} ?? null;
                $rateValueVan = $rate->{'2paxvan'} ?? null;
              
                break;
            case 3:
                $rateValueCar = $rate->{'3paxcar'} ?? null;
                $rateValueVan = $rate->{'3paxvan'} ?? null;
                break;
            case 4:
                $rateValueVan = $rate->{'4paxvan'} ?? null;
                break;
            case 5:
                $rateValueVan = $rate->{'5paxvan'} ?? null;
                break;
            case 6:
                $rateValueVan = $rate->{'6paxvan'} ?? null;
                break;
            case 7:
                $rateValueVan = $rate->{'7paxvan'} ?? null;
                break;
            case 8:
                $rateValueVan = $rate->{'8paxvan'} ?? null;
                break;
            case 9:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'1paxcar'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 10:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'2paxcar'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
              case 11:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'3paxcar'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 12:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'4paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 13:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'5paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 14:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'6paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 15:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'7paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
             case 16:
            $rate1 = $rate->{'8paxvan'} ?? null;
             $rate2 = $rate->{'8paxvan'} ?? null;
            $rateValueVan = $rate1 + $rate2;
            break;
           
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported pax count'
                ]);
        }

        // Fallback for car rate (when not defined for 4 to 8 pax)
        if (in_array($totalCount, [4, 5, 6, 7, 8,9,10,11,12,13,14,15,16]) && $rateValueCar === null) {
            $rateValueCar = $rate->{'3paxcar'} ?? $rate->{'2paxcar'} ?? $rate->{'1paxcar'} ?? null;
        }

        return response()->json([
            'success' => true,
            'ratecar' => $rateValueCar !== null ? $rateValueCar : 'Not available',
            'ratevan' => $rateValueVan !== null ? $rateValueVan : 'Not available'
        ]);
    }

    //show complete page
     public function booknowpage(){
        return view('web.booknowpage');
    }

      public function store(Request $request)
    {
 
        try{            
            Notification::route('mail',  'info@bestdisneytransfer.com')->notify(new Contactemail($request->all()));
            Notification::route('mail',  $request->input('email'))->notify(new Customercontactconfirm($request->all()));

            notify()->success('Successfully insert Contact!','Success!',[
                'position' => 'bottom-right'
            ]);
        }catch(Exception $e){
            notify()->error('Failed to insert contact.', 'Error', [
                'position' => 'top-right' // Change this to your desired position
            ]);

        }
        return back();
    }



    // tour rate

    public function getTourRate(Request $request)
    {
 
        $pickup = $request->query('pickup_location');
        $destination = $request->query('tourdrop_location');
        $totalPassenger = (int) $request->query('total_passenger', 1); 
        $hours = $request->query('hour'); // Example: "3h", "4h"

        $tour = Tours::where('pickup_location', $pickup)
                     ->where('tour', $destination)
                     ->first();               

        if (!$tour) {
            return response()->json([
                'success' => false,
                'message' => 'Tour rate not found',
            ]);
        }
        
        $normalizedDestination = strtolower(trim($destination));
        $montSaintMichel = 'mont saint-michel';
        $otherDayHourDestinations = [
            'd-day normandy',
            'juno beach',
            'loire valley',
            'reims champagne',
            'burgundy wine tasting tour',
        ];
        $only3hchartres = ['chartres', 'thoiry zoo'];
        $only3hgiverny = 'giverny';
        $only3hgvauxlevicomte = 'vaux le vicomte';
        $oneway = ['chantilly', 'fontainebleau'];
        $onewayparcasterix = 'parc asterix';
        $onewayvallevillageshopping = 'valle village shopping';
        $roundway = ['chantilly', 'fontainebleau'];
        $roundwayparcasterixvalley = ['parc asterix', 'valle village shopping'];

        // 💡 day_hour destinations
        if ($hours === 'day_hour' && ($normalizedDestination === $montSaintMichel || in_array($normalizedDestination, $otherDayHourDestinations))) {
            $pickupRateCol = "1pax_dh_pr";
            $tourRateCol = "1pax_dh_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($normalizedDestination === $montSaintMichel) {
                if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                    $pickupRate += 20;
                    $tourRate += 100;
                } elseif ($totalPassenger == 8) {
                    $pickupRate += 30;
                    $tourRate += 100;
                }
            } else {
                if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                    $pickupRate += 20;
                    $tourRate += 40;
                } elseif ($totalPassenger == 8) {
                    $pickupRate += 30;
                    $tourRate += 40;
                }
            }
        }

        // 💡 3h special destinations
        elseif ($hours === '3h' && in_array($normalizedDestination, $only3hchartres)) {
            $pickupRateCol = "1pax_3h_pr";
            $tourRateCol = "1pax_3h_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 20;
                $tourRate += 50;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 50;
            }
        }
        elseif ($hours === '3h' && $normalizedDestination === $only3hgvauxlevicomte) {
            $pickupRateCol = "1pax_3h_pr";
            $tourRateCol = "1pax_3h_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 20;
                $tourRate += 40;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 40;
            }
        }
        elseif ($hours === '3h' && $normalizedDestination === $only3hgiverny) {
            $pickupRateCol = "1pax_3h_pr";
            $tourRateCol = "1pax_3h_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 20;
                $tourRate += 55;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 55;
            }
        }

        // 💡 one way logic
        elseif ($hours === 'one_way' && in_array($normalizedDestination, $oneway)) {
            $pickupRateCol = "1pax_ow_pr";
            $tourRateCol = "1pax_ow_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 20;
                $tourRate += 20;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 20;
            }
        }
        elseif ($hours === 'one_way' && $normalizedDestination === $onewayparcasterix) {
            $pickupRateCol = "1pax_ow_pr";
            $tourRateCol = "1pax_ow_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 20;
                $tourRate += 5;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 5;
            }
        }
        elseif ($hours === 'one_way' && $normalizedDestination === $onewayvallevillageshopping) {
            $pickupRateCol = "1pax_ow_pr";
            $tourRateCol = "1pax_ow_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 20;
                $tourRate += 25;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 25;
            }
        }

        // 💡 round trip logic
        elseif ($hours === 'round_trip' && in_array($normalizedDestination, $roundway)) {
            $pickupRateCol = "1pax_rw_pr";
            $tourRateCol = "1pax_rw_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 40;
                $tourRate += 20;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 40;
            }
        }
        elseif ($hours === 'round_trip' && in_array($normalizedDestination, $roundwayparcasterixvalley)) {
            $pickupRateCol = "1pax_rw_pr";
            $tourRateCol = "1pax_rw_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 7) {
                $pickupRate += 20;
                $tourRate += 30;
            } elseif ($totalPassenger == 8) {
                $pickupRate += 30;
                $tourRate += 30;
            }
        }

        // 💡 default hour logic
        else {
            $pickupRateCol = "1pax_{$hours}_pr";
            $tourRateCol = "1pax_{$hours}_to";
            $pickupRate = (float) $tour->$pickupRateCol;
            $tourRate = (float) $tour->$tourRateCol;

            if ($totalPassenger >= 5 && $totalPassenger <= 8) {
                $pickupIncrements = [
                    '3h'  => 20,
                    '4h'  => 20,
                    '5h'  => 25,
                    '6h'  => 30,
                    '7h'  => 35,
                    '8h'  => 160,
                    '9h'  => 45,
                    '10h' => 50,
                ];

                $pickupAdd = $pickupIncrements[$hours] ?? 0;
                $tourAdd = 20;

                $pickupRate += $pickupAdd;
                $tourRate += $tourAdd;
            }
        }


        return response()->json([
            'success' => true,
            'pickup_rate' => $pickupRate,
            'tour_rate' => $tourRate,
            'pickup'=> $pickup,
            'destination' => $destination,
            'totalPassenger'=> $totalPassenger,
            'hours'=> $hours,
        ]);
    }



}
