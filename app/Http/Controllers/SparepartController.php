<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:create spareparts', only: ['create', 'store']),
            new Middleware('permission:edit spareparts', only: ['edit', 'update']),
            new Middleware('permission:delete spareparts', only: ['destroy']),
        ];
    }

    public function index()
    {
        $spareparts = Sparepart::latest()->get();
        return view('spareparts.index', compact('spareparts'));
    }

    public function create()
    {
        return view('spareparts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_part' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        Sparepart::create($validated);

        return redirect()->route('spareparts.index')->with('status', 'Produk berhasil ditambahkan!');
    }

    public function edit(Sparepart $sparepart)
    {
        return view('spareparts.edit', compact('sparepart'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'nama_part' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $sparepart->update($validated);

        return redirect()->route('spareparts.index')->with('status', 'Produk berhasil diperbarui!');
    }

    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();
        return redirect()->route('spareparts.index')->with('status', 'Produk berhasil dihapus!');
    }
}
