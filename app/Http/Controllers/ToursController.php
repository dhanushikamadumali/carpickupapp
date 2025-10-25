<?php

namespace App\Http\Controllers;

use App\Models\Tours;
use App\Http\Requests\StoreToursRequest;
use App\Http\Requests\UpdateToursRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Crypt;


class ToursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $tours = Tours::paginate(10);
        return view('tour.index',compact('tours'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function viewcreateform()
    {
         return view('tour.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(Request $request)
    {
        try {
          
          
                $validatedData = $request->validate([
                     'pickup_location' => 'required|string|max:255',
                    'tour' => 'required|string|max:255',

                    // Validate hourly rates (can be nullable but must be numeric if present)
                    '1pax_3h_pr' => 'nullable',
                    '1pax_3h_to' => 'nullable',
                    '1pax_4h_pr' => 'nullable',
                    '1pax_4h_to' => 'nullable',
                    '1pax_5h_pr' => 'nullable',
                    '1pax_5h_to' => 'nullable',
                    '1pax_6h_pr' => 'nullable',
                    '1pax_6h_to' => 'nullable',
                    '1pax_7h_pr' => 'nullable',
                    '1pax_7h_to' => 'nullable',
                    '1pax_8h_pr' => 'nullable',
                    '1pax_8h_to' => 'nullable',
                    '1pax_9h_pr' => 'nullable',
                    '1pax_9h_to' => 'nullable',
                    '1pax_10h_pr' => 'nullable',
                    '1pax_10h_to' => 'nullable',
                    '1pax_dh_pr' => 'nullable',
                    '1pax_dh_to' => 'nullable',
                    '1pax_ow_pr' => 'nullable',
                    '1pax_ow_to' => 'nullable',
                    '1pax_rw_pr' => 'nullable',
                    '1pax_rw_to' => 'nullable',
                ]);

               
                Tours::create($validatedData);

              
                notify()->success('Successfully Insert Rate', 'Success!', [
                    'position' => 'bottom-right'
                ]);

                return Redirect::route('tour');

            } catch (ValidationException $e) {
                notify()->error('Validation Error: Please check your input.', 'Error', [
                    'position' => 'top-right'
                ]);

                Log::error('Validation failed: ', $e->errors());
                return redirect()->back()->withErrors($e->errors())->withInput();

            } catch (Exception $e) {
                notify()->error('Failed To Insert Rate.', 'Error', [
                    'position' => 'top-right'
                ]);

                Log::error('Error creating tour: ' . $e->getMessage());
                return redirect()->back()->withInput();
         }
    }

    /**
     * Display the specified resource.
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
                        Tours::create([
                        'pickup_location' => $row[0],
                        'tour' => $row[1],

                        // Hourly rates for 1 pax
                        '1pax_3h_pr' => $row[2],
                        '1pax_3h_to' => $row[3],
                        '1pax_4h_pr' => $row[4],
                        '1pax_4h_to' => $row[5],
                        '1pax_5h_pr' => $row[6],
                        '1pax_5h_to' => $row[7],
                        '1pax_6h_pr' => $row[8],
                        '1pax_6h_to' => $row[9],
                        '1pax_7h_pr' => $row[10],
                        '1pax_7h_to' => $row[11],
                        '1pax_8h_pr' => $row[12],
                        '1pax_8h_to' => $row[13],
                        '1pax_9h_pr' => $row[14],
                        '1pax_9h_to' => $row[15],
                        '1pax_10h_pr' => $row[16],
                        '1pax_10h_to' => $row[17],
                        '1pax_dh_pr' => $row[18],
                        '1pax_dh_to' => $row[19],
                        '1pax_ow_pr' => $row[20],
                        '1pax_ow_to' => $row[21],
                        '1pax_rw_pr' => $row[22],
                        '1pax_rw_to' => $row[23],
                    ]);
                }

                notify()->success('Successfully inserted tour rates!', 'Success!', [
                    'position' => 'bottom-right'
                ]);
            }
        } catch (\Throwable $e) {
            notify()->error('Failed to insert tour rates. Error: ' . $e->getMessage(), 'Error', [
                'position' => 'top-right'
            ]);
        }

        return redirect()->route('tour'); 
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit(Tours $tours,$id)
    {
        $tours = $tours::edittourdetailsbyid(Crypt::decryptString($id));
        return view('tour.edit', compact('tours'));
    }   
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateToursRequest $request, Tours $tours)
    {
        
             try{
                $data = $request->all();
                $tours = $tours::findOrFail($request->id);
                $tours->update($data);
                notify()->success('Sucessfully Updated tour rate!');
            }catch(Exception $e){
                notify()->error('Failed to Update tour rate');
            }
            return Redirect::route('tour');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tours $tours)
    {
        //
    }
}
