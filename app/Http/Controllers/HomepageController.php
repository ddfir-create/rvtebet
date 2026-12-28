<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Biodata;
use App\Models\Profile;
use App\Models\Vaccine;
use App\Models\WorkingTime;
use Illuminate\Support\Str;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\WhatsappToken;
use App\Http\Controllers\Controller;
use App\Models\ServiceDuration;
use Illuminate\Support\Facades\Validator;

class HomepageController extends Controller
{
    public function index()
    {
        $title = 'Homepage';
        return view('index', [
            'title' => $title
        ]);
    }

    public function profile()
    {
        $title = 'Profil';
        return view('profil', [
            'title' => $title
        ]);
    }

    public function vaccine()
    {
        $title      = 'Vaksin';
        $vaccines = Vaccine::orderBy('id', 'DESC')->get();
        return view('vaksin', [
            'title'     => $title,
            'vaccines'  => $vaccines
        ]);
    }

    public function workingTime()
    {
        $title = 'Jadwal';
        $workingTimes = WorkingTime::all();
        return view('jadwal', [
            'title'             => $title,
            'workingTimes'      => $workingTimes
        ]);
    }

    public function contact()
    {
        $title = 'Kontak';
        $sites = Profile::first();
        return view('contact', [
            'title' => $title,
            'sites' => $sites
        ]);
    }

    public function appointment()
    {
        $title      = 'Pendaftaran Online';
        $vaccinesToday = Vaccine::where('stock', 'ada')->get();

        return view('pendaftaran-online', [
            'title'     => $title,
            'vaccines'  => $vaccinesToday
        ]);
    }

