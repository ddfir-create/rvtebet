<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Holiday;
use App\Models\Profile;
use App\Models\ServiceDuration;
use App\Models\Vaccine;
use App\Models\WorkingTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function siteInfo(): JsonResponse
    {
        return response()->json([
            'profile' => Profile::first(),
            'working_times' => WorkingTime::all(),
            'holidays' => Holiday::whereDate('holiday', '>=', now()->toDateString())
                ->orderBy('holiday')
                ->get(),
            'service_duration' => (int) (ServiceDuration::query()->value('duration') ?? 7),
        ]);
    }

    public function vaccines(Request $request): JsonResponse
    {
        $query = Vaccine::with('availabilities')->orderByDesc('id');

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('vaccine_name', 'like', "%{$search}%")
                    ->orWhere('vaccine_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($day = $request->string('day')->trim()->toString()) {
            $query->whereHas('availabilities', fn ($q) => $q->where('day', $day));
        }

        if ($stock = $request->string('stock')->trim()->toString()) {
            $query->where('stock', $stock);
        }

        return response()->json([
            'vaccines' => $query->get(),
        ]);
    }

    public function sendContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return response()->json([
            'message' => 'Pesan Anda telah terkirim. Tim kami akan segera menghubungi Anda.',
        ], 201);
    }
}
