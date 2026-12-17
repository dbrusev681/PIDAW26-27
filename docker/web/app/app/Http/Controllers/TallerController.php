<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use Illuminate\Http\Request;

class TallerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Taller $taller)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Taller $taller)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Taller $taller)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Taller $taller)
    {
        //
    }

    // Permite buscar los talleres por su nombre
    public function buscar(Request $request)
    {
        $request->validate([
            'nombre' => ['nullable', 'string', 'max:255'],
        ]);

        $nombre = $request->input('nombre', '');

        $talleres = Taller::where('nombre', 'ILIKE', '%' . $nombre . '%')
            ->select('id', 'nombre')
            ->orderBy('nombre')
            ->limit(5)
            ->get();

        return response()->json($talleres);
    }
}