    public function addRegistrationData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'day'               => 'required',
            'arrival_date'      => 'required|date',
            'full_name'         => 'required|string',
            'patient_type'      => 'required',
            'date_of_birth'     => 'required|date',
            'assurance_name'    => 'nullable|string',
            'whatsapp_number'   => 'required|numeric',
            'nik_number'        => 'nullable|numeric',
            'kk_number'         => 'nullable|numeric',
            'parent_name'       => 'nullable|string',
            'parent_nik_number' => 'nullable|numeric',
            'payment_method'    => 'required',
            'notes'             => 'nullable',
            'vaccines'          => 'required|array',
            'vaccines.*'        => 'exists:vaccines,id',
            'email'             => 'required'
        ], [
            'day.required'               => 'Hari harus dipilih.',
            'arrival_date.required'      => 'Tanggal kedatangan harus diisi.',
            'arrival_date.date'          => 'Tanggal kedatangan harus berupa tanggal yang valid.',
            'full_name.required'         => 'Nama lengkap harus diisi.',
            'full_name.string'           => 'Nama lengkap harus berupa teks.',
            'patient_type.required'      => 'Jenis pasien harus dipilih.',
            'date_of_birth.required'     => 'Tanggal lahir harus diisi.',
            'date_of_birth.date'         => 'Tanggal lahir harus berupa tanggal yang valid.',
            'assurance_name.string'      => 'Nama asuransi harus berupa teks.',
            'whatsapp_number.required'   => 'Nomor WhatsApp harus diisi.',
            'whatsapp_number.numeric'    => 'Nomor WhatsApp harus berupa angka.',
            'nik_number.numeric'         => 'NIK harus berupa angka.',
            'kk_number.numeric'          => 'No. KK harus berupa angka.',
            'parent_name.string'         => 'Nama orang tua harus berupa teks.',
            'parent_nik_number.numeric'  => 'NIK orang tua harus berupa angka.',
            'payment_method.required'    => 'Metode pembayaran harus dipilih.',
            'notes.nullable'             => 'Catatan boleh dikosongkan.',
            'vaccines.required'          => 'Wajib memilih vaksin.',
            'vaccine.*.exists'           => 'Vaksin sudah dipilih.',
            'email'                      => 'Email wajib ditambahkan.'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $userId  = auth()->user()->id;
        $biodata = Biodata::where('user_id', $userId)->first();
        if (!$biodata) {
            $biodata = Biodata::create([
                'user_id'           => $userId,
                'full_name'         => $request->full_name,
                'date_of_birth'     => $request->date_of_birth,
                'whatsapp_number'   => $request->whatsapp_number,
                'nik_number'        => $request->nik_number,
                'kk_number'         => $request->kk_number,
                'parent_name'       => $request->parent_name,
                'parent_nik_number' => $request->parent_nik_number,
            ]);
        }

        $existingRegistration = Registration::where('biodata_id', $biodata->id)
            ->whereDate('arrival_date', $request->arrival_date)
            ->exists();

        if ($existingRegistration) {
            return back()
                ->with('error', 'Anda sudah mendaftar pada hari ini, silakan coba lagi besok!')
                ->withInput();
        }

        $selectedVaccines = request()->input('vaccines');
        $selectedDay = request()->input('day');

        $availableDaysPerVaccine = Vaccine::with('availabilities')->get()->mapWithKeys(function ($vaccine) {
            return [$vaccine->id => $vaccine->availabilities->pluck('day')->toArray()];
        })->toArray();

        $invalidVaccines = [];
        foreach ($selectedVaccines as $vaccineId) {
            if (!isset($availableDaysPerVaccine[$vaccineId]) || !in_array($selectedDay, $availableDaysPerVaccine[$vaccineId])) {
                $invalidVaccines[] = $vaccineId;
            }
        }

        if (!empty($invalidVaccines)) {
            return back()
                ->with('error', 'Beberapa vaksin tidak tersedia pada hari yang dipilih.')
                ->withErrors(['vaccines' => 'Ada vaksin yang tidak tersedia di hari yang dipilih.'])
                ->withInput();
        }


        // service duration
        $serviceDuration = ServiceDuration::first();

        // queue registration
        $queueNumber = Registration::whereDate('arrival_date', $request->arrival_date)
            ->count() + 1;

        // Geberrate registration code
        $registration_code = 'RVP-' . Str::upper(Str::random(5));

        // Check arrival date & working time
        $arrivalDate = Carbon::parse($request->arrival_date);
        $indonesiaDay = $arrivalDate->locale('id')->translatedFormat('l');

        $workingTime = WorkingTime::where('day', $indonesiaDay)->first();

        // Set start time based on working time open
        $startTime = Carbon::createFromFormat('Y-m-d H:i:s', $arrivalDate->toDateString() . ' ' . $workingTime->open);

        // Get patient count at the same day
        $sameRegistration = Registration::whereDate('arrival_date', $arrivalDate)->count();

        // Define important time slots
        $breakStart = Carbon::createFromFormat('Y-m-d H:i:s', $arrivalDate->toDateString() . ' ' . $workingTime->break_start);
        $breakFinish = Carbon::createFromFormat('Y-m-d H:i:s', $arrivalDate->toDateString() . ' ' . $workingTime->break_finish);
        $closedTime = Carbon::createFromFormat('Y-m-d H:i:s', $arrivalDate->toDateString() . ' ' . $workingTime->closed);

        // estimated time start from open time
        $estimated_arrival = $startTime->copy();

        // Loop for determin patient
        for ($i = 0; $i < $sameRegistration; $i++) {
            // Add duration minute for next patient
            $estimated_arrival->addMinutes($serviceDuration->duration);

            // if estimated time same the break start, estimated time is continue after break finish
            if ($estimated_arrival->between($breakStart, $breakFinish)) {
                $estimated_arrival = $breakFinish->copy()->addMinute(); // Pindahkan ke 10:01
            }

            // If estimated time pass the closed time
            if ($estimated_arrival->greaterThanOrEqualTo($closedTime)) {
                return back()->with('estimated_arrival', 'Tidak ada slot waktu yang tersedia setelah jam kerja selesai.');
            }
        }

        $registration = Registration::create([
            'biodata_id'        => $biodata->id,
            'registration_code' => $registration_code,
            'day'               => $request->day,
            'arrival_date'      => $request->arrival_date,
            'patient_type'      => $request->patient_type,
            'assurance_name'    => $request->assurance_name,
            'payment_method'    => $request->payment_method,
            'notes'             => $request->notes,
            'estimated_arrival' => $estimated_arrival,
            'queue_number'      => $queueNumber
        ]);

        $registration->vaccines()->sync($request->vaccines);
        $this->sendNotification($registration, $estimated_arrival);
        return redirect()->back()->with([
            'success'       => 'Selamat! anda berhasil mendaftar',
            'registration'  => $registration
        ]);
    }

    public function sendNotification($registration, $estimated_arrival)
    {
        $whatsapp   = WhatsappToken::first();
        $token      = $whatsapp->token;
        $message    = "Halo " . $registration->biodata->full_name . ", 

        Terima kasih telah melakukan registrasi vaksinasi di Rumah Vaksinasi Tebet Jakarta Selatan. Berikut detail registrasi Anda:

        - Nama Lengkap      : " . $registration->biodata->full_name . "
        - Kode Registrasi   : " . $registration->registration_code . "
        - Tanggal Kedatangan: " . ucfirst($registration->day) . ", " . date('d-m-Y', strtotime($registration->arrival_date)) . "
        - Jenis Pasien      : " . ucfirst($registration->patient_type) . "
        - Metode Pembayaran : " . ucfirst($registration->payment_method) . "
        - Vaksin Dipilih    : " . $registration->vaccines->pluck('vaccine_name')->implode(', ') . "
        - Nomor Antrian     : " . $registration->queue_number . "
        - Harap Hadir Pada  : " . $estimated_arrival->format('H:i') . "

        Mohon datang sesuai jadwal agar proses vaksinasi berjalan lancar. Jika ada pertanyaan, silakan hubungi kami.

        Terima kasih.
        Rumah Vaksinasi Tebet Jakarta Selatan.";

        $curl = curl_init();
        $token  = $token;
        $target = $registration->biodata->whatsapp_number;

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target'    => $target,
                'message'   => $message,
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $token
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }

    public function historyRegistration()
    {
        if (!auth()->check()) {
            return redirect('/')->with('error', 'Anda harus login untuk melihat riwayat pendaftaran.');
        }

        $title  = 'Riwayat Pendaftaran';
        $userId = auth()->user()->id;
        $biodata = Biodata::where('user_id', $userId)->first();

        $registrations = $biodata
            ? $biodata->registrations()->with('vaccines')->orderBy('id', 'DESC')->paginate(5)
            : new \Illuminate\Pagination\LengthAwarePaginator([], 0, 5);

        return view('riwayat-pendaftaran', [
            'title'         => $title,
            'biodata'       => $biodata,
            'registrations' => $registrations
        ]);
    }

    public function updateBiodata(Request $request, String $id)
    {
        $biodata = Biodata::find($id);
        $validator = Validator::make($request->all(), [
            'full_name'         => 'required|string',
            'date_of_birth'     => 'required|date',
            'whatsapp_number'   => 'required|numeric',
            'nik_number'        => 'nullable|numeric',
            'kk_number'         => 'nullable|numeric',
            'parent_name'       => 'nullable|string',
            'parent_nik_number' => 'nullable|numeric',
        ], [
            'full_name.required'         => 'Nama lengkap harus diisi.',
            'full_name.string'           => 'Nama lengkap harus berupa teks.',
            'date_of_birth.required'     => 'Tanggal lahir harus diisi.',
            'date_of_birth.date'         => 'Tanggal lahir harus berupa tanggal yang valid.',
            'whatsapp_number.required'   => 'Nomor WhatsApp harus diisi.',
            'whatsapp_number.numeric'    => 'Nomor WhatsApp harus berupa angka.',
            'nik_number.numeric'         => 'NIK harus berupa angka.',
            'kk_number.numeric'          => 'No. KK harus berupa angka.',
            'parent_name.string'         => 'Nama orang tua harus berupa teks.',
            'parent_nik_number.numeric'  => 'NIK orang tua harus berupa angka.',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $userId = auth()->user()->id;
        $biodata->update([
            'user_id'           => $userId,
            'full_name'         => $request->full_name,
            'date_of_birth'     => $request->date_of_birth,
            'whatsapp_number'   => $request->whatsapp_number,
            'nik_number'        => $request->nik_number,
            'kk_number'         => $request->kk_number,
            'parent_name'       => $request->parent_name,
            'parent_nik_number' => $request->parent_nik_number,
        ]);

        return redirect()->back()->with('success', 'Data biodata berhasil diperbarui');
    }
}
