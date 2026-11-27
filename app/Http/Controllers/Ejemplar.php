<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Ejemplar extends Controller
{
    private function fetchDataFromApi($url)
    {
        $response = Http::get($url);
        return $response->json();
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $ejemplares = $this->fetchDataFromApi($url . '/ejemplares');

        return view('ejemplares.index', compact('ejemplares'));
    }

    public function show($codigo)
    {
        $url = env('URL_SERVER_API');
        $ejemplar = $this->fetchDataFromApi($url . '/ejemplares/' . $codigo);

        return view('ejemplares.show', compact('ejemplar'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $libros = $this->fetchDataFromApi($url . '/libros');

        return view('ejemplares.create', compact('libros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => ['required', 'string', 'max:255'],
            'localizacion' => ['required', 'string', 'max:255'],
            'id_libro' => ['required', 'integer'],
        ]);

        $url = env('URL_SERVER_API');

        Http::post($url . '/ejemplares', $request->only([
            'codigo',
            'localizacion',
            'id_libro',
        ]))->throw();

        return redirect()->route('ejemplares.index');
    }

    public function edit($codigo)
    {
        $url = env('URL_SERVER_API');
        $ejemplar = $this->fetchDataFromApi($url . '/ejemplares/' . $codigo);
        $libros = $this->fetchDataFromApi($url . '/libros');

        return view('ejemplares.edit', compact('ejemplar', 'libros'));
    }

    public function update(Request $request, $codigo)
    {
        $request->validate([
            'codigo' => ['required', 'string', 'max:255'],
            'localizacion' => ['required', 'string', 'max:255'],
            'id_libro' => ['required', 'integer'],
        ]);

        $url = env('URL_SERVER_API');

        Http::put($url . '/ejemplares/' . $codigo, $request->only([
            'codigo',
            'localizacion',
            'id_libro',
        ]))->throw();

        return redirect()->route('ejemplares.index');
    }

    public function destroy($codigo)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/ejemplares/' . $codigo)->throw();

        return redirect()->route('ejemplares.index');
    }
}