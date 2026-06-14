<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toastConfig = {
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: '#0f172a',
            color: '#f8fafc',
            customClass: {
                popup: 'rounded-2 shadow-lg border border-dark border-opacity-10 p-3 toast-container-box',
                title: 'fw-medium p-0 m-0 toast-header-title',
                htmlContainer: 'p-0 m-0 mt-1 toast-text-body'
            },
            showClass: {
                popup: 'animate__animated animate__fadeInRight animate__faster'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutRight animate__faster'
            }
        };
    
        @if (session('success'))
            Swal.fire({
                ...toastConfig,
                icon: 'success',
                iconColor: '#38bdf8',
                title: "{{ session('success') }}"
            });
        @endif
    
        @if (session('error'))
            Swal.fire({
                ...toastConfig,
                icon: 'error',
                iconColor: '#f87171',
                title: "{{ session('error') }}"
            });
        @endif
    
        @if ($errors->any())
            Swal.fire({
                ...toastConfig,
                icon: 'error',
                iconColor: '#f87171',
                title: 'Validation Failed',
                html: `
                    <div class="toast-error-list">
                        @foreach ($errors->all() as $error)
                            <div class="toast-error-line">
                                <i class="bi bi-exclamation-circle me-1.5"></i>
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
        .toast-container-box {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
            max-width: 360px !important;
            align-items: center !important;
        }
    
        .toast-header-title {
            font-size: 13px !important;
            color: #f8fafc !important;
        }
    
        .toast-text-body {
            text-align: left !important;
        }
    
        .toast-error-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-top: 4px;
        }
    
        .toast-error-line {
            color: #cbd5e1 !important;
            font-size: 12px !important;
            line-height: 1.4;
            display: flex;
            align-items: flex-start;
        }
    
        .toast-error-line i {
            font-size: 12px;
            margin-top: 2px;
            color: #f87171;
            flex-shrink: 0;
        }
    
        .swal2-progress-bar {
            background: rgba(56, 189, 248, 0.25) !important;
        }
    </style>