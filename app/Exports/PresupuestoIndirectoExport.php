<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class PresupuestoIndirectoExport implements FromCollection
{
    public function collection(): Collection
    {
        //
    }
}
