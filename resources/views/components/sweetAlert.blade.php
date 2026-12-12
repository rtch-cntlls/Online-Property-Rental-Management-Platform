<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swal === 'undefined') {
            return;
        }

        const baseToastConfig = {
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: '#0e241b',
            color: '#f4f8f6',
            customClass: {
                popup: 'rounded-3 shadow-lg p-3 toast-popup-card',
                title: 'fw-semibold p-0 m-0 toast-title-text',
                htmlContainer: 'p-0 m-0 mt-1 toast-body-copy',
                timerProgressBar: 'toast-progress-fill'
            },
            showClass: {
                popup: 'animate__animated animate__fadeInRight animate__faster'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutRight animate__faster'
            },
            didOpen: function (toast) {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        };

        @if (session('success'))
            Swal.fire({
                ...baseToastConfig,
                icon: 'success',
                iconColor: '#34d399',
                title: @json(session('success'))
            });
        @endif

        @if (session('error'))
            Swal.fire({
                ...baseToastConfig,
                icon: 'error',
                iconColor: '#f87171',
                title: @json(session('error'))
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                ...baseToastConfig,
                icon: 'warning',
                iconColor: '#fbbf24',
                title: @json(session('warning'))
            });
        @endif

        @if (session('info'))
            Swal.fire({
                ...baseToastConfig,
                icon: 'info',
                iconColor: '#6ee7b7',
                title: @json(session('info'))
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                ...baseToastConfig,
                icon: 'error',
                iconColor: '#f87171',
                title: 'Validation Failed',
                html: `
                    <div class="toast-error-stack">
                        @foreach ($errors->all() as $error)
                            <div class="toast-error-item">
                                <i class="bi bi-exclamation-circle toast-error-icon" aria-hidden="true"></i>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                `,
                timer: 6000
            });
        @endif
    });
</script>

<style>
    .toast-popup-card {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
        max-width: 370px !important;
        background-color: var(--footer-surface-dark, #0e241b) !important;
        border: 1px solid var(--footer-border-dark, #1f4737) !important;
        border-left: none !important;
        border-right: none !important;
        align-items: center !important;
        box-shadow: 0 14px 32px rgba(14, 36, 27, 0.28) !important;
    }

    .toast-title-text {
        font-size: 0.82rem !important;
        line-height: 1.35 !important;
        color: #f4f8f6 !important;
        letter-spacing: -0.01em;
    }

    .toast-body-copy {
        text-align: left !important;
    }

    .toast-error-stack {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-top: 4px;
    }

    .toast-error-item {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        color: #c3d6cd !important;
        font-size: 0.76rem !important;
        line-height: 1.4;
        border-left: none !important;
        border-right: none !important;
    }

    .toast-error-icon {
        font-size: 0.78rem;
        line-height: 1.4;
        color: #f87171;
        flex-shrink: 0;
    }

    .toast-progress-fill,
    .swal2-timer-progress-bar {
        background: rgba(29, 100, 70, 0.75) !important;
        height: 3px !important;
    }
</style>