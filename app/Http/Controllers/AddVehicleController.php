<?php

namespace App\Http\Controllers;

use App\vehicles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Requests\UserRequest;
use Auth;

class AddVehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('AddVehicle.view');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
         // Save vehicle details
            $vehicles = new vehicles([
                'registration_number' => $request->registration_number,
                'make' => $request->make,
                'model' => $request->model,
                'year' => $request->year,
                'passenger_capacity' => $request->passenger_capacity,
                'fuel_efficiency' => $request->fuel_efficiency,
                'maintenance_cost_per_km' => $request->maintenance_cost_per_km,
                'availability' => $request->availability,
            ]);

            $vehicles->save();

            // Optionally store file in a related model or table if needed

            return redirect()->back()->with('success', 'Vehicle details have been saved successfully!');
           

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
