<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\WhatsappToken;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RegistrationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:registration index page', ['only' => ['index']]);
    }

    public function index()
    {
        $dateNow = Carbon::now()->format('Y-m-d');
        $registrations = Registration::with(['vaccines', 'biodata'])
            ->where('arrival_date', $dateNow)
            ->orderByRaw("
                CASE 
                    WHEN status = 'belum datang' THEN 1
                    WHEN status = 'sudah datang' THEN 2
                    WHEN status = 'tidak datang' THEN 3
                    ELSE 4
                END
            ")
            ->get();

        return view('admin.pendaftaran.index', [
            'registrations' => $registrations
        ]);
    }

    public function patientCome(String $id)
    {
        $registration = Registration::find($id);
        $registration->update(['status'  => 'sudah datang']);

        return redirect()->back()->with('success', 'Status kehadiran pasien berhasil diperbarui');
    }

    public function patientNotCome(String $id)
    {
        $registration = Registration::find($id);
        $registration->update(['status'  => 'tidak datang']);

        return redirect()->back()->with('success', 'Status kehadiran pasien berhasil diperbarui');
    }

    public function whatsappReminder(String $id)
    {
        $registration = Registration::find($id);

        if (!$registration) {
            return redirect()->back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        $patient = $registration->biodata;

        if (!$patient || !$patient->whatsapp_number) {
            return redirect()->back()->with('error', 'Nomor WhatsApp pasien tidak tersedia.');
        }

        $sent = $this->sendReminder($patient);
        return redirect()->back()->with('success', 'Berhasil mengirimkan pesan WhatsApp.');
    }

    public function sendReminder($patients)
    {
        $whatsapp   = WhatsappToken::first();
        $token      = $whatsapp->token;
        $message    = 'Hallo ' . $patients->full_name . ' sepertinya anda melewatkan jadwal vaksinasi pada hari ini di Rumah Vaksinasi Tebet Jakarta Selatan';

        $curl = curl_init();
        $token  = $token;
        $target = $patients->whatsapp_number;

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
}