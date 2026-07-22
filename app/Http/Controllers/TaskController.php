<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:'.implode(',', array_keys(config('skills.categories'))),
            'description' => 'required|string',
            'wage' => 'required|string',
            'district' => 'required|string',
            'location' => 'required|string',
            'required_workers' => 'required|integer|min:1'
        ]);

        $validated['employer_id'] = Auth::id();

        Task::create($validated);

        return redirect('/')->with('success', 'Group task posted successfully!');
    }

    public function myTasks()
    {
        $tasks = Task::where('employer_id', Auth::id())
            ->with(['taskWorkers.worker'])
            ->latest()
            ->get();

        // Payments keyed by "task_id-worker_id" so the view can look up
        // each worker's payment history without extra queries per row.
        $payments = Payment::whereIn('task_id', $tasks->pluck('id'))
            ->latest('paid_at')
            ->get()
            ->groupBy(fn ($payment) => "{$payment->task_id}-{$payment->worker_id}");

        return view('tasks.my_tasks', compact('tasks', 'payments'));
    }
}
