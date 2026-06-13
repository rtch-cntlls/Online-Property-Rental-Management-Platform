<script>
    document.addEventListener('DOMContentLoaded', function() {
        const baseConfig = {
            confirmButtonText: 'Continue',
            confirmButtonColor: '#0f172a',
            customClass: {
                popup: 'swal-modal-card',
                confirmButton: 'swal-modal-submit'
            },
            showClass: {
                popup: 'animate__animated animate__fadeIn animate__faster'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut animate__faster'
            }
        };

        @if (session('success'))
            Swal.fire({
                ...baseConfig,
                icon: 'success',
                iconColor: '#10b981',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonText: 'Continue'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                ...baseConfig,
                icon: 'error',
                iconColor: '#ef4444',
                title: 'Something went wrong',
                text: "{{ session('error') }}",
                confirmButtonText: 'Dismiss'
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                ...baseConfig,
                icon: 'error',
                iconColor: '#ef4444',
                title: 'Review missing information',
                html: `
                    <div class="swal-error-container">
                        @foreach ($errors->all() as $error)
                            <div class="swal-error-item">
                                <i class="bi bi-exclamation-circle-fill me-2"></i>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                `,
                confirmButtonText: 'Got it'
            });
        @endif
    });
</script>

<style>
    .swal-modal-card {
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
        border-radius: 20px !important;
        padding: 2.25rem 1.75rem !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.05), 0 8px 10px -6px rgb(0 0 0 / 0.05) !important;

        .swal2-title {
            color: #0f172a !important;
            font-size: 1.35rem !important;
            font-weight: 700 !important;
            letter-spacing: -0.025em;
            padding-top: 0.5rem;
        }

        .swal2-html-container {
            color: #64748b !important;
            font-size: 0.95rem !important;
            line-height: 1.6;
            margin: 0.75rem 0 0 0 !important;
        }
    }

    .swal-error-container {
        text-align: left !important;
        margin-top: 1.25rem;
        background-color: #fef2f2;
        border: 1px solid #fee2e2;
        border-radius: 12px;
        padding: 1rem 1.25rem;
    }

    .swal-error-item {
        color: #991b1b !important;
        font-size: 0.85rem !important;
        line-height: 1.5;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;

        i {
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        
        &:last-child {
            margin-bottom: 0;
        }
    }

    .swal-modal-submit {
        font-weight: 600 !important;
        font-size: 0.9rem !important;
        border-radius: 10px !important;
        padding: 0.7rem 2rem !important;
        transition: all 0.2s ease-in-out !important;

        &:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1) !important;
        }

        &:focus {
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.15) !important;
        }
    }
</style>