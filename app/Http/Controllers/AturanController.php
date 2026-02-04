<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Obat;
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
        $aturan = Aturan::with('obats')->findOrFail($id);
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

    /**
     * Attach obat to aturan (add recommendation)
     */
    public function attachObat(Request $request, string $id)
    {
        $aturan = Aturan::findOrFail($id);
        
        $validated = $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // Check if already attached
        if (!$aturan->obats()->where('obat_id', $validated['obat_id'])->exists()) {
            $aturan->obats()->attach($validated['obat_id'], [
                'keterangan' => $validated['keterangan'] ?? null
            ]);
            
            return redirect()->route('aturan.show', $id)
                ->with('success', 'Obat berhasil ditambahkan ke rekomendasi.');
        }

        return redirect()->route('aturan.show', $id)
            ->with('error', 'Obat sudah ada dalam rekomendasi.');
    }

    /**
     * Detach obat from aturan (remove recommendation)
     */
    public function detachObat(string $id, string $obat_id)
    {
        $aturan = Aturan::findOrFail($id);
        $aturan->obats()->detach($obat_id);

        return redirect()->route('aturan.show', $id)
            ->with('success', 'Obat berhasil dihapus dari rekomendasi.');
    }
}
