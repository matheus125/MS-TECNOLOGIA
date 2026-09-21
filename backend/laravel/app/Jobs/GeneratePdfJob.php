<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\PdfService;
use Illuminate\Database\Eloquent\Model;

class GeneratePdfJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $type, public int $id) {}

    public function handle(): void
    {
        $map = ['quote' => \App\Models\Quote::class, 'proposal' => \App\Models\Proposal::class, 'contract' => \App\Models\Contract::class, 'invoice' => \App\Models\Invoice::class, 'service_order' => \App\Models\ServiceOrder::class];
        $class = $map[$this->type] ?? null;
        if ($class && ($model = $class::find($this->id))) app(PdfService::class)->generate($model, $this->type);
    }
}
