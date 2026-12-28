<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $maxDate = Carbon::today()->addDays(6)->toDateString();

        return [
            'arrival_date' => ['required', 'date', 'after_or_equal:today', "before_or_equal:{$maxDate}"],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'child_order' => ['required', 'integer', 'min:1', 'max:30'],
            'religion' => ['required', 'string', 'max:30'],
            'birth_place' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'whatsapp_number' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'patient_type' => ['required', 'in:pasien baru,pasien lama'],
            'payment_method' => ['required', 'in:Asuransi,Non Asuransi'],
            'assurance_name' => ['required_if:payment_method,Asuransi', 'nullable', 'string', 'max:255'],
            'nik_number' => ['required', 'string', 'max:20'],
            'kk_number' => ['nullable', 'string', 'max:20'],
            'parent_name' => ['required', 'string', 'max:255'],
            'parent_nik_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'rt' => ['required', 'string', 'max:10'],
            'rw' => ['required', 'string', 'max:10'],
            'kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'vaccines' => ['required', 'array', 'min:1'],
            'vaccines.*' => ['required', 'integer', 'exists:vaccines,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'arrival_date.after_or_equal' => 'Tanggal kedatangan minimal hari ini.',
            'arrival_date.before_or_equal' => 'Pendaftaran hanya bisa dilakukan maksimal H+7 dari hari ini.',
            'vaccines.required' => 'Pilih minimal 1 jenis vaksin.',
            'vaccines.min' => 'Pilih minimal 1 jenis vaksin.',
            'whatsapp_number.regex' => 'Format nomor WhatsApp tidak valid.',
            'assurance_name.required_if' => 'Nama asuransi wajib diisi jika memilih metode pembayaran Asuransi.',
        ];
    }
}
