<?php
namespace App\Http\Controllers;

use App\Models\SubTask;
use App\Models\MainTask;
use Illuminate\Http\Request;

class SubTaskController extends Controller
{
    public function index($mainTaskId)
    {
        $mainTask = MainTask::findOrFail($mainTaskId);
        $subTasks = $mainTask->subTasks;
        return view('sub_tasks.index', compact('mainTask', 'subTasks'));
    }

    public function create($mainTaskId)
    {
        $mainTask = MainTask::findOrFail($mainTaskId);
        return view('sub_tasks.create', compact('mainTask'));
    }

    public function store(Request $request, $mainTaskId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:toDo,inProgress,done',
        ]);

        SubTask::create([
            'main_task_id' => $mainTaskId,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('sub_tasks.index', $mainTaskId)->with('success', 'Sub Task added successfully!');
    }

    public function edit($mainTaskId, $id)
    {
        $subTask = SubTask::findOrFail($id);
        return view('sub_tasks.edit', compact('subTask', 'mainTaskId'));
    }

    public function update(Request $request, $mainTaskId, $id)
    {
        $subTask = SubTask::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:toDo,inProgress,done',
        ]);

        $subTask->update($request->only(['title', 'description', 'status']));

        return redirect()->route('sub_tasks.index', $mainTaskId)->with('success', 'Sub Task updated successfully!');
    }

    public function destroy($mainTaskId, $id)
    {
        $subTask = SubTask::findOrFail($id);
        $subTask->delete();

        return redirect()->route('sub_tasks.index', $mainTaskId)->with('success', 'Sub Task deleted successfully!');
    }
}


