<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

use function Laravel\Prompts\table;

class EmployeesController extends Controller
{
    public function index()
    {
        //Aggregate methods
        //count()
        //max()
        //min()
        //avg()
        //sum()

        // return DB: :table('employees')->count();
        // return DB :: table('employees')->sum('salary');
        return DB::table('employees')->avg('salary');

        //Show normal table without join
        //$employee = DB :: table('employees")->get();

        //Join table
        //$employee = DB: :table('employees")->join('departments', 'employees. department','=','departments.id')->get();

        //Join table with selected columns
        // $employee = DB::table('employees')->join('departments', 'employees.department','=','departments.id')
        //             ->select('employees.last_name', 'employees.first_name','departments.department')
        //             ->get();
        // return $employee;

        // DELETING RECORDS
        // DB::table('employees')->where('id','=','1')->delete();
        // dd('success');

        // To update data to table
        // DB::table('employees')->where('id', '=', '1')->update([
        //     'first_name' => 'Zoro',
        //     'last_name' => 'Roronoa',
        //     'email' => 'roronoa_zoro@gmail.com',
        //     'phone' => '09281234568',
        //     'position' => 'IT Support',
        //     'department' => 'IT',
        //     'salary' => '65000.00',
        //     'hire_date' => '2025-06-01',
        //     'status' => 'active',
        // ]);

        // To insert data to table
        // DB::table('employees')->insert([
        //     'first_name' => 'Luffy',
        //     'last_name' => 'Monkey',
        //     'email' => 'monkeydluffy@gmail.com',
        //     'phone' => '09281234568',
        //     'position' => 'IT Support',
        //     'department' => 'IT',
        //     'salary' => '65000.00',
        //     'hire_date' => '2025-06-01',
        //     'status' => 'active',
        // ]);

        // $employee = DB::table('employees')
        //             ->select('id', 'first_name', 'last_name', 'email', 'phone', 'position')
        //             ->orderBy('last_name', 'asc')
        //             ->orderBy('first_name', 'asc')
        //             ->get();
        // return $employee;

        // $employee = DB::table('employees')->orderBy('last_name')->orderBy('first_name')->get();
        // return $employees;

        //If you want to display or retrieve multiple columns instead of pluc use select
        // $employee = DB::table('employees')
        //             ->select('id', 'first_name', 'last_name')->get();
        // return $employee;

        // return DB::table('employees')->pluck('first_name'); //return columns with array keys index

        // return DB::table('employees')->pluck('first_name', 'id'); //return columns with id as primary key
        
        // return DB::table('employees')->first(); //return the first record

        // return DB::table('employees')->find(10); //return a signle record based on id as primary key

        // return DB::table('employees')->get(); //return all records as array

        // $employees = DB::table('employees')->get();
        // return $employees; 
    }
}