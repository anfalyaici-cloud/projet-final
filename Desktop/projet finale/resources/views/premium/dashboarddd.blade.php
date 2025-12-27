@extends('layouts.premium')

@section('content')
<div class="laboratory-dashboard">
    <!-- Header Section -->
    <div class="container">
        <h1 class="dashboardd-title">Patient Dashboard</h1>

        <!-- Section Informations du patient -->
        <div class="cardd patient-info">
            <div class="cardd-body">
                <h2>Welcome, <span class="patient-name">{{ Auth::user()->name ?? 'Premium Patient' }}</span></h2>
                <p>{{ Auth::user()->email }}</p>
                <p> {{ Auth::user()->patient->phone_number ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Grid -->
    <div class="dashboard-grid">
        
        <!-- Results Card -->
        <div class="dashboard-card results-card">
            <div class="card-header">
                <i class="fas fa-file-medical"></i>
                <h3>Résultats d'Analyses</h3>
            </div>
            <div class="card-body">
                <div class="results-list">
                    <!-- Exemple Result 1 -->
                    <div class="result-item">
                        <div class="result-type">Analyse sanguine</div>
                        <div class="result-date">10/04/2024</div>
                        <div class="result-actions">
                            <a href="#" class="btn-view-result">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="#" class="btn-download-result">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                    <!-- Exemple Result 2 -->
                    <div class="result-item">
                        <div class="result-type">Radiographie thorax</div>
                        <div class="result-date">05/04/2024</div>
                        <div class="result-actions">
                            <a href="#" class="btn-view-result">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="#" class="btn-download-result">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <a href="#" class="btn-view-all">Voir tous les résultats</a>
            </div>
        </div>

        <!-- Appointments Card -->
        <div class="dashboard-card appointment-card">
            <div class="card-header">
                <i class="fas fa-calendar-alt"></i>
                <h3>Appointments</h3>
            </div>
            <div class="card-body">
                <div class="next-appointment">
                    <h4>Next Appointment</h4>
                    @isset($nextAppointment)
                        @if($nextAppointment)
                            <p class="appointment-date">{{ $nextAppointment->date }}</p>
                            @if ($nextAppointment)
    <span style="
        padding: 5px 10px;
        border-radius: 5px;
        background-color: 
            @if($nextAppointment->status == 'Accepted') green
            @elseif($nextAppointment->status == 'Refused')rgb(201, 15, 62)
            @elseif($nextAppointment->status == 'pending') orange
            @endif
        ;
        color: white;
        font-weight: bold;
        font-size: 12px;
        margin-right : 5px;
    ">
        {{ ucfirst($nextAppointment->status) ?? 'Pending' }}
    </span>
@else
    <span>Aucun rendez-vous</span>
@endif


                            
                        @else
                            <p class="appointment-date">No appointment</p>
                            <p class="appointment-status">-</p>
                        @endif
                    @else
                        <p class="appointment-date">No appointment</p>
                        <p class="appointment-status">-</p>
                    @endisset
                    <button class="btn-view-details"> Booking Now </button>
                </div>
            </div>
        </div>

        



        <!-- Messages Card -->
        <div class="dashboard-card messages-card">
            <div class="card-header">
                <i class="fas fa-envelope"></i>
                <h3>Messages</h3>
            </div>
            <div class="card-body">
                <div class="messages-list">
                    @if(isset($messages) && $messages->count() > 0)
                        @foreach($messages as $message)
                            <div class="message-item unread">
                                <div class="message-preview">{{ \Illuminate\Support\Str::limit($message->admin_reply, 50) }}</div>
                                <div class="message-date">{{ \Carbon\Carbon::parse($message->date_sent)->format('d/m H:i') }}</div>
                            </div>
                        @endforeach
                    @else
                        <p>No message available</p>
                    @endif
                </div>
                <a href="#" class="btn-view-all">See all messages</a>
            </div>
        </div>

    </div>
</div>

<script>
    // Simulation de quelques interactions
    document.querySelectorAll('.btn-view-details, .btn-new-appointment, .btn-view-result, .btn-download-result, .btn-view-all').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Cette fonctionnalité sera implémentée dans la version complète');
        });
    });
</script>
@endsection

