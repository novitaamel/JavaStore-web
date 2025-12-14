<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TentangKami;

class TentangController extends Controller
{
    public function index()
    {
        $data = TentangKami::first();

        return view('tentang', compact('data'));
    }

    public function update(Request $request)
    {
        $data = TentangKami::first();

        $data->update([
            'isi' => $request->isi,
        ]);

        return redirect()->route('tentang')->with('success', 'Berhasil diperbarui!');
    }
}
