<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use App\Models\Reporte;

class MarcarExportacionCompleta implements ShouldQueue
{
    use Queueable;
    protected $exportacionId;
    protected $estado;

public function __construct($exportacionId, $estado = 'completado')
{
    $this->exportacionId = $exportacionId;
    $this->estado = $estado;
}

public function handle(): void
{
 Reporte::where('id', $this->exportacionId)
            ->update([
                'estado' => $this->estado,
                'error' => null,
                'updated_at' => now()
            ]);

}
}
