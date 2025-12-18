<?php

namespace App\Exports;

use App\Models\Menu;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MenuExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Menu::all();
    }

    // membuat isi th
    public function headings(): array
    {
        return ['No', 'Nama Menu', 'Deskripsi', 'Harga', 'Gambar'];
    }

    // mengisi td
    public function map($menu): array
    {
        return [
            ++$this->key,
            $menu->name,
            $menu->description,
            $menu->price,
            $menu->image ? asset('storage/' . $menu->image) : 'No Image',
        ];
    }
}
