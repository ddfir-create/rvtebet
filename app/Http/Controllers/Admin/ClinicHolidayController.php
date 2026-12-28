<?php

namespace App\Http\Controllers\Admin;

use App\Models\Holiday;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ClinicHolidayController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:daily report index page', ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $holidays = Holiday::orderBy('id', 'DESC')->get();
        return view('admin.hari-libur.index', [
            'holidays' => $holidays
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.hari-libur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'holiday'       => 'required|date',
            'information'   => 'nullable|string'
        ], [
            'holiday.required'      => 'Tanggal wajib diisi!',
            'holiday.date'          => 'Format tidak benar. Masukan format tanggal!',
            'information.string'    => 'Format tidak benar. Masukan format string/text!'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        Holiday::create([
            'holiday'       => $request->holiday,
            'information'   => $request->information,
        ]);

        return redirect('/admin/hari-libur')->with('success', 'Berhasil menambahkan data hari libur.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $holiday = Holiday::find($id);
        return view('admin.hari-libur.edit', [
            'holiday'   => $holiday
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $holiday = Holiday::find($id);
        $validator = Validator::make($request->all(), [
            'holiday'       => 'required|date',
            'information'   => 'nullable|string'
        ], [
            'holiday.required'      => 'Tanggal wajib diisi!',
            'holiday.date'          => 'Format tidak benar. Masukan format tanggal!',
            'information.string'    => 'Format tidak benar. Masukan format string/text!'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $holiday->update([
            'holiday'       => $request->holiday,
            'information'   => $request->information,
        ]);

        return redirect('/admin/hari-libur')->with('success', 'Berhasil memperbarui data hari libur');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $holiday = Holiday::find($id);
        $holiday->delete();

        return redirect()->back()->with('success', 'Data hari libur berhasil dihapus');
    }
}