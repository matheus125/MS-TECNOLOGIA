<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\ServiceRating;
use App\Models\SupportTicket;
use App\Models\ServiceOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ServiceRatingController extends CrudApiController
{
    protected string $modelClass = ServiceRating::class;
    protected array $viewRoles = ['admin', 'suporte', 'cliente'];
    protected array $storeRoles = ['admin', 'cliente'];
    protected string $module = 'service_ratings';

    public function index(Request $request)
    {
        $query = ServiceRating::query()->latest();
        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));
        if ($request->user()->role === 'cliente') {
            $data['client_id'] = Client::where('user_id', $request->user()->id)->value('id');
            abort_unless($data['client_id'], 403, 'Cliente não vinculado.');
        }
        if (! empty($data['ticket_id'])) {
            abort_unless((int) SupportTicket::whereKey($data['ticket_id'])->value('client_id') === (int) $data['client_id'], 403, 'Chamado não pertence ao cliente.');
        }
        if (! empty($data['service_order_id'])) {
            abort_unless((int) ServiceOrder::whereKey($data['service_order_id'])->value('client_id') === (int) $data['client_id'], 403, 'Ordem de serviço não pertence ao cliente.');
        }
        $duplicate = ServiceRating::query()->where('client_id', $data['client_id'])
            ->when(isset($data['ticket_id']), fn ($query) => $query->where('ticket_id', $data['ticket_id']))
            ->when(isset($data['service_order_id']), fn ($query) => $query->where('service_order_id', $data['service_order_id']))
            ->exists();
        abort_if($duplicate, 422, 'Este atendimento já foi avaliado.');
        $rating = ServiceRating::create($data);

        return $this->created($rating);
    }

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'client_id' => [$request->user()?->role === 'cliente' ? 'nullable' : 'required', 'exists:clients,id'],
            'ticket_id' => ['nullable', 'required_without:service_order_id', 'exists:support_tickets,id'],
            'service_order_id' => ['nullable', 'required_without:ticket_id', 'exists:service_orders,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string'],
        ];
    }
}
