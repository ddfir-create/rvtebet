<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkingTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WorkingTimeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:working time index page', ['only' => ['index']]);
        $this->middleware('permission:working time create page', ['only' => ['create']]);
        $this->middleware('permission:working time edit page', ['only' => ['edit']]);
    }

    public function index()
    {
        $workingTimes = WorkingTime::all();
        return view('admin.waktu-kerja.index', [
            'workingTimes'   => $workingTimes
        ]);
    }

    public function edit(String $id)
    {
        $workingTime = WorkingTime::find($id);
        return view('admin.waktu-kerja.edit', [
            'workingTime'   => $workingTime
        ]);
    }

    public function update(Request $request, String $id)
    {
        $workingTime = WorkingTime::find($id);
        $validator = Validator::make($request->all(), [
            'open'          => 'required|date_format:H:i',
            'closed'        => 'required|date_format:H:i',
            'break_start'   => 'required|date_format:H:i',
            'break_finish'  => 'required|date_format:H:i',
        ], [
            'open.required'             => 'Jam mulai harus diisi.',
            'open.date_format'          => 'Format tidak benar.',
            'closed.required'           => 'Jam selesai harus diisi.',
            'closed.date_format'        => 'Format tidak benar.',
            'break_start.required'      => 'Jam istirahat mulai harus diisi.',
            'break_start.date_format'   => 'Format tidak benar.',
            'break_finish.required'     => 'Jam istirahat selesai harus diisi.',
            'break_finish.date_format'  => 'Format tidak benar.',
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $workingTime->update([
            'open'          => $request->open,
            'closed'        => $request->closed,
            'break_start'   => $request->break_start,
            'break_finish'  => $request->break_finish,
        ]);

        return redirect('/admin/waktu-kerja')->with('success', 'Berhasil memperbarui data waktu kerja.');
    }
}