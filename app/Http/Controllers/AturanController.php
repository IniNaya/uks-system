<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use Illuminate\Http\Request;

class AturanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aturans = Aturan::latest()->paginate(10);
        return view('aturan.index', compact('aturans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('aturan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gejala' => 'required|string|max:255',
            'kode_gejala' => 'required|string|unique:aturans,kode_gejala',
            'solusi' => 'required|string',
            'tingkat' => 'required|in:ringan,sedang,berat',
        ]);

        Aturan::create($validated);

        return redirect()->route('aturan.index')
            ->with('success', 'Data aturan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $aturan = Aturan::findOrFail($id);
        return view('aturan.show', compact('aturan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $aturan = Aturan::findOrFail($id);
        return view('aturan.edit', compact('aturan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $aturan = Aturan::findOrFail($id);

        $validated = $request->validate([
            'nama_gejala' => 'required|string|max:255',
            'kode_gejala' => 'required|string|unique:aturans,kode_gejala,' . $id,
            'solusi' => 'required|string',
            'tingkat' => 'required|in:ringan,sedang,berat',
        ]);

        $aturan->update($validated);

        return redirect()->route('aturan.index')
            ->with('success', 'Data aturan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $aturan = Aturan::findOrFail($id);
        $aturan->delete();

        return redirect()->route('aturan.index')
            ->with('success', 'Data aturan berhasil dihapus.');
    }
}
