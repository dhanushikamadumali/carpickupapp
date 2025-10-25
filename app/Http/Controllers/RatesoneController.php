<?php

namespace App\Http\Controllers;

use App\Models\Ratesone;
use App\Http\Requests\StoreRatesoneRequest;
use App\Http\Requests\UpdateRatesoneRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Redirect;
use Exception;
use Illuminate\Support\Facades\Crypt;

class RatesoneController extends Controller
{
      /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rates = Ratesone::paginate(200);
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
                
                Ratesone::create([
                 'pickup_from' => $validatedData['pickup_from'],
                 'destination' => $validatedData['destination'], 
                 '1paxcar' => $validatedData['1paxcar'],
                 '1paxvan' => $validatedData['1paxvan'],
                 '2paxcar' => $validatedData['2paxcar'],
                 '2paxvan' => $validatedData['2paxvan'],
                 '3paxcar' => $validatedData['3paxcar'],
                '3paxvan' => $validatedData['3paxvan'],
                 '4paxvan' => $validatedData['4paxvan'],
                 '5paxvan' => $validatedData['5paxvan'],
                 '6paxvan' => $validatedData['6paxvan'],
                 '7paxvan' => $validatedData['7paxvan'],
                 '8paxvan' => $validatedData['8paxvan'],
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
             notify()->error('Failed To Insert Rate.', 'Error', [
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
                        Ratesone::create([
                        'pickup_from'=> $row[0],
                        'destination'=> $row[1],
                        '1paxcar'=> $row[2],
                         '1paxvan'=> $row[3],
                        '2paxcar'=> $row[4],
                         '2paxvan'=> $row[5],
                        '3paxcar'=> $row[6],
                          '3paxvan'=> $row[7],
                        '4paxvan'=> $row[8],
                        '5paxvan'=> $row[9],
                        '6paxvan'=> $row[10],
                        '7paxvan'=> $row[11],
                        '8paxvan'=> $row[12],                         
                        // Add more columns as needed
                    ]);
                }

                notify()->success('Successfully inserted rates!', 'Success!', [
                    'position' => 'bottom-right'
                ]);
            }
        } catch (\Throwable $e) {
            notify()->error('Failed to insert rates. Error: ' . $e->getMessage(), 'Error', [
                'position' => 'top-right'
            ]);
        }

        return redirect()->route('rate'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Ratesone $rate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ratesone $rate,$id)
    {
        $rates = $rate::editratedetailsbyid(Crypt::decryptString($id));
        return view('rates.edit', compact('rates'));
    }   

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRatesoneRequest $request, Ratesone $rate)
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
    public function destroy(Ratesone $rate)
    {
        //
    }
}
