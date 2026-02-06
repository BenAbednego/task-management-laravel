<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class PmController extends Controller
{
    public function dashboard(Request $request)
    {
        $tasks = Task::with('picDev')
            ->where('assigned_by', $request->user()->id)
            ->latest()
            ->get();

        return view('pm.dashboard', compact('tasks'));
    }

    public function create()
    {
        $devs = User::where('role', 'dev')->orderBy('name')->get();
        return view('pm.create', compact('devs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'assigned_to' => ['required','exists:users,id'],
            'deadline' => ['required','date'],
        ]);

        Task::create([
            'title' => $data['title'],
            'assigned_to' => $data['assigned_to'],
            'assigned_by' => $request->user()->id,
            'deadline' => $data['deadline'],
        ]);

        return redirect()->route('pm.dashboard')->with('success', 'Task berhasil dibuat.');
    }
}
