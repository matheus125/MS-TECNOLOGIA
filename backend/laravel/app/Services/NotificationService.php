<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class NotificationService
{
    /**
     * @param  iterable<int|User>  $users
     */
    public function notifyUsers(
        iterable $users,
        string $title,
        string $message,
        string $type = 'info',
        ?string $module = null,
        ?Model $related = null,
        ?int $tenantId = null,
    ): Collection {
        $notifications = collect();

        foreach ($users as $user) {
            $user = $user instanceof User ? $user : User::find($user);

            if (! $user || $user->status !== 'active') {
                continue;
            }

            $notifications->push($this->notifyUser($user, $title, $message, $type, $module, $related, $tenantId));
        }

        return $notifications;
    }

    public function notifyUser(
        User $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $module = null,
        ?Model $related = null,
        ?int $tenantId = null,
    ): Notification {
        return Notification::create([
            'tenant_id' => $tenantId ?? $user->tenant_id,
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'module' => $module,
            'related_type' => $related ? $related::class : null,
            'related_id' => $related?->getKey(),
        ]);
    }

    /**
     * @param  array<int, string>  $roles
     */
    public function notifyRoles(
        array $roles,
        string $title,
        string $message,
        string $type = 'info',
        ?string $module = null,
        ?Model $related = null,
        ?int $tenantId = null,
    ): Collection {
        $users = User::query()
            ->whereIn('role', $roles)
            ->where('status', 'active')
            ->when($tenantId, fn ($query) => $query->where(function ($query) use ($tenantId): void {
                $query->where('tenant_id', $tenantId)->orWhere('role', 'super_admin');
            }))
            ->get();

        return $this->notifyUsers($users, $title, $message, $type, $module, $related, $tenantId);
    }
}
