<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class CompleteTaskController extends Controller
{
    public function update($id)
    {
        $task = Task::find($id);

        $task->is_completed = true;

        $task->save();

        return redirect()->back();
    }
}
