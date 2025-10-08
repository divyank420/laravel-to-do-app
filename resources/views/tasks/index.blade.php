@extends('layout')

@section('content')
<div class="card w-full">
    <section>
    @php
    use Illuminate\Support\Facades\Crypt;
    $isEditing = isset($editingTask) && $editingTask;
    $formAction = $isEditing
    ? url('/tasks/' . Crypt::encryptString((string) $editingTask->id) . (request('status') ? '?status=' . request('status') : ''))
    : url('/tasks');
    @endphp
        <form id="task-form" method="POST" action="{{ $formAction }}" class="form grid gap-6">
            @csrf
            @if($isEditing)
            @method('PATCH')
            <input type="hidden" name="editing" value="{{ $editingTask->id }}">
            @endif
            <div class="grid gap-2">
                <label for="task_description">Description</label>
                <div class="grid grid-cols-[1fr_180px] gap-2">
                    <input type="text" id="task_description" name="description" value="{{ old('description', $isEditing ? $editingTask->description : '') }}" placeholder="describe the task..." tabindex="1" autofocus />
                    <div class="flex gap-2">
                        <button type="submit" class="btn {{!$isEditing?'w-full':''}}" tabindex="3">{{ $isEditing ? 'Update Task' : 'Add Task' }}</button>
                        @if($isEditing)
                        <a href="/{{ request('status') ? '?status=' . request('status') : '' }}">
                            <button type="button" class="btn-destructive" tabindex="4">Cancel</button>
                        </a>
                        @endif
                    </div>
                    @error('description')
                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="grid gap-2">
                <label for="task_due_date">Due date (optional)</label>
                <input id="task_due_date" type="date" name="due_date" value="{{ old('due_date', $isEditing && $editingTask->due_date ? $editingTask->due_date->toDateString() : '') }}" tabindex="2" />
                @error('due_date')
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>
        </form>
    </section>
    <hr />
    <!-- Task list -->
    <section>
        <form class="form flex gap-2 mb-6" method="get" action="{{ url('/') }}">
            <label for="filter_status">Filter tasks</label>
            <select id="filter_status" name="status">
                <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>All</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
            <input type="search" name="q" placeholder="Search tasks..." value="{{ request('q', $q ?? '') }}" class="border rounded-md px-2 py-1 w-80" />
            <button type="submit" class="btn">Filter</button>
            @if(request('status') || request('q'))
            <a href="{{ url('/') }}" class="btn-destructive">Reset</a>
            @endif
        </form>
    <ul class="grid gap-2 tasks-scroll" @if(count($tasks) > 5) style="height:350px; overflow-y:auto;" @endif>
            @php
            $addedTaskId = session('added_task_id');
            @endphp

            @forelse ($tasks as $task)
            @php
            $isNew = $addedTaskId && $addedTaskId == $task->id;
            @endphp
            <li class="flex items-center gap-4 p-2 border-b {{ $isNew ? 'bg-yellow-100 animate-fade' : '' }}">
                @php $token = Crypt::encryptString((string) $task->id); @endphp
                <a href="/tasks/{{ $token }}/edit{{ request('status') || request('q') ? '?' . http_build_query(array_filter(['status' => request('status'), 'q' => request('q')])) : '' }}"
                    class="flex items-center gap-4 w-full {{ $task->done ? 'cursor-not-allowed opacity-50 pointer-events-none' : '' }}">
                    <div class="flex flex-col gap-2 mr-auto">
                        <p class="text-sm font-medium leading-none {{ $task->done ? 'line-through text-gray-500' : '' }}">{{ $task->description }}</p>
                        <p class="text-xs font-muted leading-none {{ $task->done ? 'line-through text-gray-500' : '' }}">{{ $task->due_date ? $task->due_date_formatted : 'No due date' }}</p>
                    </div>
                </a>
                <div>
                    @if (! $task->done)
                    @php $patchToken = Crypt::encryptString((string) $task->id); @endphp
                    <form method="POST" class="form" action="/tasks/{{ $patchToken }}{{ request('status') || request('q') ? '?' . http_build_query(array_filter(['status' => request('status'), 'q' => request('q')])) : '' }}" style="display:inline-block">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="mark_done" value="1">
                        <button type="submit" class="btn-sm-outline">Done</button>
                    </form>
                    @endif
                </div>
            </li>
            @empty
            <li class="p-2 text-gray-600">No tasks yet.</li>
            @endforelse
        </ul>
    </section>

</div>

@endsection