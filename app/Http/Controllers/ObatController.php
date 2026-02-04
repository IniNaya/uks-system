<?php

namespace App\Http\Controllers;

use App\Http\Requests\Obat\StoreObatRequest;
use App\Http\Requests\Obat\UpdateObatRequest;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $perPage = (int) $request->integer('per_page', 10);
        
        $query = Obat::with('stoks')
            ->when($search, function ($q) use ($search) {
                $q->where(function($subQ) use ($search) {
                    $subQ->where('nama', 'like', "%{$search}%")
                         ->orWhere('kode_obat', 'like', "%{$search}%")
                         ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama');
        
        $obats = $query->paginate($perPage)->appends([
            'search' => $search,
            'per_page' => $perPage,
        ]);
        
        return view('obat.index', compact('obats', 'search', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $units = Obat::getUnits();
        $categories = Obat::getCategories();
        
        return view('obat.create', compact('units', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreObatRequest $request)
    {
        Obat::create($request->validated());

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $obat = Obat::with(['stoks' => function($query) {
            $query->orderBy('tanggal', 'desc');
        }])->findOrFail($id);
        
        return view('obat.show', compact('obat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);
        $units = Obat::getUnits();
        $categories = Obat::getCategories();
        
        return view('obat.edit', compact('obat', 'units', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateObatRequest $request, string $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->update($request->validated());

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}

