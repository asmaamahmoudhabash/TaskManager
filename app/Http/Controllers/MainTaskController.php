<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MainTask;

class MainTaskController extends Controller
{

    public function index(): \Illuminate\View\View
    {
        $tasks = MainTask::where('user_id', 1)->get();
        return view('main_tasks.index', compact('tasks'));
    }


    public function create(): \Illuminate\View\View
    {
        return view('main_tasks.create');
    }



    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        MainTask::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => 1,
        ]);

        return redirect()->route('main_tasks.index');
    }


    public function edit(MainTask $mainTask): \Illuminate\View\View
    {
        return view('main_tasks.edit', compact('mainTask'));
    }


    public function update(Request $request, MainTask $mainTask): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $mainTask->update($request->only('title', 'description'));

        return redirect()->route('main_tasks.index');
    }

    public function destroy(MainTask $mainTask): \Illuminate\Http\RedirectResponse
    {
        $mainTask->delete();
        return redirect()->route('main_tasks.index');
    }
}
