@extends('layouts.app')

@section('content')
    <div class="page-heading">
        <h1>Tasks</h1>
        <div class="project-tools">
            <form method="GET" action="{{ route('tasks.index') }}" class="project-picker">
                <label for="project">Project</label>
                <select id="project" name="project" data-project-picker>
                    @foreach ($projects as $option)
                        <option value="{{ $option->id }}" @selected($option->is($project))>{{ $option->name }}</option>
                    @endforeach
                </select>
                <noscript><button class="button secondary" type="submit">Show project</button></noscript>
            </form>
            <details class="project-create" @if ($errors->has('project_name')) open @endif>
                <summary class="button secondary"><x-icon name="plus" /> New project</summary>
                <form method="POST" action="{{ route('projects.store') }}" class="panel project-form">
                    @csrf
                    <label for="project-name">Project name</label>
                    <input id="project-name" name="project_name" value="{{ old('project_name') }}" required maxlength="255"
                           @error('project_name') aria-invalid="true" aria-describedby="project-name-error" @enderror>
                    @error('project_name')
                        <p class="field-error" id="project-name-error">{{ $message }}</p>
                    @enderror
                    <button class="button primary" type="submit">Create project</button>
                </form>
            </details>
        </div>
    </div>

    <section class="panel composer" aria-labelledby="task-name">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <label id="task-name" for="name">New task</label>
            <div class="form-line">
                <input id="name" name="name" value="{{ old('name') }}" placeholder="Task name"
                       required maxlength="255" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                <button class="button primary" type="submit"><x-icon name="plus" /> Add task</button>
            </div>
            @error('name')
                <p class="field-error" id="name-error">{{ $message }}</p>
            @enderror
            @error('project_id')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </form>
    </section>

    <section class="panel queue" aria-labelledby="queue-title">
        <div class="queue-heading">
            <h2 id="queue-title">Priority order</h2>
            @if ($tasks->count() > 1)
                <p id="sort-help">Drag to reorder or focus a handle and press Alt + ↑ or ↓.</p>
            @endif
            <p class="order-status" data-order-status role="status" hidden></p>
        </div>

        @if ($tasks->isEmpty())
            <div class="empty">
                <span class="empty-mark"><x-icon name="list" /></span>
                <h3>No tasks yet</h3>
                <p>Add a task above to start your list.</p>
            </div>
        @else
            <ol class="task-list" data-sortable data-reorder-url="{{ route('tasks.reorder', ['project' => $project->id]) }}">
                @foreach ($tasks as $task)
                    <li class="task-row" data-id="{{ $task->id }}">
                        <button type="button" class="icon-button drag-handle" data-drag-handle
                                aria-label="Reorder {{ $task->name }}" @if ($tasks->count() > 1) aria-describedby="sort-help" @endif
                                aria-keyshortcuts="Alt+ArrowUp Alt+ArrowDown" @disabled($tasks->count() === 1)>
                            <x-icon name="grip" />
                        </button>
                        <span class="priority" data-priority aria-label="Priority {{ $task->priority }}">#{{ $task->priority }}</span>
                        <span class="task-name">{{ $task->name }}</span>
                        <div class="task-actions">
                            <a class="icon-button" href="{{ route('tasks.edit', $task) }}"
                               aria-label="Edit {{ $task->name }}" title="Edit task"><x-icon name="edit" /></a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm-delete>
                                @csrf
                                @method('DELETE')
                                <button class="icon-button danger" type="submit" aria-label="Delete {{ $task->name }}"
                                        title="Delete task"><x-icon name="delete" /></button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
@endsection
