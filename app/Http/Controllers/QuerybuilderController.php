<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueryBuilderController extends Controller
{
    public function index(){
        return DB::table('employees')->get();  //return as collection

       // return '<h1>Hello</h1>';
    }
}
