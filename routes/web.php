<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\RateController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\CompanySettings;
use App\Http\Controllers\WebController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoundrateController;
use App\Http\Controllers\RatesoneController;
use App\Http\Controllers\ToursController;

// web
Route::get('/',[WebController::class,'index'])->name('/');
Route::post('/submitcheckout',[WebController::class,'storecheckout'])->name('submitcheckout');
Route::get('/showcheckout',[WebController::class,'showcheckout'])->name('showcheckout');
Route::get('/showcheckoutratelist',[WebController::class,'showcheckoutratelist'])->name('showcheckoutratelist');
Route::get('/booknowpage',[WebController::class,'booknowpage'])->name('booknowpage');
Route::post('/submitbooking',[BookingController::class,'store'])->name('submitbooking');
Route::get('/viewrates',[WebController::class,'viewrates'])->name('viewrates');

Route::get('/get-rate', [WebController::class, 'getRateone'])->name('get-rate');
Route::get('/get-rate-upload', [WebController::class, 'getRatePageLoad'])->name('get-rate-upload');
Route::get('/get-roundtrip-rate', [WebController::class, 'getRoundTripRatePageLoad'])->name('get-roundtrip-rate');

Route::get('/get-tour-rate', [WebController::class, 'getTourRate'])->name('get-tour-rate');

 Route::get('/booknow', [WebController::class, 'booknow'])->name('booknow');

Route::get('/aboutus', [WebController::class, 'aboutus'])->name('aboutus');

Route::get('/contactus', [WebController::class, 'contactus'])->name('contactus');
 Route::get('/destinations', [WebController::class, 'destinations'])->name('destinations');
   
Route::get('/privacypolicy', [WebController::class, 'privacypolicy'])->name('privacypolicy');
Route::get('/termsandcondition', [WebController::class, 'termsandcondition'])->name('termsandcondition');
//  Route::post('/storecontactus', [WebController::class, 'store'])->name('storecontactus');

Route::prefix('account')->group(function () {
    Route::get('/login', [WebController::class, 'showlogin'])->name('showlogin');
    Route::post('/login', [WebController::class, 'authenticate'])->name('authenticate');

    Route::get('/resetpassword', [App\Http\Controllers\WebController::class, 'resetpassword'])->name('resetpassword');
    Route::post('/sendresetpassword', [App\Http\Controllers\WebController::class, 'sendresetpassword'])->name('sendresetpassword');

    Route::get('/validateresetpassword/{token}', [WebController::class, 'validateresetpassword'])->name('validateresetpassword');
    Route::post('/sendvalidateresetpassword', [WebController::class, 'sendvalidateresetpassword'])->name('sendvalidateresetpassword');

    Route::get('/register', [WebController::class, 'showregister'])->name('showregister');
    Route::post('/storeregister', [WebController::class, 'storeregister'])->name('storeregister');

    Route::post('/accountLogout', [WebController::class, 'accountLogout'])->name('account.logout');
    Route::get('/completepage', [WebController::class, 'completepage'])->name('completepage');

   
    Route::post('/contactdetails', [WebController::class, 'store'])->name('contactdetails'); 
});







// Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

 Route::prefix('admin')->group(function(){
    Route::get('/login', function () {
        return view('auth.login');
    });
     Route::middleware([RoleMiddleware::class .':admin,driver'])->group(function () {
      //admin
      Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

       Route::get('/getmontlybooking',[DashboardController::class,'getmontlybooking'])->name('getmontlybooking');
      Route::get('/gettodayincomebooking',[DashboardController::class,'gettodayincomebooking'])->name('gettodayincomebooking');
      Route::get('/getcurrentmonthrevenue',[DashboardController::class,'getcurrentmonthrevenue'])->name('getcurrentmonthrevenue');
      Route::get('/gettodayincomerevenue',[DashboardController::class,'gettodayincomerevenue'])->name('gettodayincomerevenue');

      Route::get('/rate',[RatesoneController::class,'index'])->name('rate');
      Route::post('/storerates',[RatesoneController::class,'store'])->name('storerates');

      Route::get('/createrate',[RatesoneController::class,'viewcreateform'])->name('createrate');
      Route::post('/storerateform',[RatesoneController::class,'create'])->name('storerateform');

      Route::get('/editrate/{id}',[RatesoneController::class,'edit'])->name('editrate');
      Route::put('/updaterate',[RatesoneController::class,'update'])->name('updaterate');

    //   round trip
      Route::get('/roundrate',[RoundrateController::class,'index'])->name('roundrate');
      Route::post('/roundstorerates',[RoundrateController::class,'store'])->name('roundstorerates');

      Route::get('/roundcreaterate',[RoundrateController::class,'viewcreateform'])->name('roundcreaterate');
      Route::post('/roundstorerateform',[RoundrateController::class,'create'])->name('roundstorerateform');

      Route::get('/roundeditrate/{id}',[RoundrateController::class,'edit'])->name('roundeditrate');
      Route::put('/roundupdaterate',[RoundrateController::class,'update'])->name('roundupdaterate');

    //  tour

      Route::get('/tour',[ToursController::class,'index'])->name('tour');
      Route::post('/storetours',[ToursController::class,'store'])->name('storetours');

      Route::get('/createtour',[ToursController::class,'viewcreateform'])->name('createtour');
      Route::post('/storetourform',[ToursController::class,'create'])->name('storetourform');

      Route::get('/edittour/{id}',[ToursController::class,'edit'])->name('edittour');
      Route::put('/edittours',[ToursController::class,'update'])->name('edittours');


     
      Route::get('/allbooking',[BookingController::class,'index'])->name('allbooking');
      Route::get('/viewbooking/{id}',[BookingController::class,'show'])->name('viewbooking');
      Route::get('/editbooking/{id}',[BookingController::class,'edit'])->name('editbooking');
      Route::put('/updatebooking',[BookingController::class,'update'])->name('updatebooking');

      Route::post('/sendemail',[BookingController::class,'sendemail'])->name('sendemail');
     Route::get('/getroute',[BookingController::class,'getroute'])->name('getroute');

      // date range filter booking
      Route::get('/datefilterbooking',[BookingController::class,'datefilter'])->name('datefilterbooking');
      Route::post('/getfilterbookingdate',[BookingController::class,'getfilterbookingdate'])->name('getfilterbookingdate');

      //company setting
      Route::get('/csetting',[SettingController::class,'edit'])->name('csetting');
      Route::put('/updatecsetting',[SettingController::class,'update'])->name('updatecsetting');
      Route::post('/storecsetting',[SettingController::class,'store'])->name('storecsetting');

        // user
        Route::get('/alluserlist',[UserController::class,'index'])->name('alluserlist');
        Route::post('/logoutuser',[UserController::class,'logoutuser'])->name('logoutuser');

       Route::get('/createuser',[UserController::class,'create'])->name('createuser');
       Route::post('/storeuser',[UserController::class,'store'])->name('storeuser');
       Route::get('/edituser/{id}',[UserController::class,'edit'])->name('edituser');
       Route::put('/updateuser',[UserController::class,'update'])->name('updateuser');
       Route::delete('/deleteuser/{id}',[UserController::class,'destroy'])->name('deleteuser');




      // today report
      Route::get('/todayreport',[ReportController::class,'todayreport'])->name('todayreport');
      Route::post('/todayreportprint',[ReportController::class,'todayreportprint'])->name('todayreportprint');
      Route::delete('/todayreportdelete',[ReportController::class,'todayreportdelete'])->name('todayreportdelete');
      Route::get('/todaypdf',[ReportController::class,'todaypdf'])->name('todaypdf');
      //today outgoing report
      Route::get('/todayoutgoingreport',[ReportController::class,'todayoutgoingreport'])->name('todayoutgoingreport');
      Route::post('/todayoutgoingprint',[ReportController::class,'todayoutgoingprint'])->name('todayoutgoingprint');
      Route::get('/todayoutgoingpdf',[ReportController::class,'todayoutgoingpdf'])->name('todayoutgoingpdf');

      //current month report
      Route::get('/currentmonthreport',[ReportController::class,'currentmonthreport'])->name('currentmonthreport');
      Route::post('/currentmonthreportprint',[ReportController::class,'currentmonthreportprint'])->name('currentmonthreportprint');
      Route::delete('/currentmonthreportdelete',[ReportController::class,'currentmonthreportdelete'])->name('currentmonthreportdelete');
      Route::get('/currentmonthpdf',[ReportController::class,'currentmonthpdf'])->name('currentmonthpdf');

      //today revenue report
      Route::get('/todayrevenuereport',[ReportController::class,'todayrevenuereport'])->name('todayrevenuereport');
      // Route::post('/currentmonthreportprint',[App\Http\Controllers\ReportController::class,'currentmonthreportprint'])->name('currentmonthreportprint');
      // Route::delete('/currentmonthreportdelete',[App\Http\Controllers\ReportController::class,'currentmonthreportdelete'])->name('currentmonthreportdelete');
      Route::get('/todayrevenuepdf',[ReportController::class,'todayrevenuepdf'])->name('todayrevenuepdf');

      //month to date revenue report
      Route::get('/monthtodaterevenuereport',[ReportController::class,'monthtodaterevenuereport'])->name('monthtodaterevenuereport');
      // Route::post('/currentmonthreportprint',[App\Http\Controllers\ReportController::class,'currentmonthreportprint'])->name('currentmonthreportprint');
      // Route::delete('/currentmonthreportdelete',[App\Http\Controllers\ReportController::class,'currentmonthreportdelete'])->name('currentmonthreportdelete');
      Route::get('/monthtodaterevenuepdf',[ReportController::class,'monthtodaterevenuepdf'])->name('monthtodaterevenuepdf');

      //year revenue report
      Route::get('/yearrevenuereport',[ReportController::class,'yearrevenuereport'])->name('yearrevenuereport');
      // Route::post('/currentmonthreportprint',[App\Http\Controllers\ReportController::class,'currentmonthreportprint'])->name('currentmonthreportprint');
      // Route::delete('/currentmonthreportdelete',[App\Http\Controllers\ReportController::class,'currentmonthreportdelete'])->name('currentmonthreportdelete');
      Route::get('/yearrevenuepdf',[ReportController::class,'yearrevenuepdf'])->name('yearrevenuepdf');

        // today registered booking
        Route::get('/todayregisteredbooking',[BookingController::class,'todayregisteredbooking'])->name('todayregisteredbooking');
     });
     Route::middleware([AdminMiddleware::class . ':admin'])->group(function () {

     });
  
 });

 Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



