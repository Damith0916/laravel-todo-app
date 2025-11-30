<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Task;

class DeletController extends Controller
{
    public function delete($id)
    {
        $task = Task::find($id);

        if ($task)
        {
            $task->delete();
        }

        return redirect()->back();
    }
}
