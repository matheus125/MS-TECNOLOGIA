<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Profile\ChangePasswordRequest;
use App\Http\Requests\Profile\ProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends ApiController
{
    public function show(Request $request)
    {
        return $this->ok($request->user());
    }

    public function update(ProfileRequest $request)
    {
        $request->user()->update($request->validated());

        $this->audit($request, 'update_profile', 'user', 'Perfil atualizado.');

        return $this->ok($request->user()->fresh(), 'Perfil atualizado com sucesso.');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        if (! Hash::check($request->validated('current_password'), $request->user()->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Senha atual inválida.',
                'errors' => ['current_password' => ['Senha atual inválida.']],
            ], 422);
        }

        $request->user()->update([
            'password' => $request->validated('new_password'),
        ]);

        $request->user()->tokens()->where('id', '!=', $request->user()->currentAccessToken()?->id)->delete();
        $this->audit($request, 'change_password', 'security', 'Senha alterada pelo usuário.');

        return $this->ok(null, 'Senha alterada com sucesso.');
    }
}
