<?php

namespace App\Http\Controllers;

use App\trip_costs;
use App\vehicle_bookings;
use App\trip_requests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class ViewVehicleBookingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $logged_user=Auth::user()->email;
        $vehicle_bookings = DB::select('select * FROM vehicle_bookings ORDER BY created_at DESC');
        $trip_costs = DB::select('select * FROM trip_costs ORDER BY created_at DESC');
        $trip_requests = DB::select('SELECT * FROM trip_requests WHERE supervisor_id = ? ORDER BY created_at DESC', [$logged_user]);
        
        return view('ViewVehicleBookings.view',compact(array('vehicle_bookings','trip_costs','logged_user','trip_requests')));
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
         // Create a new VehicleBooking entry
        $vehicle_bookings = new vehicle_bookings([
           
            'trip_id' => $request->trip_id,
            'vehicle_id' => $request->vehicle_id,
            'booking_status' => "pending-approval",
            'suggestion_reason' => $request->suggestion_reason,
           
        ]);

        $vehicle_bookings->save();

        return redirect()->back()->with('success', 'Vehicle booking has been saved successfully.');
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
