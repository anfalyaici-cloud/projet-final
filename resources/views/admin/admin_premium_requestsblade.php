@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Premium Requests</h2>

    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Patient Name</th>
                <th>Card Number</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $request)
            <tr>
                <td>{{ $request->user->name }}</td>
                <td>{{ $request->card_number }}</td>
                <td>
                    <form action="{{ route('premium.approve', $request->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Accept</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
