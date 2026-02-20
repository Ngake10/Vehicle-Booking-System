<?php

namespace App\Http\Controllers;

use App\departments;
use App\budget_deductions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $logged_user=Auth::user()->email;
        $departments = DB::select('select * FROM departments ORDER BY id DESC');
        $budget_deductions = DB::select('select * FROM budget_deductions where department_id=? ORDER BY deduction_id DESC',[$logged_user]);
        

        $dept_id = DB::table('departments')
                ->where('email', $logged_user)
                ->orderBy('id', 'desc')
                ->value('id'); // returns a single value (latest match)
        
        return view('Department.view',compact(array('departments','budget_deductions','logged_user','dept_id')));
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
        //
    }
}
