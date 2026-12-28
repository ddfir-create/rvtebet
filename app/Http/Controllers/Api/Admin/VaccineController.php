<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vaccine;
use App\Models\VaccineAvailability;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VaccineController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'vaccines' => Vaccine::with('availabilities')->orderByDesc('id')->get(),
            'availabilities' => VaccineAvailability::all(),
            'next_code' => $this->generateNextCode(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vaccine_code' => ['nullable', 'string', 'max:100', 'unique:vaccines,vaccine_code'],
            'vaccine_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'stock' => ['required', 'in:ada,kosong'],
            'price' => ['required', 'numeric', 'min:0'],
            'availability_ids' => ['required', 'array', 'min:1'],
            'availability_ids.*' => ['integer', 'exists:vaccine_availabilities,id'],
        ]);

        $code = filled($validated['vaccine_code'] ?? null)
            ? $validated['vaccine_code']
            : $this->generateNextCode();

        $vaccine = Vaccine::create([
            'vaccine_code' => $code,
            'vaccine_name' => $validated['vaccine_name'],
            'description' => $validated['description'],
            'stock' => $validated['stock'],
            'price' => $validated['price'],
        ]);

        $vaccine->availabilities()->sync($validated['availability_ids']);

        return response()->json([
            'message' => 'Vaksin berhasil ditambahkan.',
            'vaccine' => $vaccine->load('availabilities'),
        ], 201);
    }

    private function generateNextCode(): string
    {
        $maxNum = 0;
        $codes = Vaccine::where('vaccine_code', 'like', 'RVT-%')->pluck('vaccine_code');

        foreach ($codes as $code) {
            if (preg_match('/^RVT-(\d+)$/i', $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        do {
            $maxNum++;
            $candidate = 'RVT-' . str_pad((string) $maxNum, 3, '0', STR_PAD_LEFT);
        } while (Vaccine::where('vaccine_code', $candidate)->exists());

        return $candidate;
    }

    public function update(Request $request, Vaccine $vaccine): JsonResponse
    {
        $validated = $request->validate([
            'vaccine_code' => ['required', 'string', 'max:100', 'unique:vaccines,vaccine_code,' . $vaccine->id],
            'vaccine_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'stock' => ['required', 'in:ada,kosong'],
            'price' => ['required', 'numeric', 'min:0'],
            'availability_ids' => ['required', 'array', 'min:1'],
            'availability_ids.*' => ['integer', 'exists:vaccine_availabilities,id'],
        ]);

        $vaccine->update([
            'vaccine_code' => $validated['vaccine_code'],
            'vaccine_name' => $validated['vaccine_name'],
            'description' => $validated['description'],
            'stock' => $validated['stock'],
            'price' => $validated['price'],
        ]);

        $vaccine->availabilities()->sync($validated['availability_ids']);

        return response()->json([
            'message' => 'Data vaksin berhasil diperbarui.',
            'vaccine' => $vaccine->load('availabilities'),
        ]);
    }

    public function destroy(Vaccine $vaccine): JsonResponse
    {
        $vaccine->delete();

        return response()->json(['message' => 'Vaksin berhasil dihapus.']);
    }
}
