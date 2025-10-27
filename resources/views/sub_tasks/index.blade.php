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

<div class="container my-5">
        <h2>Sub Tasks for: {{ $mainTask->title }}</h2>

        <div class="d-flex gap-2 mb-3">
            <a href="{{ route('sub_tasks.create', $mainTask->id) }}" class="btn btn-primary">Add Sub Task</a>
            <a href="{{ route('main_tasks.index') }}" class="btn btn-secondary">Back to Main Tasks</a>
        </div>

        <table class="table table-bordered table-hover">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($subTasks as $subTask)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $subTask->title }}</td>
                    <td>{{ $subTask->description }}</td>
                    <td>
                        @php
                            $status = $subTask->status;
                            $statusColors = [
                                'toDo' => 'background-color: #7f8c8d; color: #fff;',       // رمادي
                                'inProgress' => 'background-color: #f1c40f; color: #000;', // أصفر
                                'done' => 'background-color: #2ecc71; color: #fff;',       // أخضر
                            ];
                            $style = $statusColors[$status] ?? 'background-color: #7f8c8d; color: #fff;';
                        @endphp

                                <span style="padding: 3px 8px; border-radius: 5px; font-size: 12px; {{ $style }}">
                {{ ucfirst($status) }}
            </span>
                    </td>

                    <td class="d-flex gap-2">
                        <a href="{{ route('sub_tasks.edit', [$mainTask->id, $subTask->id]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('sub_tasks.destroy', [$mainTask->id, $subTask->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No sub tasks yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
