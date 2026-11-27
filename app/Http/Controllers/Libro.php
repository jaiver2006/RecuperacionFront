<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Libro extends Controller
{
    private function fetchDataFromApi($url)
    {
        $response = Http::get($url);
        return $response->json();
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $libros = $this->fetchDataFromApi($url . '/libros');

        return view('libros.index', compact('libros'));
    }

    public function show($codigo)
    {
        $url = env('URL_SERVER_API');
        $libro = $this->fetchDataFromApi($url . '/libros/' . $codigo);

        return view('libros.show', compact('libro'));
    }

    public function create()
    {
        return view('libros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => ['required', 'string', 'max:255'],
            'editorial' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'titulo' => ['required', 'string', 'max:255'],
            'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $url = env('URL_SERVER_API');
        $file = $request->file('imagen');

        Http::attach('imagen', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
            ->post($url . '/libros', $request->only([
                'codigo',
                'editorial',
                'autor',
                'titulo',
            ]))
            ->throw();

        return redirect()->route('libros.index');
    }

    public function edit($codigo)
    {
        $url = env('URL_SERVER_API');
        $libro = $this->fetchDataFromApi($url . '/libros/' . $codigo);

        return view('libros.edit', compact('libro'));
    }

    public function update(Request $request, $codigo)
    {
        $request->validate([
            'editorial' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'titulo' => ['required', 'string', 'max:255'],
        ]);

        $url = env('URL_SERVER_API');

        Http::put($url . '/libros/' . $codigo, $request->only([
            'editorial',
            'autor',
            'titulo',
        ]))->throw();

        return redirect()->route('libros.index');
    }

    public function destroy($codigo)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/libros/' . $codigo)->throw();

        return redirect()->route('libros.index');
    }
}