<?php

namespace App\Http\Controllers;

use App\trip_requests;
use App\trip_costs;
use App\vehicles;
use App\assets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ViewTripRequestsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         // Fetch trip requests with supervisor_decision = 'approved' or 'rejected'
         $trip_requests = DB::table('trip_requests')
         ->whereIn('supervisor_decision', ['approved', 'rejected'])
         ->orderByDesc('trip_id')
         ->get();
         $bestVehicle =null;
         $lowest_cost=0;
         foreach ($trip_requests as $key => $trip) {
            // Fetch all available vehicles that meet the passenger count requirement
           

            $bestVehicle = DB::table('vehicles')
            ->where('vehicle_id',$trip->vehicle_id)
            ->get();
            
            $lowest_cost=$trip->cost;
           
           
            // Attach the best vehicle and cost details to the trip request
            $trip->best_vehicle_registration_number= $bestVehicle[0]->registration_number;
            $trip->best_vehicle_model= $bestVehicle[0]->model;
            $trip->best_vehicle_make= $bestVehicle[0]->make;
            $trip->best_vehicle_type= $bestVehicle[0]->type;
            $trip->best_vehicle_capacity= $bestVehicle[0]->passenger_capacity;
            
            $trip->estimated_cost = $lowest_cost;
            //update the trip request with the best vehicle and estimated cost
            
        }

     return view('ViewTripRequests.view', compact('trip_requests'));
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
        $tripId = $data['trip_id'] ?? null;
        $rejection_reason = $data['reason'] ?? null;
        $final_decision = $data['approve_status'] ?? null;

        $supervisor_decision = $data['supervisor_decision'] ?? null;

        if ($supervisor_decision == "approved") {
            DB::table('trip_requests')
            ->where('trip_id', $tripId)
            ->update([
                'supervisor_decision' => 'approved',
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'The vehicle suggestion was successfully accepted and will be routed to administrator for final approval process!');
        }
        if ($supervisor_decision == "rejected") {
            DB::table('trip_requests')
            ->where('trip_id', $tripId)
            ->update([
                'supervisor_decision' => 'rejected',
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'The vehicle suggestion was rejected and the request will still be sent to the admin for final decision. Thank you!');
        }
        if ($final_decision == "approved") {

             // 1. Get total_cost and manager_email from trip_costs
            $tripCost = DB::table('trip_costs')
                ->where('trip_id', $tripId)
                ->select('total_cost', 'vehicle_id','manager_email')
                ->first();

            // 2. Get department budget where email = manager_email
            $department = DB::table('departments')
                ->where('email', $tripCost->manager_email)
                ->first();

            // 3. Subtract total_cost from department budget
            $newBudget = $department->budget - $tripCost->total_cost;

            // 4. Update department budget
            DB::table('departments')
                ->where('email', $tripCost->manager_email)
                ->update(['budget' => $newBudget]);

            // 5. Insert into budget_deductions
            DB::table('budget_deductions')->insert([
                'department_id' => $tripCost->manager_email,
                'trip_id' => $tripId,
                'amount_deducted' => $tripCost->total_cost,
                'deduction_date' => now()
            ]);
            //6 insert to vehicle_bookings
            DB::table('vehicle_bookings')->insert([
                'trip_id' => $tripId,
                'vehicle_id' => $tripCost->vehicle_id,
                'booking_status' => 'accepted',
            ]);
            DB::table('trip_requests')
                ->where('trip_id', $tripId)
                ->update([
                    'status' => 'approved',
                    'updated_at' => now(),
                ]);

            DB::table('trip_costs')
                ->where('trip_id', $tripId)
                ->update([
                    'final_decision' => 'approved',
                    'updated_at' => now(),
                ]);

            return redirect()->back()->with('success', 'The vehicle suggestion was successfully approved by adminiistration.');
        }

        if ($final_decision == "denied") {
            DB::table('trip_requests')
            ->where('trip_id', $tripId)
            ->update([
                'status' => 'rejected',
                'updated_at' => now(),
            ]);

            DB::table('trip_costs')
            ->where('trip_id', $tripId)
            ->update([
                'final_decision' => 'rejected',
                'reason' => $rejection_reason,
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'The vehicle suggestion was rejected and the process is imediately haulted. Thank you!');
        }
    
        // Fetch the trip request

       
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
    public function save(Request $data)
    {
        $tripId = $data['trip_id'] ?? null;
       
        $supervisor_decision = $data['supervisor_decision'] ?? null;

        if ($supervisor_decision == "approved") {
            DB::table('trip_requests')
            ->where('trip_id', $tripId)
            ->update([
                'supervisor_decision' => 'approved',
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'The vehicle suggestion was successfully accepted and will be routed to administrator for final approval process!');
        }
        if ($supervisor_decision == "rejected") {
            DB::table('trip_requests')
            ->where('trip_id', $tripId)
            ->update([
                'supervisor_decision' => 'rejected',
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'The vehicle suggestion was rejected and the process is imediately haulted. Thank you!');
        }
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
