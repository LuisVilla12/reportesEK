<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ComponenteInflacionarioExport implements FromCollection
{
    public function collection(): Collection
    {
        //
    }
}
