<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\BlacklistPatient;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\BlacklistPatient as ModelsBlacklistPatient;

class BlacklistPatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:blacklist patients index page', ['only' => ['index']]);
        $this->middleware('permission:blacklist patients create page', ['only' => ['create']]);
        $this->middleware('permission:blacklist patients edit page', ['only' => ['edit']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blacklistPatients = ModelsBlacklistPatient::orderBy('id', 'DESC')->get();
        return view('admin.blacklist-pasien.index', [
            'blacklistPatients' => $blacklistPatients
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blacklist-pasien.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'number'        => 'required',
            'patient_name'  => 'required',
            'information'   => 'required'
        ], [
            'number.required'       => 'Nomor harus diisi.',
            'patient_name.required' => 'Nama pasien harus diisi',
            'information.required'  => 'Alasan blacklist wajib diis!'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        BlacklistPatient::create([
            'number'        => $request->number,
            'patient_name'  => $request->patient_name,
            'information'   => $request->information
        ]);

        return redirect('/admin/blacklist-pasien')->with('success', 'Berhasil menambahkan data blacklist pasien.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blacklistPatient = BlacklistPatient::find($id);
        return view('admin.blacklist-pasien.edit', [
            'blacklistPatient'  => $blacklistPatient
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $blacklistPatient = BlacklistPatient::find($id);
        $validator = Validator::make($request->all(), [
            'number'        => 'required',
            'patient_name'  => 'required',
            'information'   => 'required'
        ], [
            'number.required'       => 'Nomor harus diisi.',
            'patient_name.required' => 'Nama pasien harus diisi',
            'information.required'  => 'Alasan blacklist wajib diis!'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $blacklistPatient->update([
            'number'        => $request->number,
            'patient_name'  => $request->patient_name,
            'information'   => $request->information,
        ]);

        return redirect('/admin/blacklist-pasien')->with('success', 'Berhasil memperbarui data blacklist pasien.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blacklistPatient = BlacklistPatient::find($id);
        $blacklistPatient->delete();

        return redirect()->back()->with('success', 'Data blacklist pasien berhasil dihapus');
    }
}