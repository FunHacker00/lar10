<?php

namespace App\Http\Controllers;

use App\Models\Perabotan;
use Illuminate\Http\Request;

class PerabotanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $perabotans = Perabotan::when($search, function ($query) use ($search) {
            return $query->where('nama_barang', 'like', '%' . $search . '%');
        })->paginate(10);

        return view('admin.perabotans.index', compact('perabotans', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.perabotans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
        ]);

        Perabotan::create($request->all());

        return redirect()->route('perabotans.index')->with('success', 'Perabotan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $perabotan = Perabotan::findOrFail($id);
        return view('admin.perabotans.show', compact('perabotan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $perabotan = Perabotan::findOrFail($id);
        return view('admin.perabotans.edit', compact('perabotan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
        ]);

        $perabotan = Perabotan::findOrFail($id);
        $perabotan->update($request->all());

        return redirect()->route('perabotans.index')->with('success', 'Perabotan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $perabotan = Perabotan::findOrFail($id);
        $perabotan->delete();

        return redirect()->route('perabotans.index')->with('success', 'Perabotan berhasil dihapus.');
    }
}
