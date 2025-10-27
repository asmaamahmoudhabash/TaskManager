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

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
    <h1>Add Main Task</h1>

    <div class="d-flex flex-wrap gap-3 mb-3">


        <a href="{{ route('dashboard') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </div>



</div>

<form method="POST" action="{{ route('main_tasks.store') }}">
    @csrf
    <label>Title</label>
    <input type="text" name="title" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <button type="submit">Save Task</button>
</form>



@if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
</body>
</html>
