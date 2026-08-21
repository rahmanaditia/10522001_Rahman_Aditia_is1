<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $data['result'] = Produk::where(function ($query) use ($q) {
            $query->where('nama_produk', 'like', '%' . $q . '%')
                ->orWhere('stok', 'like', '%' . $q . '%')
                ->orWhere('harga_produk', 'like', '%' . $q . '%')
                ->orWhereHas('kategori', function ($queryKategori) use ($q) {
                    $queryKategori->where('nama_kategori', 'like', '%' . $q . '%');
                });
        })->paginate(20);

        $data['q'] = $q;

        return view('produk.list', $data);
    }

    public function create()
    {
        return view('produk.form');
    }

    public function store(Request $request, Produk $produk = null)
    {
        $rules = [
            'id_kategori_produk' => 'required',
            'harga_produk'       => 'required|numeric|min:1000',
            'foto_produk'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $request->validate($rules);

        $input = $request->all();

        if ($request->hasFile('foto_produk')) {
            $fileName = $request->foto_produk->getClientOriginalName();
            $request->foto_produk->storeAs('produk', $fileName);
            $input['foto_produk'] = $fileName;
        } elseif (isset($produk)) {
            $input['foto_produk'] = $produk->getOriginal('foto_produk');
        }

        Produk::updateOrCreate(['id' => $produk->id ?? null], $input);

        return redirect('/produk')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Produk $produk)
    {
        return view('produk.form', compact('produk'));
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect('/produk')->with('success', 'Data berhasil dihapus');
    }
}