<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EjemplarUsuario extends Controller
{
    private function fetchDataFromApi($url)
    {
        $response = Http::get($url);
        return $response->json();
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $ejemplarUsuarios = $this->fetchDataFromApi($url . '/ejemplar-usuarios');

        return view('ejemplar-usuarios.index', compact('ejemplarUsuarios'));
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $ejemplarUsuario = $this->fetchDataFromApi($url . '/ejemplar-usuarios/' . $id);

        return view('ejemplar-usuarios.show', compact('ejemplarUsuario'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $usuarios = $this->fetchDataFromApi($url . '/usuarios');
        $ejemplares = $this->fetchDataFromApi($url . '/ejemplares');

        return view('ejemplar-usuarios.create', compact('usuarios', 'ejemplares'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usuario_id' => ['required', 'integer'],
            'ejemplar_id' => ['required', 'integer'],
            'fecha' => ['required', 'date'],
        ]);

        $url = env('URL_SERVER_API');

        Http::post($url . '/ejemplar-usuarios', $request->only([
            'usuario_id',
            'ejemplar_id',
            'fecha',
        ]))->throw();

        return redirect()->route('ejemplar-usuarios.index');
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $ejemplarUsuario = $this->fetchDataFromApi($url . '/ejemplar-usuarios/' . $id);
        $usuarios = $this->fetchDataFromApi($url . '/usuarios');
        $ejemplares = $this->fetchDataFromApi($url . '/ejemplares');

        return view('ejemplar-usuarios.edit', compact('ejemplarUsuario', 'usuarios', 'ejemplares'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'usuario_id' => ['required', 'integer'],
            'ejemplar_id' => ['required', 'integer'],
            'fecha' => ['required', 'date'],
        ]);

        $url = env('URL_SERVER_API');

        Http::put($url . '/ejemplar-usuarios/' . $id, $request->only([
            'usuario_id',
            'ejemplar_id',
            'fecha',
        ]))->throw();

        return redirect()->route('ejemplar-usuarios.index');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/ejemplar-usuarios/' . $id)->throw();

        return redirect()->route('ejemplar-usuarios.index');
    }
}
