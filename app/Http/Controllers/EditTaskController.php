<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class EditTaskController extends Controller
{
    public function edit($id)
    {
        $taskToEdit = Task::find($id);
        $tasks = Task::all();


        return view('tasks', ['editingTask' => $taskToEdit, 'tasks' => $tasks]);
    }

    public function update($id, Request $request)
    {
        $task = Task::find($id);

        $task->title = $request->title;
        $task->task_time = $request->task_time;

        $task->save();

        return redirect('/');
    }
}
