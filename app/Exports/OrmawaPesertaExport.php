<?php

namespace App\Exports;

use App\Kategori;
use App\Support\Spreadsheet;
use App\Tim;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrmawaPesertaExport implements FromCollection, WithHeadings, ShouldAutoSize, WithColumnFormatting
{
    public $id_ormawa;

    public function __construct($id_ormawa = null)
    {
        $this->id_ormawa = $id_ormawa;
    }

    public function collection(): Collection
    {
        $kategoriQuery = Kategori::query();
        if ($this->id_ormawa) {
            $kategoriQuery->where('id_ormawa', $this->id_ormawa);
        }
        $kategoriIds = $kategoriQuery->pluck('id');

        $tims = Tim::with(['pesertas.mahasiswa', 'kategori'])
            ->whereIn('id_kategori', $kategoriIds)
            ->get();

        $result = [];
        $no = 1;
        foreach ($tims as $tim) {
            foreach ($tim->pesertas as $peserta) {
                if (!$peserta->mahasiswa) {
                    continue;
                }
                $temp = new \stdClass();
                $temp->no = $no++;
                $temp->nim = Spreadsheet::safe($peserta->mahasiswa->nim);
                $temp->nama = Spreadsheet::safe($peserta->mahasiswa->nama);
                $temp->nama_tim = Spreadsheet::safe($tim->nama_tim);
                $temp->kategori = Spreadsheet::safe($tim->kategori->nama_kategori ?? '-');
                $temp->email = Spreadsheet::safe($peserta->mahasiswa->email);
                $temp->no_hp = Spreadsheet::safe($peserta->mahasiswa->no_hp);
                $result[] = $temp;
            }
        }

        return collect($result);
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama',
            'Nama Tim',
            'Kategori/Bidang',
            'Email',
            'No HP'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => '@',
            'G' => '@'
        ];
    }
}
