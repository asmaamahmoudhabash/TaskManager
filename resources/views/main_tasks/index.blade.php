<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f9fc; padding: 20px; }
        h1, h2 { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #3498db; color: white; }
        a { text-decoration: none; color: #3498db; }
        .btn { padding: 5px 12px; border-radius: 5px; background: #3498db; color: #fff; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #2980b9; }
        .btn-delete { background: #e74c3c; }
        .btn-delete:hover { background: #c0392b; }
        .actions form { display: inline; }
        .subtasks { margin-top: 10px; margin-left: 20px; }
        .subtasks table { width: 95%; }
        .badge { padding: 3px 8px; border-radius: 5px; color: #fff; font-size: 12px; }
        .toDo { background: #7f8c8d; }
        .inProgress { background: #f1c40f; color:#000; }
        .done { background: #2ecc71; }
    </style>
</head>
<body>

<div>
    <a href="{{ route('main_tasks.create') }}" class="btn">Add Main Task</a>
    <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
</div>

<h2>Main Tasks</h2>

@if(isset($tasks) && $tasks->count() > 0)
    <table>
        <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>
                <td class="actions">
                    <a href="{{ route('main_tasks.edit', $task) }}" class="btn">Edit</a>
                    <form method="POST" action="{{ route('main_tasks.destroy', $task) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Delete</button>
                    </form>
                    <a href="{{ route('sub_tasks.create', $task->id) }}" class="btn">+ Sub Task</a>
                </td>
            </tr>

            {{-- Sub Tasks Table --}}
            @if($task->subTasks->count() > 0)
                <tr>
                    <td colspan="3" class="subtasks">
                        <table>
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($task->subTasks as $index => $sub)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $sub->title }}</td>
                                    <td>{{ $sub->description }}</td>
                                    <td>
                                        <span class="badge {{ $sub->status }}">{{ ucfirst($sub->status) }}</span>
                                    </td>
                                    <td class="actions">
                                        <a href="{{ route('sub_tasks.edit', [$task->id, $sub->id]) }}" class="btn">Edit</a>
                                        <form method="POST" action="{{ route('sub_tasks.destroy', [$task->id, $sub->id]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
@else
    <p>No main tasks found. Add a new task to get started!</p>
@endif

</body>
</html>
