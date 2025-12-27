


@extends('layouts.admin') <!-- Ton layout Admin -->

@section('content')
<div class="container mt-5">
    <h2>🛡️ Demandes Premium</h2>

    <table class="table">
        <thead>
            <tr>
                <th>Patient</th>
                <th>Carte Bancaire</th>
                <th>Payé</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($requests as $request)
                <tr>
                    <td>{{ $request->user->name }}</td>
                    <td>{{ $request->card_number }}</td>
                    <td>{{ $request->is_paid ? '✅' : '❌' }}</td>
                    <td>
                        @if (!$request->is_approved)
                        <form action="{{ route('admin.premium.requests.approve', $request->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Accepter</button>
                        </form>
                        @else
                            Déjà approuvé ✅
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
