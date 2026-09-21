<?php

namespace App\Http\Controllers\Api;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends ApiController
{
    public function index(Request $request)
    {
        $query = $this->visibleNotifications($request)->latest();

        $query->when($request->boolean('unread'), fn ($query) => $query->whereNull('read_at'));
        $query->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')));
        $query->when($request->filled('module'), fn ($query) => $query->where('module', $request->string('module')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function unreadCount(Request $request)
    {
        return $this->ok([
            'count' => $this->visibleNotifications($request)->whereNull('read_at')->count(),
        ]);
    }

    public function read(Request $request, Notification $notification)
    {
        $this->authorizeNotification($request, $notification);

        $notification->update(['read_at' => now()]);

        return $this->ok($notification, 'Notificação marcada como lida.');
    }

    public function readAll(Request $request)
    {
        $this->visibleNotifications($request)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return $this->ok(null, 'Notificações marcadas como lidas.');
    }

    public function destroy(Request $request, Notification $notification)
    {
        $this->authorizeNotification($request, $notification);

        $notification->delete();

        return $this->ok(null, 'Notificação removida.');
    }

    private function visibleNotifications(Request $request)
    {
        $user = $request->user();

        return Notification::query()
            ->where('user_id', $user->id)
            ->when($user->tenant_id, fn ($query) => $query->where(function ($query) use ($user): void {
                $query->where('tenant_id', $user->tenant_id)->orWhereNull('tenant_id');
            }));
    }

    private function authorizeNotification(Request $request, Notification $notification): void
    {
        $user = $request->user();

        abort_if($notification->user_id !== $user->id, 403, 'Acesso não autorizado.');

        if ($user->tenant_id) {
            abort_if($notification->tenant_id && $notification->tenant_id !== $user->tenant_id, 403, 'Acesso não autorizado.');
        }
    }
}
