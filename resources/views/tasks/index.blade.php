@extends('layout.app')

@section('content')

<body>

<div class="container">
    @if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

    <!-- Header -->
    <div class="header">

        <div>
            <h2>Task Management</h2>
            <p>Manage your daily activities.</p>
        </div>

        <!-- nanti href diganti route create -->
        <a href="{{ route('tasks.create') }}" class="btn btn-add">
            + Add Task
        </a>

        <form action="{{ route('tasks.index') }}" method="GET" class="search-form">

    {{-- <input
        type="text"
        name="search"
        placeholder="Search task..."
        value="{{ request('search') }}">

    <button type="submit">
        Search
    </button> --}}

</form>

    </div>


    <!-- Table -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th width="5%">No</th>

                    <th width="18%">Task</th>

                    <th>Description</th>

                    <th width="15%">Status</th>

                    <th width="15%">Priority</th>

                    <th width="10%">Update</th>

                    <th width="10%">Delete</th>

                </tr>

            </thead>


            <tbody>
@foreach ( $tasks as $task )

                <tr>

<td>
    {{ ($tasks->currentPage() - 1) * $tasks->perPage() + $loop->iteration }}
</td>
                    <td>{{ $task->title}}</td>
                    <td>{{ $task->description}}</td>
<td>
    <span class="status {{ strtolower(str_replace(' ', '-', $task->status)) }}">
        {{ $task->status }}
    </span>
</td>                    <td>{{ $task->priority}}</td>

                    </td>

                    <td>

                        <!-- nanti href route edit -->
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-update">
                            Update
                        </a>

                    </td>

                    <td>
                        <form action="{{ route('tasks.destroy', $task->id) }}"
                        method="POST"
                        style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button  type="submit" class="btn btn-delete">
                            Delete</button>

                        </form>

                    </td>

                </tr>
@endforeach


            </tbody>

        </table>

    </div>



    <!-- Footer -->

    <div class="footer">

        <a href="#" class="btn btn-back">
            ← Back
        </a>

        
<div class="pagination-wrapper">
{{ $tasks->appends(request()->query())->links() }}</div>


    </div>

</div>

</body>

@endsection