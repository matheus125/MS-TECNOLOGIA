<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\ClientMessage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientMessageController extends CrudApiController
{
    protected string $modelClass = ClientMessage::class;
    protected array $indexWith = ['client', 'user'];
    protected array $viewRoles = ['admin', 'cliente', 'suporte'];
    protected array $storeRoles = ['admin', 'cliente', 'suporte'];
    protected string $module = 'client_messages';

    public function index(Request $request)
    {
        $query = ClientMessage::query()->latest();
        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));
        if ($request->user()->role === 'cliente') {
            $client = Client::where('user_id', $request->user()->id)->firstOrFail();
            $data['client_id'] = $client->id;
            $data['direction'] = 'inbound';
        }
        $model = ClientMessage::create([...$data, 'user_id' => $request->user()->id]);

        return $this->created($model);
    }

    public function show(Request $request, string|int $id)
    {
        $clientMessage = ClientMessage::findOrFail($id);
        $this->authorizeMessage($request, $clientMessage);

        return $this->ok($clientMessage);
    }

    public function update(Request $request, string|int $id)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $clientMessage = ClientMessage::findOrFail($id);
        $data = $request->validate($this->rules($request, $clientMessage));
        $clientMessage->update($data);

        return $this->ok($clientMessage->fresh(), 'Mensagem atualizada.');
    }

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'direction' => ['nullable', Rule::in(['inbound', 'outbound'])],
            'status' => ['nullable', Rule::in(['unread', 'read', 'archived'])],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        return [...$data, 'user_id' => $request->user()->id];
    }

    private function authorizeMessage(Request $request, ClientMessage $message): void
    {
        if ($request->user()->role === 'cliente') {
            abort_unless(Client::where('user_id', $request->user()->id)->whereKey($message->client_id)->exists(), 403, 'Acesso não autorizado.');
        }
    }
}
