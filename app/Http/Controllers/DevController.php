<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class DevController extends Controller
{
    public function dashboard(Request $request)
    {
        $tasks = Task::with('assignerPm')
            ->where('assigned_to', $request->user()->id)
            ->latest()
            ->get();

        return view('dev.dashboard', compact('tasks'));
    }
}
