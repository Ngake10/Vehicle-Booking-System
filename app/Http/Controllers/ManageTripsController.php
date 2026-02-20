<?php

namespace App\Http\Controllers;

use App\trip_requests;
use App\trip_costs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class ManageTripsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $logged_user=Auth::user()->email;
        $trip_requests = DB::select('select * FROM trip_requests ORDER BY created_at DESC');
        $trip_costs = DB::select('select * FROM trip_costs ORDER BY created_at DESC');
        
        return view('ManageTrips.view',compact(array('trip_requests','logged_user','trip_costs')));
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

    public function approve($trip_id)
    {
        dd("aprrove");
        $cost = TripCost::where('trip_id', $trip_id)->firstOrFail();
        $cost->status = 'approved';
        $cost->save();

        return redirect()->back()->with('success', 'Trip approved successfully.');
    }

    public function reject($trip_id)
    {
        dd("reject");
        $cost = TripCost::where('trip_id', $trip_id)->firstOrFail();
        $cost->status = 'denied';
        $cost->save();

        return redirect()->back()->with('danger', 'Trip denied successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $data)
    {
        $tripId = $data->input('trip_id');

        $request = trip_requests::where('trip_id', $data['trip_id'])->firstOrFail();

        if ($request->status !== 'pending') {
            return redirect()->back()->with('danger', 'Only pending requests can be deleted.');
        }
    
         // Delete the trip request
         DB::table('trip_requests')->where('trip_id', $tripId)->delete();
    
        return redirect()->back()->with('success', 'Trip request deleted successfully.');
    }
}
