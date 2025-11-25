<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiswaController extends Controller
{
    // Method index dengan search dan pagination
    public function index(Request $request)
    {
        $query = Siswa::query();

        // Handle search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('nama', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('kelas', 'like', '%' . $search . '%');
        }

        // Pagination (10 data per halaman)
        $siswa = $query->paginate(10);

        return view('siswa.index', compact('siswa'));
    }

    public function export(Siswa $siswa)
    {
        $siswa = Siswa::all();

        $filename = "data_siswa_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($siswa) {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, ['ID', 'Nama', 'Email', 'Kelas', 'Alamat']);

            // Data siswa
            foreach ($siswa as $s) {
                fputcsv($file, [$s->id, $s->nama, $s->email, $s->kelas, $s->alamat]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }


    // Method create
    public function create()
    {
        return view('siswa.create');
    }

    // Method store
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:siswa,email',
            'kelas' => 'required|string|max:255',
            'alamat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    // Method show
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    // Method edit
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    // Method update
    public function update(Request $request, Siswa $siswa)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:siswa,email,' . $siswa->id,
            'kelas' => 'required|string|max:255',
            'alamat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate!');
    }

    // Method destroy
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus!');
    }
}
