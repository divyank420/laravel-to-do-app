<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Task;

trait FetchesTasks
{
    protected function fetchTasks(?string $status, ?string $q)
    {
        $query = Task::query();

        if ($status === 'overdue') {
            $query->where('done', false)->whereDate('due_date', '<', now()->toDateString());
        } elseif ($status === 'open') {
            $query->where('done', false);
        }

        if ($q) {
            $query->where('description', 'like', '%' . $q . '%');
        }

        return $query
            ->orderByRaw('CASE WHEN done = 1 THEN 1 ELSE 0 END')
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
