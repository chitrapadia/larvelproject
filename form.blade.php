@extends('layouts.app')
@php($editing = $appointment->exists)
@php($minimumDate = $editing && $appointment->appointment_at && $appointment->appointment_at->isPast() ? $appointment->appointment_at : now())
@section('title', $editing ? 'Edit appointment' : 'New appointment')
@section('crumb', $editing ? 'Edit appointment' : 'New appointment')
@section('content')
<div class="booking-back"><a class="back-link" href="{{ $editing ? route('appointments.show', $appointment) : route('appointments.index') }}"><x-icon name="chevron-left" size="16" /> {{ $editing ? 'Appointment details' : 'All appointments' }}</a></div>
<div class="page-heading booking-heading"><div><p class="eyebrow">{{ $editing ? 'UPDATE THE DETAILS' : 'MAISON / NEW VISIT' }}</p><h1>{{ $editing ? 'Edit appointment' : 'Book a visit' }}</h1><p class="subtitle">{{ $editing ? 'Keep the details up to date.' : 'Make a little room in the daybook.' }}</p></div></div>

<form class="panel form-panel" method="POST" action="{{ $editing ? route('appointments.update', $appointment) : route('appointments.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif
    @if($errors->any())
        <div class="error-summary" role="alert"><strong>Please check these details</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="form-section-title"><span class="section-number">01</span><div><h2>Client details</h2><p>The person behind the appointment.</p></div></div>
    <div class="form-grid">
        <label class="field">
            <span class="field-label">Client name <span class="required-mark">*</span></span>
            <input name="customer_name" value="{{ old('customer_name', $appointment->customer_name) }}" placeholder="e.g. Aditi Sharma" required minlength="2" maxlength="120" pattern="[\p{L}\p{M}][\p{L}\p{M}\s.'’\-]{1,119}" title="Use letters, spaces, apostrophes, periods, or hyphens." autocomplete="name" aria-invalid="{{ $errors->has('customer_name') ? 'true' : 'false' }}" aria-describedby="customer-name-error">
            @error('customer_name')<small class="field-error" id="customer-name-error">{{ $message }}</small>@else<small class="field-help" id="customer-name-error">Use the name they’d like us to call them.</small>@enderror
        </label>
        <label class="field">
            <span class="field-label">Contact number <span class="required-mark">*</span></span>
            <input name="contact_number" type="tel" inputmode="numeric" value="{{ old('contact_number', $appointment->contact_number) }}" placeholder="e.g. 98765 43210" required minlength="10" maxlength="10" pattern="[0-9]{10}" title="Enter exactly 10 digits, without spaces or a country code." autocomplete="tel-national" data-digits-only aria-invalid="{{ $errors->has('contact_number') ? 'true' : 'false' }}" aria-describedby="contact-number-error">
            @error('contact_number')<small class="field-error" id="contact-number-error">{{ $message }}</small>@else<small class="field-help" id="contact-number-error">Enter 10 digits, numbers only.</small>@enderror
        </label>
    </div>

    <div class="form-section-title section-spaced"><span class="section-number">02</span><div><h2>Visit details</h2><p>Choose what they’re here for and when.</p></div></div>
    <div class="form-grid">
        <label class="field">
            <span class="field-label">Service <span class="required-mark">*</span></span>
            <select name="service_id" required aria-invalid="{{ $errors->has('service_id') ? 'true' : 'false' }}" aria-describedby="service-error" id="service-select" data-custom-select>
                <option value="">Choose a service</option>
                @foreach($services as $service)<option value="{{ $service->id }}" data-charge="{{ $service->standard_charge }}" @selected(old('service_id', $appointment->service_id) == $service->id)>{{ $service->name }} — ₹{{ number_format($service->standard_charge,2) }}</option>@endforeach
            </select>
            @error('service_id')<small class="field-error" id="service-error">{{ $message }}</small>@else<small class="field-help" id="service-error">The charge follows the selected service.</small>@enderror
        </label>
        <label class="field">
            <span class="field-label">Preferred stylist <span class="required-mark">*</span></span>
            <select name="stylist_id" required aria-invalid="{{ $errors->has('stylist_id') ? 'true' : 'false' }}" aria-describedby="stylist-error" data-custom-select>
                <option value="">Choose a stylist</option>
                @foreach($stylists as $stylist)<option value="{{ $stylist->id }}" @selected(old('stylist_id', $appointment->stylist_id) == $stylist->id)>{{ $stylist->name }}{{ $stylist->specialty ? ' · '.$stylist->specialty : '' }}</option>@endforeach
            </select>
            @error('stylist_id')<small class="field-error" id="stylist-error">{{ $message }}</small>@enderror
        </label>
        <label class="field">
            <span class="field-label">Date & time <span class="required-mark">*</span></span>
            <input type="datetime-local" name="appointment_at" value="{{ old('appointment_at', $appointment->appointment_at?->format('Y-m-d\\TH:i')) }}" min="{{ $minimumDate->format('Y-m-d\\TH:i') }}" required aria-invalid="{{ $errors->has('appointment_at') ? 'true' : 'false' }}" aria-describedby="appointment-at-error" data-custom-datetime>
            @error('appointment_at')<small class="field-error" id="appointment-at-error">{{ $message }}</small>@else<small class="field-help" id="appointment-at-error">Choose a future time for the visit.</small>@enderror
        </label>
        <label class="field">
            <span class="field-label">Status <span class="required-mark">*</span></span>
            <select name="status" required aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}" aria-describedby="status-error" data-custom-select>
                @foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status', $appointment->status ?? 'Booked') === $status)>{{ $status }}</option>@endforeach
            </select>
            @error('status')<small class="field-error" id="status-error">{{ $message }}</small>@enderror
        </label>
    </div>

    <div class="charge-card"><span class="charge-icon"><x-icon name="sparkles" size="16" /></span><div><strong>Service charge</strong><small>Set automatically from the selected service</small></div><strong id="charge-value">₹{{ number_format(old('service_id') ? (float)($services->firstWhere('id', old('service_id'))?->standard_charge ?? $appointment->service_charge ?? 0) : (float)($appointment->service_charge ?? 0),2) }}</strong></div>
    <label class="field notes-field"><span class="field-label notes-label">Notes <small class="optional">OPTIONAL</small></span><textarea name="notes" rows="3" maxlength="1000" placeholder="Anything helpful for the stylist to know…" aria-invalid="{{ $errors->has('notes') ? 'true' : 'false' }}" aria-describedby="notes-error">{{ old('notes', $appointment->notes) }}</textarea>@error('notes')<small class="field-error" id="notes-error">{{ $message }}</small>@else<small class="field-help" id="notes-error">Up to 1,000 characters.</small>@enderror</label>
    <div class="form-actions"><a class="button subtle" href="{{ $editing ? route('appointments.show', $appointment) : route('appointments.index') }}">Cancel</a><button class="button primary" type="submit">{{ $editing ? 'Save changes' : 'Book appointment' }} <x-icon name="arrow-up-right" size="15" /></button></div>
</form>
<script>const service=document.querySelector('#service-select'),charge=document.querySelector('#charge-value');if(service&&charge){service.addEventListener('change',()=>{const option=service.selectedOptions[0];if(option?.dataset.charge)charge.textContent='₹'+Number(option.dataset.charge).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2})})}</script>
@endsection
