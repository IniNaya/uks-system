<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use App\Models\Kunjungan;
use App\Models\Aturan;
use App\Models\Obat;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    /**
     * Display the diagnosa form.
     */
    public function index($kunjungan_id)
    {
        $kunjungan = Kunjungan::with('siswa')->findOrFail($kunjungan_id);
        $aturans = Aturan::all();
        return view('diagnosa.form', compact('kunjungan', 'aturans'));
    }

    /**
     * Process the diagnosa based on selected gejala.
     */
    public function proses(Request $request, $kunjungan_id)
    {
        $kunjungan = Kunjungan::findOrFail($kunjungan_id);

        $validated = $request->validate([
            'gejala' => 'required|array',
            'gejala.*' => 'exists:aturans,id',
        ]);

        $gejalaIds = $validated['gejala'];
        $aturans = Aturan::with('obats')->whereIn('id', $gejalaIds)->get();

        // Rule-based logic: Determine tingkat based on gejala
        $tingkat = 'ringan';
        $hasil = [];
        $rekomendasi = [];
        $rekomendasiObat = collect();

        foreach ($aturans as $aturan) {
            $hasil[] = $aturan->nama_gejala . ' (' . $aturan->kode_gejala . ')';
            $rekomendasi[] = $aturan->solusi;

            // Collect recommended medicines for this aturan
            foreach ($aturan->obats as $obat) {
                $rekomendasiObat->push([
                    'obat' => $obat,
                    'keterangan' => $obat->pivot->keterangan,
                    'aturan' => $aturan->nama_gejala
                ]);
            }

            // Determine highest tingkat
            if ($aturan->tingkat === 'berat') {
                $tingkat = 'berat';
            } elseif ($aturan->tingkat === 'sedang' && $tingkat !== 'berat') {
                $tingkat = 'sedang';
            }
        }

        $hasilText = implode(', ', $hasil);
        $rekomendasiText = implode(' | ', $rekomendasi);
        
        // Remove duplicate medicines (same obat_id)
        $rekomendasiObat = $rekomendasiObat->unique(function ($item) {
            return $item['obat']->id;
        })->values();

        // Check if diagnosa already exists
        $diagnosa = Diagnosa::where('kunjungan_id', $kunjungan_id)->first();

        if ($diagnosa) {
            $diagnosa->update([
                'hasil' => $hasilText,
                'tingkat' => $tingkat,
                'rekomendasi' => $rekomendasiText,
            ]);
        } else {
            $diagnosa = Diagnosa::create([
                'kunjungan_id' => $kunjungan_id,
                'hasil' => $hasilText,
                'tingkat' => $tingkat,
                'rekomendasi' => $rekomendasiText,
            ]);
        }

        // Store recommended medicines in session to pass to view
        session(['rekomendasi_obat_' . $kunjungan_id => $rekomendasiObat]);

        return redirect()->route('diagnosa.hasil', $kunjungan_id)
            ->with('success', 'Diagnosa berhasil diproses.');
    }

    /**
     * Display the diagnosa result.
     */
    public function hasil($kunjungan_id)
    {
        $kunjungan = Kunjungan::with(['siswa', 'diagnosa'])->findOrFail($kunjungan_id);
        
        if (!$kunjungan->diagnosa) {
            return redirect()->route('diagnosa.form', $kunjungan_id)
                ->with('error', 'Diagnosa belum dilakukan. Silakan lakukan diagnosa terlebih dahulu.');
        }

        // Get recommended medicines from session or recalculate
        $rekomendasiObat = session('rekomendasi_obat_' . $kunjungan_id, collect());
        
        // If not in session, try to get from aturan based on diagnosa hasil
        if ($rekomendasiObat->isEmpty()) {
            // Parse hasil diagnosa to get aturan IDs (if stored)
            // For now, we'll get from all aturans that match the gejala names
            $hasilDiagnosa = $kunjungan->diagnosa->hasil;
            $aturans = Aturan::with('obats')->get();
            $rekomendasiObat = collect();
            
            foreach ($aturans as $aturan) {
                if (str_contains($hasilDiagnosa, $aturan->nama_gejala)) {
                    foreach ($aturan->obats as $obat) {
                        $rekomendasiObat->push([
                            'obat' => $obat,
                            'keterangan' => $obat->pivot->keterangan,
                            'aturan' => $aturan->nama_gejala
                        ]);
                    }
                }
            }
            
            $rekomendasiObat = $rekomendasiObat->unique(function ($item) {
                return $item['obat']->id;
            })->values();
        }

        return view('diagnosa.hasil', compact('kunjungan', 'rekomendasiObat'));
    }
}
