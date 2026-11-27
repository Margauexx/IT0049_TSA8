<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['pending', 'done'])],
        ];
    }

    public function index(): View
    {
        $tasks = Task::where('is_archived', false)
            ->orderBy('due_date')
            ->orderBy('id')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task): View
    {
        abort_if($task->is_archived, 404);

        return view('tasks.show', compact('task'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Task::create($request->validate($this->rules()));

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        abort_if($task->is_archived, 404);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);

        $validated = $request->validate($this->rules());
        $wasDone = $task->status === 'done';

        $task->update($validated);

        if (! $wasDone && $task->status === 'done') {
            Mail::to(config('tasks.completion_recipient'))
                ->send(new TaskCompletedMail($task));
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);

        $task->update(['is_archived' => true]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task archived.');
    }
}
