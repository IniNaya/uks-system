<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Kunjungan::with(['siswa', 'diagnosa']);

        if ($this->startDate) {
            $query->where('tanggal', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('tanggal', '<=', $this->endDate);
        }

        return $query->orderBy('tanggal', 'desc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'NISN',
            'Nama Siswa',
            'Jenis Kelamin',
            'Keluhan',
            'Catatan',
            'Gejala',
            'Tingkat Keparahan',
            'Rekomendasi',
        ];
    }

    /**
     * @param mixed $kunjungan
     * @return array
     */
    public function map($kunjungan): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            \Carbon\Carbon::parse($kunjungan->tanggal)->format('d/m/Y'),
            $kunjungan->siswa->nisn ?? '-',
            $kunjungan->siswa->nama ?? '-',
            $kunjungan->siswa->jk === 'L' ? 'Laki-laki' : 'Perempuan',
            $kunjungan->keluhan,
            $kunjungan->catatan ?? '-',
            $kunjungan->diagnosa->hasil ?? '-',
            $kunjungan->diagnosa->tingkat ?? '-',
            $kunjungan->diagnosa->rekomendasi ?? '-',
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Data Kunjungan';
    }
}
