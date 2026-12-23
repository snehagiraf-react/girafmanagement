<?php

namespace App\Http\Controllers;
use App\Models\Employees;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    
//display all employees
public function index(){
    $employees = Employees::all();
    return view('employee.index', compact('employees'));

}

//show the create form
public function create(){
    return view('employee.create');

}

//store the employee
public function store(){
//validate and store the employee data
    request()->validate([
        'name'=>'required',
        'email'=>'required',
        'phone'=>'required',
        'position'=>'required',
        'password'=>'required'
    ]);

    $employee = Employees::create([
        'name' => request('name'),
        'email' => request('email'),
        'phone' => request('phone'),
        'position' => request('position'),
        'department' => request('department'),
        'hire_date' => request('hire_date'),
        'address' => request('address'),
        'password' => bcrypt(request('password'))
    ]);

    //store data using session
session(['employee_id' => $employee->id]);

 // 4. Redirect to profile page
        return redirect()->route('employee.profile')
            ->with('success', 'Employee registered successfully!');

}

//show employee information
public function show()
{
    // Get employee ID from session
    $id = session('employee_id');

    // Find employee using session ID
    $employee = Employees::findOrFail($id);

    return view('employee.show', compact('employee'));
}

//show the edit form
public function edit($id){

}
//update the employee
public function update($id){

}
//delete the employee
public function destroy($id){

}
}
