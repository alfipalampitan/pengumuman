<?php

namespace App\Imports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SantriImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     */
    public function model(array $row)
    {
        return new Santri([
            'nisn' => $row['nisn'],
            'nama' => $row['nama'],
            'kelas' => $row['kelas'],
            'tanggal_lahir' => $row['tanggal_lahir'],
            'status' => $row['status'],
            'ranking' => $row['ranking'],
            'nilai_rata_rata' => $row['nilai_rata_rata'],
            'predikat' => $row['predikat'],
            'pesan' => $row['pesan'],
            'tahun_ajaran' => $row['tahun_ajaran'],
        ]);
    }
}