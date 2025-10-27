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
        .actions form { display: inline; }
        .logout { float: right; }
    </style>
</head>
<body>
<h1>Welcome, {{ $user['name'] }} ({{ $user['email'] }})</h1>
<div>
    <a href="{{ route('logout') }}" class="btn logout">Logout</a>
    <a href="{{ route('main_tasks.create') }}" class="btn">Add Main Task</a>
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
                        <button type="submit" class="btn" style="background:#e74c3c;">Delete</button>

                    </form>
                    <a href="{{ route('sub_tasks.create', $task->id) }}" class="btn">+ Sub Task</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <p>No main tasks found. Add a new task to get started!</p>
@endif
</body>
</html>
