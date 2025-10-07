<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\Concerns\FetchesTasks;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use FetchesTasks;
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = $request->query('q');

        $tasks = $this->fetchTasks($status, $q);

        return view('tasks.index', [
            'tasks' => $tasks,
            'status' => $status,
            'editingTask' => null,
            'q' => $q,
        ]);
    }

    public function edit($token, Request $request)
    {
        try {
            $id = Crypt::decryptString($token);
        } catch (\Exception $e) {
            abort(404);
        }

        $task = Task::findOrFail($id);
        $status = $request->query('status');
        $q = $request->query('q');

        $tasks = $this->fetchTasks($status, $q);

        return view('tasks.index', [
            'tasks' => $tasks,
            'status' => $status,
            'editingTask' => $task,
            'q' => $q,
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        $validated = $request->validated();

        $task = Task::create([
            'description' => $validated['description'],
            'due_date' => $validated['due_date'] ?? null,
            'done' => false,
        ]);

        return redirect('/')->with('added_task_id', $task->id);
    }

    public function update(UpdateTaskRequest $request, $token)
    {
        try {
            $id = Crypt::decryptString($token);
        } catch (\Exception $e) {
            abort(404);
        }

        $task = Task::findOrFail($id);
        if ($request->has('mark_done') || ($request->has('done') && $request->boolean('done'))) {
            $task->done = true;
            $task->save();
        } else {
            $validated = $request->validated();
            $task->description = $validated['description'];
            $task->due_date = $validated['due_date'] ?? null;
            $task->save();
        }

        $status = $request->query('status');
        $q = $request->query('q');
        $redirect = '/';
        $params = [];
        if ($status) {
            $params['status'] = $status;
        }
        if ($q) {
            $params['q'] = $q;
        }
        if (count($params)) {
            $redirect .= '?' . http_build_query($params);
        }

        return redirect($redirect);
    }
}
