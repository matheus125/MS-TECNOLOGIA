<?php

namespace App\Http\Controllers\Api;

use App\Models\GlobalSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalSettingController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        return $this->ok(GlobalSetting::query()
            ->when($request->filled('group'), fn ($query) => $query->where('group', $request->group))
            ->orderBy('group')
            ->orderBy('key')
            ->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:120'],
            'value' => ['nullable'],
            'type' => ['required', 'string', 'max:40'],
            'group' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $setting = GlobalSetting::updateOrCreate(['key' => $data['key']], $data);

        return $this->ok($setting, 'Configuração global salva com sucesso.');
    }
}
