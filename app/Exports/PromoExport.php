<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::all();
    }

    public function headings(): array{
        return ['No', 'Kode Promo', 'Menu', 'Total Potongan', 'Status'];
    }

    public function map($promo): array{
        return [
            ++$this->key,
            $promo->promo_name,
            $promo->menu->name ?? '-',
            //jika type percent maka menampilkan discount + %, jika rupiah maka menampilkan Rp + discount
            // ? : ini adalah if else dalam bentuk singkat, namanya adalah ternary operator
            $promo->discount_type == 'percentage' ? $promo->discount_value . '%' : 'Rp ' . number_format($promo->discount_value, 0, ',', '.'),
            $promo->status
        ];
    }
}
