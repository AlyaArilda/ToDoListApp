@extends('layout.app')

@section('content')

<div class="task-card">

    <h2>Update Task</h2>
    <p>Update your task and fill the form below.</p>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Your Task</label>
            <input type="text" name="title" value="{{ $task->title }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Detail</label>
            <textarea class="form-control" name="description" rows="4">{{ $task->description }}</textarea>
        </div>

        <div class="form-group">
    <label>Status</label>

    <select class="form-control" name="status">

        <option value="Pending"
            {{ $task->status == 'Pending' ? 'selected' : '' }}>
            Pending
        </option>

        <option value="In Progress"
            {{ $task->status == 'In Progress' ? 'selected' : '' }}>
            In Progress
        </option>

        <option value="Done"
            {{ $task->status == 'Done' ? 'selected' : '' }}>
            Done
        </option>

    </select>
</div>

        <div class="form-group">
    <label>Priority</label>

    <select class="form-control" name="priority">

        <option value="High"
            {{ $task->priority == 'High' ? 'selected' : '' }}>
            High
        </option>

        <option value="Medium"
            {{ $task->priority == 'Medium' ? 'selected' : '' }}>
            Medium
        </option>

        <option value="Low"
            {{ $task->priority == 'Low' ? 'selected' : '' }}>
            Low
        </option>

    </select>
</div>
        <div class="button-group">

            <a href="{{ route('tasks.index') }}" class="btn-back">
                ← Back
            </a>

            <button type="submit" class="btn-save">
                Save Task
            </button>

        </div>

    </form>

</div>
@endsection