<!DOCTYPE html>
<html>
<head>
    <title>My To-Do List</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 700px;
            margin: 50px auto;
            background-color: #f4f7f6;
            padding: 20px;
        }

        h1 { text-align: center; color: #333; }


        .input-group {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            gap: 10px;
        }

        .input-title {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .input-time {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .btn-add {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }


        ul { list-style: none; padding: 0; }

        li {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 15px;
            margin-bottom: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 5px;
        }


        .action-buttons {
            display: flex;
            gap: 5px;
        }


        button {
            cursor: pointer;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            color: white;
        }

        .btn-done { background-color: #28a745; }
        .btn-delete { background-color: #dc3545; }
        .btn-edit { background-color: #ffc107; color: black; }

        .time-tag {
            background-color: #e2e6ea;
            color: #495057;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.85em;
            margin-left: 10px;
        }
    </style>
</head>
<body>

<h1>📝 My To-Do List</h1>

@if(isset($editingTask))

    <form action="/update-task/{{ $editingTask->id }}" method="POST" class="input-group" style="border: 2px solid #ffc107;">
        @csrf
        @method('PUT')

        <input type="text" name="title" class="input-title" value="{{ $editingTask->title }}" required>
        <input type="time" name="task_time" class="input-time" value="{{ $editingTask->task_time }}">

        <button type="submit" class="btn-add" style="background-color: #ffc107; color: black;">Update Task</button>


        <a href="/" style="display: flex; align-items: center; margin-left: 10px; text-decoration: none; color: red; font-weight: bold;">Cancel</a>
    </form>

@else
    <form action="/save-task" method="POST" class="input-group">
        @csrf
        <input type="text" name="title" class="input-title" placeholder="What needs to be done?" required>
        <input type="time" name="task_time" class="input-time">
        <button type="submit" class="btn-add">Add Task</button>
    </form>
@endif

<br>
<ul>
    @foreach($tasks as $task)
        <li>

            <span>
                    @if($task->is_completed)
                    <del style="color: #999;">{{ $task->title }}</del>
                    <span style="color: green; font-weight: bold; font-size: 0.8em; margin-left: 5px;">(Completed)</span>
                @else
                    <strong style="font-size: 1.1em;">{{ $task->title }}</strong>
                @endif

                @if($task->task_time)
                    <span class="time-tag">⏰ {{ $task->task_time }}</span>
                @endif
                </span>

            <div class="action-buttons">


                @if(!$task->is_completed)
                    <form action="/complete-task/{{ $task->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-done">✔ Done</button>
                    </form>
                @endif


                <a href="/edit-task/{{ $task->id }}" style="text-decoration: none;">
                    <button type="button" class="btn-edit">✏ Edit</button>
                </a>


                <form action="/delete-task/{{ $task->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">🗑 Delete</button>
                </form>

            </div>
        </li>
    @endforeach
</ul>

</body>
</html>
