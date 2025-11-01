<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('barangList.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('createBarang');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request -> validate([
            'nama_barang' => 'required | max:225 | unique:barangs,nama_barang',
            'kondisi_barang' => 'required | max:225',
            'jumlah_barang' => 'required | max:12 | min:1',
            'harga_barang' => 'required | numeric | min:0'
        ]);

        Barang::create($validated);
        return redirect()->route('barang.index')->with('success', 'Items created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return view('details.index', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id){
        $barang = Barang::findOrFail($id);

        return view('action.editBarang', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $request -> validate([
            'nama_barang' => 'required | max:225',
            'kondisi_barang' => 'required | max:225',
            'jumlah_barang' => 'required | max:12',
            'harga_barang' => 'required | numeric'
        ]);

        $barang -> update($request->all());
        return redirect()->route('barang.index')->with('success', 'Items updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Barang::destroy($id);

        DB::statement('ALTER TABLE barangs AUTO_INCREMENT = 1');

        return redirect()->route('barang.index')->with('success','Items removed succesfully!');
    }
}
