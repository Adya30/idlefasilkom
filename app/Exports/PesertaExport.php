<?php

namespace App\Exports;

use App\Support\Spreadsheet;
use App\Tim;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PesertaExport implements FromCollection, WithHeadings, ShouldAutoSize, WithColumnFormatting
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public $kategori;

    public $babak;

    public function __construct($kategori, $babak = 0)
    {
        $this->kategori = $kategori;
        $this->babak = $babak;
    }

    public function collection(): Collection
    {
        if($this->babak == 0){
            $tims = Tim::with('pesertas.mahasiswa')->where('id_kategori', $this->kategori)->get();
        } else {
            $tims = Tim::with('pesertas.mahasiswa')
                ->where('id_kategori', $this->kategori)
                ->where('babak', $this->babak)
                ->get();
        }

        $result = [];
        foreach($tims as $tim){
            foreach ($tim->pesertas as $peserta){
                if (!$peserta->mahasiswa) {
                    continue;
                }
                $temp = new \stdClass();
                $temp->kategori = Spreadsheet::safe($tim->kategori->nama_kategori ?? '-');
                $temp->nama_tim = Spreadsheet::safe($tim->nama_tim);
                $temp->nim = Spreadsheet::safe($peserta->mahasiswa->nim);
                $temp->nama = Spreadsheet::safe($peserta->mahasiswa->nama);
                $temp->email = Spreadsheet::safe($peserta->mahasiswa->email);
                $temp->no_hp = Spreadsheet::safe($peserta->mahasiswa->no_hp);
                array_push($result, $temp);
            }
        }
        return collect($result);
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Nama Tim',
            'NIM',
            'Nama',
            'Email',
            'No HP'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => '@',
            'C' => '@'
        ];
    }

}
