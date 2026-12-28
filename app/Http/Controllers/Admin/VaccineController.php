<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vaccine;
use App\Models\VaccineAvailabilities;
use App\Models\VaccineAvailability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VaccineController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:vaccine index page', ['only' => ['index']]);
        $this->middleware('permission:vaccine create page', ['only' => ['create']]);
        $this->middleware('permission:vaccine edit page', ['only' => ['edit']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vaccines = Vaccine::orderBy('id', 'DESC')->get();
        return view('admin.vaksin.index', [
            'vaccines'              => $vaccines,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vaccineAvailabilities = VaccineAvailability::all(['day']);
        return view('admin.vaksin.create', [
            'vaccineAvailabilities' => $vaccineAvailabilities
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vaccine_code'      => 'required|unique:vaccines',
            'vaccine_name'      => 'required',
            'stock'             => 'required|in:ada,kosong',
            'price'             => 'required|numeric|min:0',
            'day'               => 'required|array',
            'day.*'             => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'description'       => 'required'
        ], [
            'vaccine_code.required' => 'Kode Vaksin harus diisi.',
            'vaccine_code.unique'   => 'Kode Vaksin sudah digunakan.',
            'vaccine_name.required' => 'Nama Vaksin harus diisi.',
            'stock.required'        => 'Tentukan stock.',
            'stock.in'              => 'Format stock yang dimasukan salah.',
            'price.required'        => 'Harga wajib ditambahkan.',
            'price.numeric'         => 'Masukkan format harga yang benar.',
            'price.min'             => 'Harga tidak boleh minus.',
            'day.required'          => 'Pilih hari ketersediaan.',
            'day.*.required'        => 'Pilih hari yang benar.',
            'day.*.in'              => 'Hari yang dipilih tidak valid.',
            'description.required'  => 'Tambahkan deskripsi vaksin.',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Oops.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $vaccine = Vaccine::create([
            'vaccine_code'  => $request->vaccine_code,
            'vaccine_name'  => $request->vaccine_name,
            'description'   => $request->description,
            'stock'         => $request->stock,
            'price'         => $request->price,
        ]);

        $availabilityIds = VaccineAvailability::whereIn('day', $request->day)->pluck('id');
        $vaccine->availabilities()->sync($availabilityIds);

        return redirect('/admin/vaksin')->with('success', 'Berhasil menambahkan data vaksin.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vaccine = Vaccine::find($id);
        $vaccineAvailabilities = VaccineAvailability::all(['day']);
        return view('admin.vaksin.edit', [
            'vaccine'   => $vaccine,
            'vaccineAvailabilities' => $vaccineAvailabilities
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vaccine = Vaccine::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'vaccine_code'  => 'required|unique:vaccines,vaccine_code,' . $id,
            'vaccine_name'  => 'required',
            'stock'         => 'required|in:ada,kosong',
            'price'         => 'required|numeric|min:0',
            'day'           => 'required|array',
            'day.*'         => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'description'   => 'required'
        ], [
            'vaccine_code.required' => 'Kode Vaksin harus diisi.',
            'vaccine_code.unique'   => 'Kode Vaksin sudah digunakan.',
            'vaccine_name.required' => 'Nama Vaksin harus diisi.',
            'stock.required'        => 'Tentukan stock.',
            'stock.in'              => 'Format stock yang dimasukan salah.',
            'price.required'        => 'Harga wajib ditambahkan.',
            'price.numeric'         => 'Masukkan format harga yang benar.',
            'price.min'             => 'Harga tidak boleh minus.',
            'day.required'          => 'Pilih hari ketersediaan.',
            'day.*.required'        => 'Pilih hari yang benar.',
            'day.*.in'              => 'Hari yang dipilih tidak valid.',
            'description.required'  => 'Tambahkan deskripsi vaksin.',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $vaccine->update([
            'vaccine_code' => $request->vaccine_code,
            'vaccine_name' => $request->vaccine_name,
            'stock'        => $request->stock,
            'price'        => $request->price,
            'description'  => $request->description,
        ]);

        $availabilityIds = VaccineAvailability::whereIn('day', $request->day)->pluck('id');
        $vaccine->availabilities()->sync($availabilityIds);

        return redirect('/admin/vaksin')->with('success', 'Berhasil memperbarui data vaksin.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vaccine = Vaccine::find($id);
        $vaccine->delete();

        return redirect()->back()->with('success', 'Data Vaksin berhasil dihapus');
    }
}