
<!DOCTYPE html>
<html>
<head>
    <title>Add Main Task</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f9fc; padding: 20px; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { padding: 8px 15px; margin-top: 15px; border: none; border-radius: 5px; background: #3498db; color: #fff; cursor: pointer; }
        button:hover { background: #2980b9; }
        th { background: #3498db; color: white; }
        a { text-decoration: none; color: #3498db; }
        .btn { padding: 5px 12px; border-radius: 5px; background: #3498db; color: #fff; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #2980b9; }
        .actions form { display: inline; }
        .logout { float: right; }
    </style>
</head>
<body>


<div class="container my-5">
    <h2>Add Sub Task for: {{ $mainTask->title }}</h2>

    <form action="{{ route('sub_tasks.store', $mainTask->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="toDo" {{ old('status')=='toDo' ? 'selected' : '' }}>To Do</option>
                <option value="inProgress" {{ old('status')=='inProgress' ? 'selected' : '' }}>In Progress</option>
                <option value="done" {{ old('status')=='done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Sub Task</button>
        <a href="{{ route('sub_tasks.index', $mainTask->id) }}" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>

