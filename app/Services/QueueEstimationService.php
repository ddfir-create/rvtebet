<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\ServiceDuration;
use App\Models\WorkingTime;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class QueueEstimationService
{
    public function getIndonesianDayName(Carbon $date): string
    {
        $map = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        return $map[$date->dayOfWeek];
    }

    /**
     * Calculate the lowest available queue number and its estimated arrival time.
     * Should be called inside a DB transaction with lockForUpdate().
     *
     * @return array{queue_number: int, estimated_arrival: Carbon, day: string}
     */
    public function calculateNextSlot(Carbon $arrivalDate): array
    {
        return $this->computeSlot($arrivalDate, lock: true);
    }

    /**
     * Non-locking preview of the next available queue number and estimated arrival time.
     *
     * @return array{queue_number: int, estimated_arrival: Carbon, day: string, working_time: WorkingTime}
     */
    public function previewNextSlot(Carbon $arrivalDate): array
    {
        return $this->computeSlot($arrivalDate, lock: false);
    }

    private function computeSlot(Carbon $arrivalDate, bool $lock): array
    {
        $dayName = $this->getIndonesianDayName($arrivalDate);
        $workingTime = WorkingTime::where('day', $dayName)->first();

        if (! $workingTime || ! $workingTime->is_active) {
            throw ValidationException::withMessages([
                'arrival_date' => ["Klinik tutup pada hari {$dayName}. Silakan pilih hari lain."],
            ]);
        }

        $durationMinutes = (int) (ServiceDuration::query()->value('duration') ?? 7);
        if ($durationMinutes <= 0) {
            $durationMinutes = 7;
        }

        $query = Registration::whereDate('arrival_date', $arrivalDate->toDateString())
            ->where('status', '!=', 'dibatalkan');

        if ($lock) {
            $query->lockForUpdate();
        }

        // Find the smallest positive queue number not currently held by an active registration
        $takenSet = array_flip(
            $query->pluck('queue_number')->map(fn ($n) => (int) $n)->all()
        );

        $nextQueue = 1;
        while (isset($takenSet[$nextQueue])) {
            $nextQueue++;
        }

        $dateStr = $arrivalDate->toDateString();
        $startTime = Carbon::parse("{$dateStr} {$workingTime->open}");
        $hasBreak = filled($workingTime->break_start) && filled($workingTime->break_finish);
        $breakStart = $hasBreak ? Carbon::parse("{$dateStr} {$workingTime->break_start}") : null;
        $breakFinish = $hasBreak ? Carbon::parse("{$dateStr} {$workingTime->break_finish}") : null;
        $closedTime = Carbon::parse("{$dateStr} {$workingTime->closed}");

        $estimated = $startTime->copy();

        for ($i = 0; $i < ($nextQueue - 1); $i++) {
            $estimated->addMinutes($durationMinutes);

            if ($hasBreak && $estimated->betweenIncluded($breakStart, $breakFinish)) {
                $estimated = $breakFinish->copy()->addMinute();
            }

            if ($estimated->greaterThanOrEqualTo($closedTime)) {
                throw ValidationException::withMessages([
                    'arrival_date' => ['Tidak ada slot waktu yang tersedia pada tanggal ini karena jam operasional klinik sudah penuh.'],
                ]);
            }
        }

        if ($estimated->greaterThanOrEqualTo($closedTime)) {
            throw ValidationException::withMessages([
                'arrival_date' => ['Klinik sudah tutup untuk tanggal yang dipilih.'],
            ]);
        }

        return [
            'queue_number' => $nextQueue,
            'estimated_arrival' => $estimated,
            'day' => $dayName,
            'working_time' => $workingTime,
        ];
    }
}
