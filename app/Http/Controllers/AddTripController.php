<?php

namespace App\Http\Controllers;
use App\trip_requests;
use App\trip_costs;
use App\vehicles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Requests\UserRequest;
use Auth;

class AddTripController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('AddTrip.view');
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
        
         // Create new trip request
        $trip_requests = new trip_requests([
            'supervisor_id' => $request->supervisor_id,
            'department_id' => $request->department_id,
            'trip_purpose' => $request->trip_purpose,
            'destination' => $request->destination,
            'from_location' => $request->from_location,
            'return_date' => $request->return_date,
            'vehicle_description' => $request->vehicle_description,
            'passenger_count' => $request->passenger_count,
            'distance_km' => $request->distance_km,
            'request_date' => $request->request_date,
            'status' => "pending",
           // 'cost' => $request->cost,
        ]);

        $trip_requests->save();

        $passengerCount = (int) $request->passenger_count;
    
            // Fetch all available vehicles that meet the passenger count requirement
            $availableVehicles = DB::table('vehicles')
                ->where('availability', 1)
                ->where('passenger_capacity', '>=', $request->passenger_count)
                ->where('type', $request->vehicle_description)
                ->get();
    
            $bestVehicle = null;
            $lowestCost = PHP_INT_MAX;
            $fuelPrice = 14.50; // current fuel price per litre 

            
            foreach ($availableVehicles as $vehicle) {
                $distance = $request->distance_km;
    
                // Vehicle age
                $vehicleAge = date('Y') - $vehicle->year;
    
                // Fuel Cost Calculation
                $fuelCost = ($distance / $vehicle->fuel_efficiency) * $fuelPrice;
    
                // Maintenance Rate based on age
                $maintenanceRate = $vehicleAge < 4 ? 0.50 : 1.50;
                $maintenanceCost = $maintenanceRate * $distance;
    
                // Total Cost
                $totalCost = $fuelCost + $maintenanceCost;
    
                // Select vehicle with the lowest cost
                if ($totalCost < $lowestCost) {
                    $lowestCost = $totalCost;
                    $bestVehicle = $vehicle;
                }
            }
           
            if ($bestVehicle) {
               
                 // Update vehicle availability
                 DB::table('vehicles')
                 ->where('vehicle_id', $bestVehicle->vehicle_id)
                 ->update([
                     'availability' => 0,
                     'updated_at' => now(),
                 ]);

                 $latestTripRequest = DB::table('trip_requests')->latest('created_at')->first();

                 if (!$latestTripRequest) {
                     return back()->with('error', 'No trip request found to link with trip cost.');
                 }

                 
                 
                 // 2. Now use that trip_id for trip_costs
                 $trip_costs = new trip_costs([
                     'trip_id' => $latestTripRequest->trip_id, 
                    'trip_purpose' => $request->trip_purpose,
                    'destination' => $request->destination,
                    'manager_email' => $request->logged_user,
                    'passenger_count' => $request->passenger_count,
                    'vehicle_id' => $bestVehicle->vehicle_id,
                    'make' => $bestVehicle->make,
                    'model' => $bestVehicle->model,
                    'registration_number' => $bestVehicle->registration_number,
                    'distance_km' => $request->distance_km,
                    'fuel_efficiency' => $bestVehicle->fuel_efficiency,
                    'total_fuel_cost' => $lowestCost-$maintenanceCost,
                    'total_maintenance_cost' => $maintenanceCost,
                    'total_cost' => $lowestCost,
                    
    
                ]);
                    
                if ($trip_costs->save()) {

                    DB::table('trip_requests')
                    ->where('trip_id', $latestTripRequest->trip_id)
                    ->update([
                        'supervisor_decision' => 'pending',
                        'vehicle_id' => $bestVehicle->vehicle_id,
                        'cost'=> $lowestCost,
                        'updated_at' => now(),
                    ]);

                 
                    return redirect()->back()->with('success', 'The trip request was successfully added and the most cost-efficient vehicle was suggested!');
                } else {
                    return redirect()->back()->with('danger', 'Trip was added, but saving cost details failed.');
                }
    
                return redirect()->back()->with('success', 'The trip request was successfully added and the most cost-efficient vehicle was suggested!');
            } else {
                return redirect()->back()->with('error', 'No available vehicles meet the required passenger capacity.');
            }
        

        return redirect()->back()->with('success', 'Trip request has been successfully submitted.');
       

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
