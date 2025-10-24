<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class TableController extends Controller
{
    // Menampilkan semua barang
    public function index()
    {
        $data = Barang::all();
        return view('table', compact('data'));
    }

    // ✅ Form tambah barang
    public function create()
    {
        return view('barang.create');
    }

    // ✅ Simpan barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'id_kategori' => 'required|integer',
            'qty' => 'required|integer',
            'harga_beli' => 'required|integer',
            'harga_jual' => 'required|integer',
        ]);

        Barang::create($request->all());
        return redirect()->route('table.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // ✅ Form edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    // ✅ Update data barang
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'id_kategori' => 'required|integer',
            'qty' => 'required|integer',
            'harga_beli' => 'required|integer',
            'harga_jual' => 'required|integer',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());
        return redirect()->route('table.index')->with('success', 'Barang berhasil diperbarui!');
    }

    // ✅ Hapus barang
    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect()->route('table.index')->with('success', 'Barang berhasil dihapus!');
    }
}
