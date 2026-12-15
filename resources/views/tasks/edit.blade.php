@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ url("/tasks/{$task->id}") }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Tugas</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $task->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" class="form-control" rows="3" required>{{ old('description', $task->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-control">
                        @foreach (['pending', 'completed'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-solid theme-primary">Simpan</button>
                <a href="{{ url('/') }}" class="btn btn-outline theme-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
