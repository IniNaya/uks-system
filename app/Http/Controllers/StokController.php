<?php

namespace App\Http\Controllers;

use App\Http\Requests\Stok\StoreStokRequest;
use App\Http\Requests\Stok\UpdateStokRequest;
use App\Models\Obat;
use App\Models\Stok;
use Illuminate\Http\Request;

class StokController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $obatId = $request->integer('obat_id', 0);
        $perPage = (int) $request->integer('per_page', 10);
        
        $query = Stok::with('obat')
            ->when($obatId > 0, function ($q) use ($obatId) {
                $q->where('obat_id', $obatId);
            })
            ->when($search, function ($q) use ($search) {
                $q->whereHas('obat', function($subQ) use ($search) {
                    $subQ->where('nama', 'like', "%{$search}%")
                         ->orWhere('kode_obat', 'like', "%{$search}%");
                });
            })
            ->orderBy('tanggal', 'desc');
        
        $stoks = $query->paginate($perPage)->appends([
            'search' => $search,
            'obat_id' => $obatId,
            'per_page' => $perPage,
        ]);
        
        $obats = Obat::orderBy('nama')->get();
        
        return view('stok.index', compact('stoks', 'obats', 'search', 'obatId', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $obats = Obat::orderBy('nama')->get();
        return view('stok.create', compact('obats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStokRequest $request)
    {
        $validated = $request->validated();
        
        // Hitung sisa stok
        $lastStok = Stok::where('obat_id', $validated['obat_id'])
            ->latest('tanggal')
            ->first();
        
        $sisaStokSebelumnya = $lastStok ? $lastStok->sisa_stok : 0;
        $validated['sisa_stok'] = $sisaStokSebelumnya + $validated['jumlah_masuk'] - ($validated['jumlah_keluar'] ?? 0);
        
        Stok::create($validated);

        return redirect()->route('stok.index')
            ->with('success', 'Data stok berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stok = Stok::with('obat')->findOrFail($id);
        return view('stok.show', compact('stok'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stok = Stok::findOrFail($id);
        $obats = Obat::orderBy('nama')->get();
        return view('stok.edit', compact('stok', 'obats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStokRequest $request, string $id)
    {
        $stok = Stok::findOrFail($id);
        $validated = $request->validated();
        
        // Hitung ulang sisa stok jika ada perubahan
        if ($stok->obat_id != $validated['obat_id'] || 
            $stok->jumlah_masuk != $validated['jumlah_masuk'] || 
            $stok->jumlah_keluar != ($validated['jumlah_keluar'] ?? 0)) {
            
            // Ambil stok terakhir sebelum record ini
            $lastStok = Stok::where('obat_id', $validated['obat_id'])
                ->where('id', '!=', $id)
                ->latest('tanggal')
                ->first();
            
            $sisaStokSebelumnya = $lastStok ? $lastStok->sisa_stok : 0;
            $validated['sisa_stok'] = $sisaStokSebelumnya + $validated['jumlah_masuk'] - ($validated['jumlah_keluar'] ?? 0);
        }
        
        $stok->update($validated);

        return redirect()->route('stok.index')
            ->with('success', 'Data stok berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stok = Stok::findOrFail($id);
        $stok->delete();

        return redirect()->route('stok.index')
            ->with('success', 'Data stok berhasil dihapus.');
    }
}

