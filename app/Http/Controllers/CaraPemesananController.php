<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaraPemesanan;

class CaraPemesananController extends Controller
{
    public function index()
    {
        $data = CaraPemesanan::first();

        return view('pemesanan', compact('data'));
    }

    public function update(Request $request)
    {
        $data = CaraPemesanan::first();
        $data->isi = $request->isi;
        $data->save();

        return redirect()->route('pemesanan')->with('success', 'Berhasil diperbarui');
    }
}
