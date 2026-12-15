@extends('layouts.host')

@section('title', 'Payout Settings')
@section('page_heading', 'Payout Settings')

@section('content')
@include('components.sweetAlert')

@php
    $activeMethod = (string) old('payout_method', $profile->payout_method ?? 'gcash');
    if (!in_array($activeMethod, ['gcash', 'maya'], true)) {
        $activeMethod = 'gcash';
    }
    $qrUrl = !empty($profile->payout_qr_image) ? asset($profile->payout_qr_image) : '';
@endphp

<div class="host-payout-page">
    <!-- Header -->
    <div class="mb-4">
        <h2 class="host-payout-title fw-bold mb-1">
            Payout Settings
        </h2>
        <p class="host-payout-subtitle mb-0">
            Configure your default payment channel and QR code displayed to guests during booking checkout.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 px-3 mb-4 host-payout-alert" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 align-items-stretch">
        <!-- Channel & Account Form -->
        <div class="col-12 col-lg-7">
            <form action="{{ route('payout.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="payoutSettingsForm"
                  data-initial-method="{{ $activeMethod }}"
                  class="card border border-light rounded-3 bg-white shadow-sm h-100">
                @csrf

                <div class="card-body p-4">
                    <div class="pb-3 mb-4 border-bottom border-light">
                        <h3 class="host-payout-card-title fw-bold mb-1">
                            Merchant Channel Gateway
                        </h3>
                        <p class="host-payout-card-desc mb-0">
                            Choose how guests send direct payments for approved reservations.
                        </p>
                    </div>

                    <!-- Channel Selector -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <label class="host-channel-card rounded-3 border border-light p-3 d-flex align-items-center justify-content-between gap-3 mb-0 {{ $activeMethod === 'gcash' ? 'is-selected' : '' }}">
                            <div>
                                <div class="host-channel-name fw-bold">
                                    GCash e-Wallet
                                </div>
                                <div class="host-channel-hint">
                                    Receive instant transfers via registered GCash mobile wallet
                                </div>
                            </div>
                            <input type="radio"
                                   name="payout_method"
                                   value="gcash"
                                   class="form-check-input host-channel-radio flex-shrink-0"
                                   {{ $activeMethod === 'gcash' ? 'checked' : '' }}>
                        </label>

                        <label class="host-channel-card rounded-3 border border-light p-3 d-flex align-items-center justify-content-between gap-3 mb-0 {{ $activeMethod === 'maya' ? 'is-selected' : '' }}">
                            <div>
                                <div class="host-channel-name fw-bold">
                                    Maya Digital Wallet
                                </div>
                                <div class="host-channel-hint">
                                    Receive instant transfers via registered Maya mobile wallet
                                </div>
                            </div>
                            <input type="radio"
                                   name="payout_method"
                                   value="maya"
                                   class="form-check-input host-channel-radio flex-shrink-0"
                                   {{ $activeMethod === 'maya' ? 'checked' : '' }}>
                        </label>
                    </div>

                    <!-- GCash Number Field -->
                    <div id="gcash-field-group" class="mb-4 {{ $activeMethod === 'gcash' ? '' : 'd-none' }}">
                        <label for="gcashNumberInput" class="form-label host-field-label fw-bold mb-1">
                            GCash Account Mobile Number
                        </label>
                        <input id="gcashNumberInput"
                               type="text"
                               name="gcash_number"
                               value="{{ old('gcash_number', $profile->gcash_number) }}"
                               placeholder="0917XXXXXXX"
                               class="form-control host-input rounded-3">
                    </div>

                    <!-- Maya Number Field -->
                    <div id="maya-field-group" class="mb-4 {{ $activeMethod === 'maya' ? '' : 'd-none' }}">
                        <label for="mayaNumberInput" class="form-label host-field-label fw-bold mb-1">
                            Maya Account Mobile Number
                        </label>
                        <input id="mayaNumberInput"
                               type="text"
                               name="maya_number"
                               value="{{ old('maya_number', $profile->maya_number) }}"
                               placeholder="0918XXXXXXX"
                               class="form-control host-input rounded-3">
                    </div>

                    <!-- QR Code Upload -->
                    <div>
                        <label for="payoutQrInput" class="form-label host-field-label fw-bold mb-1">
                            Merchant QR Code Image
                        </label>
                        <input id="payoutQrInput"
                               type="file"
                               name="payout_qr_image"
                               accept="image/jpeg,image/png,image/jpg"
                               class="form-control host-file-input rounded-3">
                        <div class="host-field-help mt-1">
                            JPG, JPEG, or PNG up to 2 MB. Square high-contrast QR codes scan fastest.
                        </div>
                    </div>
                </div>

                <div class="card-footer host-payout-footer px-4 py-3 border-top border-light d-flex justify-content-end">
                    <button type="submit"
                            class="btn btn-sm host-save-btn rounded-3 px-4 py-2 fw-semibold">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- Live QR Preview Card -->
        <div class="col-12 col-lg-5">
            <div class="card border border-light rounded-3 bg-white shadow-sm p-4 h-100 d-flex flex-column align-items-center justify-content-center text-center">
                <span class="host-qr-heading text-uppercase fw-bold mb-3">
                    Guest Checkout QR Preview
                </span>

                <div class="host-qr-frame rounded-3 border border-light p-3 mb-3 d-inline-flex align-items-center justify-content-center"
                     id="qrPreviewBox"
                     data-qr-src="{{ $qrUrl }}">
                    @if($qrUrl !== '')
                        <img id="dashboard-qr-preview-element"
                             src="{{ $qrUrl }}"
                             alt="Active Merchant QR Code"
                             class="host-qr-img rounded-3">
                    @else
                        <div id="dashboard-qr-empty-placeholder"
                             class="host-qr-placeholder rounded-3 d-flex flex-column align-items-center justify-content-center px-3">
                            <span class="fw-semibold d-block mb-1">No QR Uploaded</span>
                            <small>Upload an image to preview here</small>
                        </div>
                    @endif
                </div>

                <p class="host-qr-caption mb-0">
                    Shown to guests on the reservation confirmation screen when completing payment.
                </p>
            </div>
        </div>
    </div>
</div>
    <script src="{{ asset('script/host/payment/payout-settings.js') }}"></script>
@endsection