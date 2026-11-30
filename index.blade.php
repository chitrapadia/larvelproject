@extends('layouts.app')
@section('title', 'The daybook')
@section('content')
<div class="page-heading daybook-heading">
    <div>
        <p class="eyebrow"><x-icon name="calendar-days" size="14" /> {{ now()->format('l · j F Y') }}</p>
        <h1>The daybook</h1>
        <p class="subtitle">Who’s coming in, what they’ve booked, and who’s looking after them.</p>
    </div>
    <a class="button primary" href="{{ route('appointments.create') }}"><x-icon name="plus" size="17" /> Book a visit</a>
</div>

<div class="summary-strip" aria-label="Appointment summary">
    <div class="summary-item"><span>ON TODAY</span><strong>{{ $stats['today'] }}</strong><small>{{ $stats['today'] === 1 ? 'visit on the book' : 'visits on the book' }}</small></div>
    <div class="summary-item"><span>STILL TO COME</span><strong>{{ $stats['upcoming'] }}</strong><small>across the studio</small></div>
    <div class="summary-item"><span>COMPLETED</span><strong>{{ $stats['completed'] }}</strong><small>visits, all time</small></div>
    <div class="summary-aside"><span class="summary-rule"></span><p>Good work takes time.<br><small>Leave a little breathing room between visits.</small></p></div>
</div>

<section class="schedule-section" aria-labelledby="schedule-title">
    <div class="schedule-topline">
        <div><p class="eyebrow">THE STUDIO CALENDAR</p><h2 id="schedule-title">All appointments <span>{{ $appointments->total() }}</span></h2></div>
        <form class="filters" method="GET" action="{{ route('appointments.index') }}">
            <label class="searchbox"><x-icon name="search" size="16" /><input type="search" name="search" value="{{ request('search') }}" maxlength="120" placeholder="Find a client" aria-label="Search by client name or phone number"></label>
            <label class="filter-select"><span>STYLIST</span><select name="stylist" aria-label="Filter by stylist" data-custom-select><option value="">Everyone</option>@foreach($stylists as $stylist)<option value="{{ $stylist->id }}" @selected(request('stylist') == $stylist->id)>{{ $stylist->name }}</option>@endforeach</select></label>
            <label class="filter-select"><span>STATUS</span><select name="status" aria-label="Filter by status" data-custom-select><option value="">Any status</option>@foreach(['Booked','Completed','Cancelled','No-show'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>@endforeach</select></label>
            <button class="button filter-button" type="submit">Show results</button>
            @if(request()->hasAny(['search','stylist','status']))<a class="clear-link" href="{{ route('appointments.index') }}">Clear</a>@endif
        </form>
    </div>
    @error('search')<p class="filter-error" role="alert">{{ $message }}</p>@enderror
    @error('stylist')<p class="filter-error" role="alert">Choose a stylist from the list.</p>@enderror
    @error('status')<p class="filter-error" role="alert">Choose a valid appointment status.</p>@enderror

    @forelse($dayGroups as $day => $dayAppointments)
        @php($date = \Carbon\Carbon::parse($day))
        <section class="day-group" aria-label="Appointments for {{ $date->format('l, F j') }}">
            <div class="day-stamp"><span>{{ $date->format('D') }}</span><strong>{{ $date->format('d') }}</strong><small>{{ $date->format('M') }}</small></div>
            <div class="day-content">
                <header class="day-heading"><h3>{{ $date->isToday() ? 'Today' : $date->format('l, F j') }}</h3><span>{{ $dayAppointments->count() }} {{ $dayAppointments->count() === 1 ? 'appointment' : 'appointments' }}</span></header>
                <div class="visit-list">
                    @foreach($dayAppointments as $appointment)
                        <article class="visit-row">
                            <div class="visit-time"><strong>{{ $appointment->appointment_at->format('g:i') }}</strong><span>{{ $appointment->appointment_at->format('A') }}</span></div>
                            <div class="visit-marker"><i></i></div>
                            <a class="visit-main" href="{{ route('appointments.show', $appointment) }}">
                                <div class="visit-name-line"><h4>{{ $appointment->customer_name }}</h4><span class="status status-{{ strtolower(str_replace(' ', '-', $appointment->status)) }}"><i></i>{{ $appointment->status }}</span></div>
                                <p>{{ $appointment->service->name }} <span class="dot-separator">·</span> with {{ $appointment->stylist->name }}</p>
                                <small>{{ $appointment->contact_number }}</small>
                            </a>
                            <div class="visit-charge"><span>FEE</span><strong>₹{{ number_format($appointment->service_charge, 0) }}</strong></div>
                            <a class="visit-open" href="{{ route('appointments.show', $appointment) }}" aria-label="Open {{ $appointment->customer_name }}’s appointment"><x-icon name="arrow-up-right" size="16" /></a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @empty
        <div class="empty-state">
            <div class="empty-illustration"><span></span><x-icon name="calendar-plus" size="27" /></div>
            <p class="eyebrow">A CLEAR PATCH IN THE DAY</p>
            <h3>{{ request()->hasAny(['search','stylist','status']) ? 'No visits found' : 'Nothing on the book just yet' }}</h3>
            <p>{{ request()->hasAny(['search','stylist','status']) ? 'Try a different name, stylist, or status.' : 'When the first visit is booked, it’ll find a home here.' }}</p>
            @unless(request()->hasAny(['search','stylist','status']))<a class="text-action" href="{{ route('appointments.create') }}">Book the first visit <x-icon name="arrow-up-right" size="15" /></a>@endunless
        </div>
    @endforelse

    @if($appointments->hasPages())<div class="pagination">{{ $appointments->links() }}</div>@endif
</section>
@endsection
