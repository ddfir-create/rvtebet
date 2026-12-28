<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceDuration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceDurationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Estimasi pelayanan index page', ['only' => ['index']]);
        $this->middleware('permission:Estimasi pelayanan edit page', ['only' => ['edit']]);
    }


    public function index()
    {
        $serviceDurations = ServiceDuration::all();
        return view('admin.estimasi-pelayanan.index', [
            'serviceDurations'   => $serviceDurations
        ]);
    }

    public function edit($id)
    {
        $serviceDuration = ServiceDuration::first();
        return view('admin.estimasi-pelayanan.edit', [
            'serviceDuration'   => $serviceDuration
        ]);
    }

    public function update(Request $request, String $id)
    {
        $serviceDuration = ServiceDuration::find($id);
        $validator = Validator::make($request->all(), [
            'duration'  => 'required|numeric'
        ], [
            'duration.required' => 'Durasi estimasi pelayanan wajib diisi!',
            'duration.numeric'  => 'Masukan inputan angka!'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $serviceDuration->update([
            'duration'  => $request->duration
        ]);

        return redirect('/admin/estimasi-pelayanan')->with('success', 'Berhasil memperbarui data estimasi pelayanan.');
    }
}