@extends('layouts.app')

@section('content')
    <div class="mb-3">
        <h1 class="h3">Empleats</h1>
        <p class="text-muted mb-0">{{ $empleats->count() }} empleats</p>
    </div>

    <table class="table table-striped bg-white">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Departament</th>
                <th class="text-end">Hores setmanals</th>
                <th class="text-end">Sou</th>
                <th>Telèfon</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($empleats as $empleat)
                <tr>
                    <td>{{ $empleat->nom }}</td>
                    <td>{{ $empleat->email }}</td>
                    <td>{{ $empleat->departament->value }}</td>
                    <td class="text-end">{{ $empleat->hores_setmanals }}</td>
                    <td class="text-end">{{ number_format($empleat->sou, 2, ',', '.') }} €</td>
                    <td>{{ $empleat->telefon ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-muted">No hi ha cap empleat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
