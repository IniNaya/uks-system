<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use App\Models\Kunjungan;
use App\Models\Aturan;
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
        $aturans = Aturan::whereIn('id', $gejalaIds)->get();

        // Rule-based logic: Determine tingkat based on gejala
        $tingkat = 'ringan';
        $hasil = [];
        $rekomendasi = [];

        foreach ($aturans as $aturan) {
            $hasil[] = $aturan->nama_gejala . ' (' . $aturan->kode_gejala . ')';
            $rekomendasi[] = $aturan->solusi;

            // Determine highest tingkat
            if ($aturan->tingkat === 'berat') {
                $tingkat = 'berat';
            } elseif ($aturan->tingkat === 'sedang' && $tingkat !== 'berat') {
                $tingkat = 'sedang';
            }
        }

        $hasilText = implode(', ', $hasil);
        $rekomendasiText = implode(' | ', $rekomendasi);

        // Check if diagnosa already exists
        $diagnosa = Diagnosa::where('kunjungan_id', $kunjungan_id)->first();

        if ($diagnosa) {
            $diagnosa->update([
                'hasil' => $hasilText,
                'tingkat' => $tingkat,
                'rekomendasi' => $rekomendasiText,
            ]);
        } else {
            Diagnosa::create([
                'kunjungan_id' => $kunjungan_id,
                'hasil' => $hasilText,
                'tingkat' => $tingkat,
                'rekomendasi' => $rekomendasiText,
            ]);
        }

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

        return view('diagnosa.hasil', compact('kunjungan'));
    }
}
