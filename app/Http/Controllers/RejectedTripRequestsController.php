<?php

namespace App\Http\Controllers;

use App\trip_requests;
use App\trip_costs;
use App\vehicles;
use App\assets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RejectedTripRequestsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $status="rejected";
        $trip_requests = DB::select('select * FROM trip_requests where status=? ORDER BY trip_id DESC',[$status]);
        
        return view('RejectedTripRequests.view',compact(array('trip_requests')));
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
    public function store(Request $data)
    {
        
    }
    

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
         // dd($data['serial_no']);
         if ($data['approve_status'] == "approved") {
            DB::table('trip_requests')
           ->where('trip_id', $data['trip_id'])  
           ->update(array(
               'status' => "approved",
               ));
               return redirect()->back()->with('success','The trip request was successfully approved!');
       }
       if ($data['deny_status'] == "denied") {
            DB::table('trip_requests')
           ->where('trip_id', $data['trip_id'])  
           ->update(array(
               'status' => "denied",
               ));
               return redirect()->back()->with('success','The trip request was successfully denied!');
       }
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
