<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SitesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sites profile index page', ['only' => ['index']]);
    }

    public function index()
    {
        $sites = Profile::first();
        return view('admin.sites.index', [
            'sites' => $sites
        ]);
    }

    public function update(Request $request, String $id)
    {
        $sites = Profile::find($id);
        $validator = Validator::make($request->all(), [
            'logo'          => 'nullable|mimes:jpeg,jpg,png',
            'phone_number'  => 'required',
            'email'         => 'required',
            'address'       => 'required',
        ], [
            'logo.mimes'            => 'Format tidak diizinkan, gunakan jpeg,jpg,png',
            'phone_number.required' => 'Nomor HP wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'address.required'      => 'Alamat wajib diisi.'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        if ($request->hasFile('logo')) {
            $path       = 'logo/';
            $file       = $request->file('logo');
            $extension  = $file->getClientOriginalExtension();
            $fileName   = uniqid() . '.' . $extension;
            $logo       = $file->storeAs($path, $fileName, 'public');

            if ($sites->logo) {
                Storage::disk('public')->delete($sites->logo);
            }
        } else {
            $logo   = $sites->logo;
        }


        $sites->update([
            'logo'          => $logo,
            'phone_number'  => $request->phone_number,
            'email'         => $request->email,
            'address'       => $request->address
        ]);

        return redirect()->back()->with('success', 'Data profil situs berhasil di update.');
    }
}