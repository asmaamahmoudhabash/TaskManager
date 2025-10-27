<!DOCTYPE html>
<html>
<head>
    <title>Edit Main Task</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f9fc; padding: 20px; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { padding: 8px 15px; margin-top: 15px; border: none; border-radius: 5px; background: #3498db; color: #fff; cursor: pointer; }
        button:hover { background: #2980b9; }
        a { text-decoration: none; color: #3498db; }
        .btn { padding: 5px 12px; border-radius: 5px; background: #3498db; color: #fff; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #2980b9; }
        .actions form { display: inline; }
    </style>
</head>
<body>


<div class="container my-5">
        <h2>Edit Sub Task</h2>

        <form action="{{ route('sub_tasks.update', [$mainTaskId, $subTask->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" class="form-control"
                       value="{{ old('title', $subTask->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control">{{ old('description', $subTask->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="toDo" {{ old('status', $subTask->status)=='toDo' ? 'selected' : '' }}>To Do</option>
                    <option value="inProgress" {{ old('status', $subTask->status)=='inProgress' ? 'selected' : '' }}>In Progress</option>
                    <option value="done" {{ old('status', $subTask->status)=='done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update Sub Task</button>
            <a href="{{ route('sub_tasks.index', $mainTaskId) }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>
</html>
