@extends('layouts.host')

@section('title', 'Multi-Calendar & Availability')
@section('page_heading', 'Multi-Calendar & Availability')

@section('content')
@include('components.sweetAlert')

@php
    $currentPropId = (string) ($selectedPropertyId ?? 'all');
    $safeEvents = isset($events) && is_array($events) ? array_values($events) : [];
    $safeLegend = isset($propertyLegend) && is_array($propertyLegend) ? array_values($propertyLegend) : [];
@endphp

<div class="host-cal-page" data-calendar-base-url="{{ route('host.calendar') }}">
    <!-- Header & Property Filter -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="host-cal-title fw-bold mb-1">
                Multi-Calendar &amp; Availability
            </h2>
            <p class="host-cal-subtitle mb-0">
                Monitor approved guest stays, check-in dates, and multi-property occupancy schedules.
            </p>
        </div>

        <form method="GET"
              action="{{ route('host.calendar') }}"
              id="calendarPropertyFilterForm"
              class="d-flex align-items-center gap-2 align-self-start align-self-md-center">
            <label for="propertyFilter" class="host-cal-filter-label fw-semibold text-nowrap mb-0">
                Property
            </label>
            <select id="propertyFilter"
                    name="property_id"
                    class="form-select form-select-sm host-cal-select rounded-3 bg-white border border-light shadow-sm">
                <option value="all" {{ $currentPropId === 'all' ? 'selected' : '' }}>
                    All Properties Overview
                </option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}" {{ $currentPropId === (string) $prop->id ? 'selected' : '' }}>
                        {{ $prop->title }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Summary Strip -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-sm-3">
            <div class="host-cal-kpi rounded-3 bg-white border border-light shadow-sm p-4 h-100">
                <span class="host-cal-kpi-label text-uppercase fw-bold d-block">
                    Approved Stays
                </span>
                <div id="calStatBookings" class="host-cal-kpi-value fw-bold ">
                    0
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-3">
            <div class="host-cal-kpi rounded-3 bg-white border border-light shadow-sm p-4 h-100">
                <span class="host-cal-kpi-label text-uppercase fw-bold d-block">
                    Total Guest Nights
                </span>
                <div id="calStatNights" class="host-cal-kpi-value host-cal-accent fw-bold ">
                    0
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-3">
            <div class="host-cal-kpi rounded-3 bg-white border border-light shadow-sm p-4 h-100">
                <span class="host-cal-kpi-label text-uppercase fw-bold d-block">
                    Scheduled Payout
                </span>
                <div id="calStatPayout" class="host-cal-kpi-value fw-bold ">
                    ₱0.00
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Card -->
    <section class="host-cal-card rounded-3 bg-white border border-light shadow-sm p-4">
        @if(count($safeLegend) > 0)
            <div class="d-flex flex-wrap align-items-center gap-3 pb-3 mb-4 border-bottom border-light host-cal-legend">
                @foreach($safeLegend as $item)
                    <span class="d-inline-flex align-items-center gap-2 host-cal-legend-item">
                        <span class="host-cal-swatch rounded-circle"
                              style="background-color: {{ $item['color'] ?? '#1d6446' }};"></span>
                        <span class="text-truncate host-cal-legend-name" title="{{ $item['title'] ?? '' }}">
                            {{ $item['title'] ?? 'Listing' }}
                        </span>
                    </span>
                @endforeach
            </div>
        @endif

        <div class="table-responsive host-cal-scroll">
            <div id="hostMultiCalendar" class="host-cal-canvas" aria-label="Multi-property reservation calendar"></div>
        </div>
    </section>
</div>

<!-- Reservation Details Modal -->
<div class="modal fade"
     id="reservationDetailsModal"
     tabindex="-1"
     aria-labelledby="reservationModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content host-cal-modal rounded-3 border border-light shadow">
            <div class="modal-header host-cal-modal-header px-4 py-3 border-bottom border-light">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="reservationModalLabel">
                        Reservation Details
                    </h6>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div class="pb-3 mb-3 border-bottom border-light">
                    <span class="host-cal-meta-label text-uppercase fw-bold d-block mb-1">
                        Property Listing
                    </span>
                    <span class="host-cal-prop-name fw-bold" id="modalPropertyTitle">-</span>
                </div>

                <div class="row g-3 pb-3 mb-3 border-bottom border-light">
                    <div class="col-6">
                        <span class="host-cal-meta-label text-uppercase fw-bold d-block mb-1">
                            Guest Name
                        </span>
                        <span class="host-cal-meta-val fw-semibold" id="modalGuestName">-</span>
                    </div>
                    <div class="col-6">
                        <span class="host-cal-meta-label text-uppercase fw-bold d-block mb-1">
                            Party Size
                        </span>
                        <span class="host-cal-meta-val fw-semibold " id="modalGuestCount">-</span>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <span class="host-cal-meta-label text-uppercase fw-bold d-block mb-1">
                            Check-In Date
                        </span>
                        <span class="host-cal-checkin fw-semibold " id="modalCheckIn">-</span>
                    </div>
                    <div class="col-6">
                        <span class="host-cal-meta-label text-uppercase fw-bold d-block mb-1">
                            Check-Out Date
                        </span>
                        <span class="host-cal-checkout fw-semibold " id="modalCheckOut">-</span>
                    </div>
                </div>

                <div class="host-cal-payout-box rounded-3 border border-light p-3 d-flex align-items-center justify-content-between gap-2">
                    <span class="host-cal-meta-label text-uppercase fw-bold">
                        Total Payout
                    </span>
                    <span class="host-cal-payout-val fw-bold " id="modalTotalPrice">₱0.00</span>
                </div>
            </div>

            <div class="modal-footer host-cal-modal-footer px-4 py-3 border-top border-light">
                <button type="button"
                        class="btn btn-sm host-cal-close-btn rounded-3 px-4 py-2 fw-semibold"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script type="application/json" id="hostCalendarEventsData">
    {!! json_encode($safeEvents, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script src="{{ asset('script/host/calendar/multi-calendar.js') }}"></script>
@endsection