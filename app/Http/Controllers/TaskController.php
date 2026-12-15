<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua tugas di halaman utama
    public function index()
    {
        $tasks = Task::all();

        return view('tasks.index', compact('tasks'));
    }

    // Menyimpan tugas baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Task::create($data);

        return redirect('/')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    // Memperbarui tugas
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
        ]);

        Task::findOrFail($id)->update($data);

        return redirect('/')->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus tugas
    public function delete($id)
    {
        Task::findOrFail($id)->delete();

        return redirect('/')->with('success', 'Tugas berhasil dihapus.');
    }
}
