<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Usuario extends Controller
{
    private function fetchDataFromApi($url)
    {
        $response = Http::get($url);
        return $response->json();
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $usuarios = $this->fetchDataFromApi($url . '/usuarios');

        return view('usuarios.index', compact('usuarios'));
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $usuario = $this->fetchDataFromApi($url . '/usuarios/' . $id);

        return view('usuarios.show', compact('usuario'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'cedula' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255'],
            'celular' => ['required', 'string', 'max:255'],
        ]);

        $url = env('URL_SERVER_API');

        Http::post($url . '/usuarios', $request->only([
            'nombre',
            'cedula',
            'correo',
            'celular',
        ]))->throw();

        return redirect()->route('usuarios.index');
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $usuario = $this->fetchDataFromApi($url . '/usuarios/' . $id);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'cedula' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255'],
            'celular' => ['required', 'string', 'max:255'],
        ]);

        $url = env('URL_SERVER_API');

        Http::put($url . '/usuarios/' . $id, $request->only([
            'nombre',
            'cedula',
            'correo',
            'celular',
        ]))->throw();

        return redirect()->route('usuarios.index');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/usuarios/' . $id)->throw();

        return redirect()->route('usuarios.index');
    }
}