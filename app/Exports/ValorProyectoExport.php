<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ValorProyectoExport implements FromCollection
{
    public function collection(): Collection
    {
        //
    }
}
