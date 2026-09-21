<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Announcement\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends ApiController
{
    public function index(Request $request)
    {
        $query = Announcement::query()->with('creator')->latest();

        if ($request->user()->role !== 'admin') {
            $query->where('status', 'active')
                ->where(fn ($query) => $query
                    ->whereNull('target_role')
                    ->orWhere('target_role', $request->user()->role))
                ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
        }

        $query->when($request->filled('target_role'), fn ($query) => $query->where('target_role', $request->string('target_role')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(AnnouncementRequest $request)
    {
        $announcement = Announcement::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        $this->audit($request, 'create_announcement', 'announcements', "Comunicado {$announcement->title} criado.");

        return $this->created($announcement);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement)
    {
        $announcement->update($request->validated());

        return $this->ok($announcement, 'Comunicado atualizado com sucesso.');
    }

    public function destroy(Request $request, Announcement $announcement)
    {
        $announcement->update(['status' => 'inactive']);
        $this->audit($request, 'inactive_announcement', 'announcements', "Comunicado {$announcement->id} inativado.");

        return $this->ok($announcement, 'Comunicado inativado com sucesso.');
    }
}
