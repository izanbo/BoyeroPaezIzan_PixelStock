@extends('layouts.app')

@section('content')
    <div class="mb-3">
        <h1 class="h3">Categories</h1>
        <p class="text-muted mb-0">{{ $categories->count() }} categories</p>
    </div>

    <table class="table table-striped bg-white">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Productes</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $categoria)
                <tr>
                    <td>{{ $categoria->nom }}</td>
                    <td>{{ $categoria->productes_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="text-muted">No hi ha cap categoria.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection