<?php

namespace App\Http\Controllers;

use App\trip_costs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class VehicleSuggestionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $logged_user=Auth::user()->email;
        $status="approved";
        $trip_costs = DB::select('select * FROM trip_costs where final_decision=? ORDER BY created_at DESC',[ $status]);
        
        return view('VehicleSuggestions.view',compact(array('trip_costs','logged_user')));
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
        //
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
        // Find the vehicle by ID
        $vehicle = vehicles::find($id);

        // Check if vehicle exists
        if (!$vehicle) {
            return redirect()->back()->with('error', 'Vehicle not found.');
        }

        // Delete the vehicle
        $vehicle->delete();

        // Redirect back with success message
        return redirect()->route('ManageVehicles.view')->with('success', 'Vehicle deleted successfully.');
    }
}
