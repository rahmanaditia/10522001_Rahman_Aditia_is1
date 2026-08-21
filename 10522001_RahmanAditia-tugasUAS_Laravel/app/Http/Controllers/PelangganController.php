<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $data['result'] = Pelanggan::where(function ($query) use ($q) {
            $query->where('nama_lengkap', 'like', '%' . $q . '%')
                ->orWhere('jenis_kelamin', 'like', '%' . $q . '%')
                ->orWhere('nomor_hp', 'like', '%' . $q . '%')
                ->orWhere('alamat_email', 'like', '%' . $q . '%');
        })->paginate(20);

        $data['q'] = $q;

        return view('pelanggan.list', $data);
    }

    public function create()
    {
        return view('pelanggan.form');
    }

    public function store(Request $request, Pelanggan $pelanggan = null)
    {
        $rules = [
            'nama_lengkap'   => 'required',
            'jenis_kelamin'  => 'required',
            'nomor_hp'       => 'required',
            'alamat_email'   => 'required|email',
            'foto_pelanggan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $request->validate($rules);

        $input = $request->all();

        if ($request->hasFile('foto_pelanggan')) {
            $fileName = $request->foto_pelanggan->getClientOriginalName();
            $request->foto_pelanggan->storeAs('pelanggan', $fileName);
            $input['foto_pelanggan'] = $fileName;
        } elseif (isset($pelanggan)) {
            $input['foto_pelanggan'] = $pelanggan->getOriginal('foto_pelanggan');
        }

        Pelanggan::updateOrCreate(['id' => $pelanggan->id ?? null], $input);

        return redirect('/pelanggan')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect('/pelanggan')->with('success', 'Data berhasil dihapus');
    }
}