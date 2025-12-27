@extends('layouts.premium')

@section('content')
<div class="booking-form">
    <h2>Book an Appointment</h2>
    <form action="{{ route('booking.store') }}" method="post">
        @csrf
        <div class="row">
        <div class="col-lg-6 col-12">
            <input type="text" name="name" id="name" class="form-control" placeholder="Full Name" required>
        </div>


            <div class="col-lg-6 col-12">
    <div class="datepicker-container">
        <input type="text" name="date" id="date" class="form-control datepicker" placeholder="Select Date" readonly required>
        <i class="fa fa-calendar calendar-icon"></i>
    </div>
</div>

            <div class="col-lg-6 col-12">
                <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone Number" required>
            </div>

            <div class="col-lg-6 col-12">
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="col-12">
                <textarea class="form-control" rows="5" id="message" name="message" placeholder="Additional Message"></textarea>
            </div>

            <div class="col-lg-3 col-md-4 col-6 mx-auto">
                <button type="submit" class="form-control">Book Now</button>
            </div>
        </div>
    </form>
   

</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation du datepicker
    flatpickr("#date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        disable: [
            function(date) {
                // Désactiver les weekends (samedi et dimanche)
                return (date.getDay() === 0 || date.getDay() === 6);
            }
        ],
        locale: {
            firstDayOfWeek: 1 // Commence la semaine par lundi
        }
    });
});
</script>
  
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@endsection

@push('styles')
    <!-- Lien vers ton fichier CSS -->
    <link href="{{ asset('css/booking.css') }}" rel="stylesheet">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush
@push('scripts')
    <script src="{{ asset('js/booking.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@endpush
