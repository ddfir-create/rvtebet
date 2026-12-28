<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WhatsappTokenController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:whatsapp token index page', ['only' => ['index']]);
    }

    public function index()
    {
        $whatsappToken = WhatsappToken::first();
        return view('admin.whatsapp.index', [
            'whatsapp'     => $whatsappToken
        ]);
    }

    public function update(Request $request, String $id)
    {
        $whatsappToken = WhatsappToken::find($id);
        $validator = Validator::make($request->all(), [
            'token'     => 'required',
        ], [
            'token.required'    => 'Tambahkan token Whatsapp dari Fonnte.'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('error', 'Opps.. Terjadi kesalahan!')
                ->withErrors($validator)
                ->withInput();
        }

        $whatsappToken->update([
            'token'     => $request->token
        ]);

        return redirect()->back()->with('success', 'Token Whatsapp berhasil di update.');
    }
}