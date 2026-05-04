<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(){
        $todos = Todo::all();
        // Papangkatin natin para sa bawat column
        $data = [
            'new'        => $todos->where('status', 'new'),
            'progress'   => $todos->where('status', 'progress'),
            'completed'  => $todos->where('status', 'completed')
            ];
            return view('todos.index', $data);
            }
        }