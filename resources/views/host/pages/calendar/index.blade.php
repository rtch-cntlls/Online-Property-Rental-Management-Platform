@extends('layouts.host')

@section('title', 'Multi-Calendar & Availability')

@section('content')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 bg-white p-4 rounded-4 shadow-sm border border-light">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 10px; font-weight: 700; letter-spacing: 0.05em;">OPERATIONS HUB</span>
            </div>
            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Multi-Calendar & Availability</h4>
            <p class="text-secondary mb-0" style="font-size: 0.85rem;">Monitor live guest schedules, check-ins, and multi-property occupancy.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <label for="propertyFilter" class="text-secondary fw-semibold text-nowrap" style="font-size: 0.8rem;">Filter Property:</label>
            <select id="propertyFilter" class="form-select form-select-sm fw-semibold text-dark shadow-none rounded-4" style="min-width: 220px; border-color: #cbd5e1; padding: 8px 12px;" onchange="filterCalendarProperty(this.value)">
                <option value="all" {{ ($selectedPropertyId ?? 'all') == 'all' ? 'selected' : '' }}>All Properties Overview</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}" {{ ($selectedPropertyId ?? '') == $prop->id ? 'selected' : '' }}>{{ $prop->title }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="card border-0 rounded-4 bg-white shadow-sm p-4">
        <div id="hostMultiCalendar" style="min-height: 700px;"></div>
    </div>
</div>
<div class="modal fade" id="reservationDetailsModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom px-4 py-3 bg-light rounded-top-4">
                <h6 class="modal-title fw-bold text-dark mb-0" id="reservationModalLabel">Reservation Details</h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="font-size: 13px;">
                <div class="mb-3 pb-3 border-bottom">
                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 10px; letter-spacing: 0.05em;">Property Listing</span>
                    <span class="fw-bold text-dark fs-6" id="modalPropertyTitle">-</span>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 10px; letter-spacing: 0.05em;">Guest Name</span>
                        <span class="fw-semibold text-dark" id="modalGuestName">-</span>
                    </div>
                    <div class="col-6">
                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 10px; letter-spacing: 0.05em;">Party Size</span>
                        <span class="fw-semibold text-dark" id="modalGuestCount">-</span>
                    </div>
                </div>
                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-6">
                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 10px; letter-spacing: 0.05em;">Check-In Date</span>
                        <span class="fw-semibold text-success" id="modalCheckIn">-</span>
                    </div>
                    <div class="col-6">
                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 10px; letter-spacing: 0.05em;">Check-Out Date</span>
                        <span class="fw-semibold text-danger" id="modalCheckOut">-</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-4">
                    <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.05em;">Total Payout</span>
                    <span class="fw-bold text-dark font-monospace fs-5" id="modalTotalPrice">₱0.00</span>
                </div>
            </div>
            <div class="modal-footer border-top bg-light px-4 py-3 rounded-bottom-4">
                <button type="button" class="btn btn-dark btn-sm px-4 rounded-pill fw-semibold shadow-sm" data-bs-dismiss="modal" style="font-size: 12px;">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('hostMultiCalendar');
        var calendarEvents = @json($events);

        window.hostCalendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            events: calendarEvents,
            eventClick: function(info) {
                let props = info.event.extendedProps;
                
                document.getElementById('modalPropertyTitle').textContent = props.property;
                document.getElementById('modalGuestName').textContent = props.guest;
                document.getElementById('modalGuestCount').textContent = props.guests_count + ' guest(s)';
                document.getElementById('modalCheckIn').textContent = info.event.startStr;
                
                let checkoutDate = new Date(info.event.end);
                checkoutDate.setDate(checkoutDate.getDate() - 1);
                document.getElementById('modalCheckOut').textContent = checkoutDate.toISOString().split('T')[0];
                
                document.getElementById('modalTotalPrice').textContent = '₱' + Number(props.total_price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                var modal = new bootstrap.Modal(document.getElementById('reservationDetailsModal'));
                modal.show();
            },
            height: 'auto',
            contentHeight: 680
        });

        window.hostCalendar.render();
    });

    function filterCalendarProperty(propertyId) {
        window.location.href = "{{ route('host.calendar') }}?property_id=" + propertyId;
    }
</script>
@endsection