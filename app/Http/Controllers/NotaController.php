<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Nota;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function index()
    {
        $notas = Nota::latest()->get(); // todas las notas, ordenadas por fecha
        return view('home', compact('notas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required|max:255',
        'contenido' => 'required',
    ]);

    Nota::create([
        'titulo'   => $request->titulo,
        'contenido'=> $request->contenido,
        'publica'  => $request->has('publica'),
        'user_id'  => Auth::id(), // más seguro que auth()->id()
    ]);

    return redirect()->route('home');
}

}
