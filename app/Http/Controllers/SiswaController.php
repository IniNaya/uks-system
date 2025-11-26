<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $perPage = (int) $request->integer('per_page', 10);
        $sort = $request->string('sort', 'nama')->toString();
        $dir = strtolower($request->string('dir', 'asc')->toString()) === 'desc' ? 'desc' : 'asc';
        
        // Whitelist kolom untuk sort
        $sortable = [
            'nama' => 'nama',
            'nisn' => 'nisn',
            'tgl_lahir' => 'tanggal_lahir',
            'jenis_kelamin' => 'jk'
        ];
        $sortCol = $sortable[$sort] ?? 'nama';
        
        // Validasi per_page
        if (!in_array($perPage, [10, 20, 50])) {
            $perPage = 10;
        }
        
        $query = Siswa::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function($subQ) use ($search) {
                    $subQ->where('nama', 'like', "%{$search}%")
                         ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->where('status', 'aktif') // Hanya tampilkan siswa aktif secara default
            ->orderBy($sortCol, $dir);
        
        $siswa = $query->paginate($perPage)->appends([
            'search' => $search,
            'per_page' => $perPage,
            'sort' => $sort,
            'dir' => $dir,
        ]);
        
        // Get all siswa for autocomplete
        $allSiswas = Siswa::select('id', 'nama', 'nisn')->get();
        
        return view('siswa.index', compact('siswa', 'allSiswas', 'search', 'perPage', 'sort', 'dir', 'sortable'));
    }

    /**
     * Get siswa data for autocomplete
     */
    public function autocomplete(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 1) {
            return response()->json([]);
        }
        
        $siswas = Siswa::select('id', 'nama', 'nisn')
            ->where(function($q) use ($query) {
                $q->where('nama', 'like', '%' . $query . '%')
                  ->orWhere('nisn', 'like', '%' . $query . '%');
            })
            ->limit(10)
            ->get();
        
        return response()->json($siswas);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|unique:siswas,nisn',
            'jk' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'nullable|string|max:10',
            'nik' => 'required|string|unique:siswas,nik',
            'alamat' => 'nullable|string',
            'berat_badan' => 'nullable|string|max:10',
            'tinggi_badan' => 'nullable|string|max:10',
            'status' => 'nullable|in:aktif,pindah',
        ]);

        // Set default status jika tidak diisi
        if (!isset($validated['status'])) {
            $validated['status'] = 'aktif';
        }

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $siswa = Siswa::with('kunjungans')->findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|unique:siswas,nisn,' . $id,
            'jk' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'nullable|string|max:10',
            'nik' => 'required|string|unique:siswas,nik,' . $id,
            'alamat' => 'nullable|string',
            'berat_badan' => 'nullable|string|max:10',
            'tinggi_badan' => 'nullable|string|max:10',
            'status' => 'nullable|in:aktif,pindah',
        ]);

        // Set default status jika tidak diisi
        if (!isset($validated['status'])) {
            $validated['status'] = 'aktif';
        }

        $siswa->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
