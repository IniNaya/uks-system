<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Exports\KunjunganExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kunjungans = Kunjungan::with(['siswa', 'diagnosa'])->latest()->paginate(10);
        return view('kunjungan.index', compact('kunjungans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        return view('kunjungan.create', compact('siswas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'keluhan' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $kunjungan = Kunjungan::create($validated);

        return redirect()->route('diagnosa.form', $kunjungan->id)
            ->with('success', 'Kunjungan berhasil ditambahkan. Silakan lakukan diagnosa.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kunjungan = Kunjungan::with(['siswa', 'diagnosa'])->findOrFail($id);
        return view('kunjungan.show', compact('kunjungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $siswas = Siswa::orderBy('nama')->get();
        return view('kunjungan.edit', compact('kunjungan', 'siswas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'keluhan' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $kunjungan->update($validated);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->delete();

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }

    /**
     * Export kunjungan to Excel
     */
    public function export(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $filename = 'Data_Kunjungan_UKS';
        if ($startDate && $endDate) {
            $filename .= '_' . date('Y-m-d', strtotime($startDate)) . '_' . date('Y-m-d', strtotime($endDate));
        } else {
            $filename .= '_' . date('Y-m-d');
        }
        $filename .= '.xlsx';

        return Excel::download(new KunjunganExport($startDate, $endDate), $filename);
    }
}
