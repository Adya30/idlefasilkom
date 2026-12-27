<?php

namespace App\Exports;

use App\Mahasiswa;
use App\Support\Spreadsheet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): Collection
    {
        $result = [];
        $mahasiswas = Mahasiswa::with('pesertas')->get();
        foreach ($mahasiswas as $mahasiswa){
            $temp = new \stdClass();
            $temp->nim = Spreadsheet::safe($mahasiswa->nim);
            $temp->nama = Spreadsheet::safe($mahasiswa->nama);
            $temp->email = Spreadsheet::safe($mahasiswa->email);
            $temp->no_hp = Spreadsheet::safe($mahasiswa->no_hp);
            $temp->jumlah_lomba = count($mahasiswa->pesertas);
            array_push($result, $temp);
        }
        return collect($result);
    }

    public function headings(): array
    {
        return [
            'NIM',
            'Nama',
            'Email',
            'No HP',
            'Jumlah Lomba'
        ];
    }
}
