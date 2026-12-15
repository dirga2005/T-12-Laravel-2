@extends('layouts.app')

@section('title', 'To Do List')

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <h2 class="fs-md fw-semibold mb-2">Tambah Tugas</h2>

            <form action="{{ url('/tasks') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Tugas</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-solid theme-primary">Tambah</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="fs-md fw-semibold mb-2">Daftar Tugas</h2>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Tugas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <td class="fw-bold">{{ $task->name }}</td>
                                <td>{{ $task->description }}</td>
                                <td>
                                    <span class="badge {{ $task->status === 'completed' ? 'theme-success' : 'theme-warning' }}">
                                        {{ $task->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ url("/tasks/{$task->id}/edit") }}" class="btn btn-outline theme-primary btn-sm">Edit</a>

                                        <form action="{{ url("/tasks/{$task->id}") }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline theme-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center fg-3">Belum ada tugas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
