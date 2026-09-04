@extends('layout.app')

@section('content')

<div class="task-card">

    <h2>Create Task</h2>
    <p>Create your task and fill the form below.</p>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Your Task</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="form-group">
            <label>Detail</label>
            <textarea class="form-control" name="description" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select class="form-control" name="status">
                <option>Pending</option>
                <option>In Progress</option>
                <option>Done</option>
            </select>
        </div>

        <div class="form-group">
            <label>Priority</label>
            <select class="form-control" name="priority">
                <option>High</option>
                <option>Medium</option>
                <option>Low</option>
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