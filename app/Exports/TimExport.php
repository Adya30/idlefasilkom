<?php

namespace App\Exports;

use App\Kategori;
use App\Support\Spreadsheet;
use App\Tim;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TimExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public $id_ormawa;

    public function __construct($id_ormawa = null)
    {
        $this->id_ormawa = $id_ormawa;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): Collection
    {
        $query = Tim::with('kategori', 'mahasiswa');

        if ($this->id_ormawa) {
            $kategoriIds = Kategori::where('id_ormawa', $this->id_ormawa)->pluck('id');
            $query->whereIn('id_kategori', $kategoriIds);
        }

        $tims = $query->get();
        $result = [];
        foreach ($tims as $tim){
            $temp = new \stdClass();
            $temp->kategori = Spreadsheet::safe($tim->kategori->nama_kategori ?? '-');
            $temp->nama_tim = Spreadsheet::safe($tim->nama_tim);
            $temp->ketua_tim = Spreadsheet::safe(($tim->mahasiswa->nama ?? '-') . "(" . ($tim->mahasiswa->nim ?? '-') . ")");
            $temp->email = Spreadsheet::safe($tim->mahasiswa->email ?? '-');
            $temp->no_hp = Spreadsheet::safe($tim->mahasiswa->no_hp ?? '-');
            array_push($result, $temp);
        }
        return collect($result);
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Nama Tim',
            'Ketua',
            'Email',
            'No HP'
        ];
    }
}
