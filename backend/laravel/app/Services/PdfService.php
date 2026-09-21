<?php

namespace App\Services;

use App\Models\Client;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfService
{
    public function __construct(private readonly TemplateParserService $parser)
    {
    }

    public function generate(Model $model, string $type, ?int $userId = null): GeneratedDocument
    {
        $template = DocumentTemplate::where('type', $type)
            ->where('status', 'active')
            ->latest()
            ->first();

        $content = $template?->content ?: $this->defaultTemplate($type);
        $html = $this->parser->parse($content, $this->variables($model));
        $path = 'generated-pdfs/'.Str::slug($type).'-'.$model->getKey().'-'.now()->format('YmdHis').'.pdf';
        Storage::disk('local')->put($path, $this->toPdf($this->plainText($html)));

        $tenantId = $model->getAttribute('tenant_id') ?? (app()->bound('currentTenantId') ? app('currentTenantId') : null);

        return GeneratedDocument::create([
            'related_type' => $model::class,
            'related_id' => $model->getKey(),
            'client_id' => $model->client_id ?? null,
            'type' => $type,
            'title' => ucfirst($type).' #'.$model->getKey(),
            'file_path' => $path,
            'tenant_id' => $tenantId,
            'mime_type' => 'application/pdf',
            'created_by' => $userId,
        ]);
    }

    public function download(GeneratedDocument $document)
    {
        return Storage::disk('local')->download($document->file_path);
    }

    private function variables(Model $model): array
    {
        $client = isset($model->client_id) ? Client::find($model->client_id) : null;

        return [
            'client_name' => $client?->name,
            'client_document' => $client?->document,
            'company_name' => config('app.name'),
            'company_document' => '',
            'contract_number' => $model->contract_number ?? '',
            'invoice_number' => $model->number ?? $model->quote_number ?? $model->proposal_number ?? '',
            'total_value' => $model->total ?? $model->amount ?? $model->value ?? 0,
            'due_date' => $model->due_date ?? $model->valid_until ?? $model->end_date ?? '',
            'created_at' => optional($model->created_at)->format('d/m/Y H:i'),
            'title' => $model->title ?? $model->description ?? '',
            'description' => $model->description ?? '',
        ];
    }

    private function defaultTemplate(string $type): string
    {
        return '<h1>{{title}}</h1><p>{{description}}</p><p>Cliente: {{client_name}}</p><p>Valor: {{total_value}}</p><p>Data: {{created_at}}</p>';
    }

    private function wrapHtml(string $html): string
    {
        return '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>Documento</title><style>body{font-family:Arial,sans-serif;margin:40px;color:#1f2937}h1{color:#27247c}</style></head><body>'.$html.'</body></html>';
    }

    private function plainText(string $html): string
    {
        return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html))) ?: 'Documento');
    }

    /** Produces a minimal standards-compliant PDF without masquerading HTML as PDF. */
    private function toPdf(string $text): string
    {
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], mb_substr($text, 0, 3500));
        $stream = "BT /F1 12 Tf 50 780 Td (".$text.") Tj ET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
            '<< /Length '.strlen($stream).' >>\nstream\n'.$stream.'\nendstream',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $number => $object) {
            $offsets[$number + 1] = strlen($pdf);
            $pdf .= ($number + 1)." 0 obj\n".$object."\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
        return $pdf;
    }
}
