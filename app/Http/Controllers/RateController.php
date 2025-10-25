<?php

namespace App\Http\Controllers;

use App\Models\Rate;
use App\Http\Requests\StoreRateRequest;
use App\Http\Requests\UpdateRateRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Redirect;
use Exception;
use Illuminate\Support\Facades\Crypt;

class RateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rates = Rate::paginate(5);
        return view('rates.index',compact('rates'));
    }
    // view create form
    public function viewcreateform()
    {      
        return view('rates.create');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        try {
            $validatedData = $request->all();
             // If validation is successful, create a new rate with hashed password
             Rate::create([
                 'pickup_from' => $validatedData['pickup_from'],
                 'destination' => $validatedData['destination'], 
                 '1pax' => '€'.$validatedData['1pax'],
                 '2pax' => '€'.$validatedData['2pax'],
                 '3pax' => '€'.$validatedData['3pax'],
                 '4pax' => '€'.$validatedData['4pax'],
                 '5pax' => '€'.$validatedData['5pax'],
                 '6pax' => '€'.$validatedData['6pax'],
                 '7pax' => '€'.$validatedData['7pax'],
                 '8pax' => '€'.$validatedData['8pax'],
             ]);

             notify()->success('Successfully Insert Rate', 'Success!', [
                 'position' => 'bottom-right'
             ]);

             return Redirect::route('rate');

         } catch (ValidationException $e) {
             // Custom handling for validation errors
             notify()->error('Validation Error: Please check your input.', 'Error', [
                 'position' => 'top-right'
             ]);

             // Optionally, you can log the validation errors for debugging
             Log::error('Validation failed: ', $e->errors());

             // Redirect back with validation errors
             return redirect()->back()->withErrors($e->errors())->withInput();
         } catch (Exception $e) {
             // Custom handling for other types of exceptions
             notify()->error('Failed To Insert UserList.', 'Error', [
                 'position' => 'top-right'
             ]);

             // Log the error for debugging
             Log::error('Error creating user: ' . $e->getMessage());

             return redirect()->back()->withInput();
         }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {             
            // Open the file and read its contents
            if ($file = $request->file('csv_file')) {
                // Delete all previous data in the table
             
                $path = $file->getRealPath();
                $data = array_map('str_getcsv', file($path)); // Convert CSV rows to an array

                // Process the data
                foreach ($data as $key => $row) {
                    if ($key === 0) {
                        // Skip the header row
                        continue;
                    }

                    // Insert data into the database
                    Rate::create([
                        'pickup_from'=> $row[0],
                        'destination'=> $row[1],
                        '1pax'=> $row[2],
                        '2pax'=> $row[3],
                        '3pax'=> $row[4],
                        '4pax'=> $row[5],
                        '5pax'=> $row[6],
                        '6pax'=> $row[7],
                        '7pax'=> $row[8],
                        '8pax'=> $row[9],                         
                        // Add more columns as needed
                    ]);
                }

                notify()->success('Successfully inserted booking prices!', 'Success!', [
                    'position' => 'bottom-right'
                ]);
            }
        } catch (\Throwable $e) {
            notify()->error('Failed to insert booking prices. Error: ' . $e->getMessage(), 'Error', [
                'position' => 'top-right'
            ]);
        }

        return redirect()->route('rate'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Rate $rate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rate $rate,$id)
    {
        $rates = $rate::editratedetailsbyid(Crypt::decryptString($id));
        return view('rates.edit', compact('rates'));
    }   

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRateRequest $request, Rate $rate)
    {
         try{
            $data = $request->all();
            $rate = $rate::findOrFail($request->id);
            $rate->update($data);
            notify()->success('Sucessfully Updated rate!');
        }catch(Exception $e){
            notify()->error('Failed to Update rate');
        }
        return Redirect::route('rate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rate $rate)
    {
        //
    }
}
