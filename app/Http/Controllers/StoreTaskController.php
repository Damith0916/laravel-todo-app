<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class StoreTaskController extends Controller
{
    public function store(Request $request)
    {
        $task = new Task();
        $task->title = $request->title;
        $task->task_time = $request->task_time;

        $task->save();

        return redirect()->back();
    }
}
