<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Karyawan;

class ProjectController extends Controller
{
    // LIST PROJECT UNTUK ADMIN
    public function index()
    {
        $projects = Project::with('karyawans')->get();
        return view('admin.project.index', compact('projects'));
    }

    // SIMPAN PROJECT BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_project' => 'required',
        ]);

        Project::create($request->all());

        return back()->with('success', 'Project berhasil dibuat!');
    }

    // ASSIGN KARYAWAN KE PROJECT
    public function assign(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $project->karyawans()->sync($request->karyawan_ids);

        return back()->with('success', 'Karyawan berhasil di-assign!');
    }

    // PAGE DETAIL PROJECT
    public function detail($id)
    {
        $project = Project::with('karyawans')->findOrFail($id);
        $karyawans = Karyawan::all();

        return view('admin.project.detail', compact('project', 'karyawans'));
    }
}
