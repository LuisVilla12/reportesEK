<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class MarcarExportacionCompleta implements ShouldQueue
{
    use Queueable;
    protected $exportacionId;


    /**
     * Create a new job instance.
     */
    public function __construct($exportacionId)
    {
        //
         $this->exportacionId = $exportacionId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //

        DB::table('exportaciones')
            ->where('id', $this->exportacionId)
            ->update([
                'estado' => 'completado',
                'updated_at' => now()
            ]);

    }
}
