<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ValeSalidaAlmacenExport implements FromCollection
{
    public function collection(): Collection
    {
        //
    }
}
