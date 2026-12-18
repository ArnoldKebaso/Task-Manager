@extends('layouts.app')

@section('title', 'Edit task')

@section('content')
    <a class="back-link" href="{{ route('tasks.index', ['project' => $task->project_id]) }}"><x-icon name="back" /> Back to tasks</a>
    <div class="page-heading">
        <div>
            <h1>Edit task</h1>
            <p>Priority #{{ $task->priority }}</p>
        </div>
    </div>
    <section class="panel composer" aria-label="Edit task">
        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')
            <label for="name">Task name</label>
            <input id="name" name="name" value="{{ old('name', $task->name) }}" required maxlength="255"
                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <p class="field-error" id="name-error">{{ $message }}</p>
            @enderror
            <div class="form-actions">
                <button class="button primary" type="submit">Save changes</button>
                <a class="button secondary" href="{{ route('tasks.index', ['project' => $task->project_id]) }}">Cancel</a>
            </div>
        </form>
    </section>
@endsection
