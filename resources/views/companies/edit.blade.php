<!DOCTYPE html>
<html lang="az">
<head>
    <style>
        body {
            transition: opacity ease-in 0.2s;
        }
        body[unresolved] {
            opacity: 0;
            display: block;
            overflow: hidden;
            position: relative;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>Şirkəti Redaktə Et</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create-detail.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
    <style>
        .is-invalid {
            border-color: #dc3545 !important;
            padding-right: calc(1.5em + 0.75rem);
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #dc3545;
        }
        .invalid-feedback.d-block {
            display: block !important;
        }
        .is-valid {
            border-color: #28a745 !important;
        }
        .required-star {
            color: #dc3545;
            margin-right: 4px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }
        .nested-submenu-section {
            margin-left: 0;
            border-left: 2px solid #e0e0e0;
        }
        .nested-submenu-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            padding-left: 30px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: #666;
            transition: all 0.2s ease;
            margin: 0;
        }
        .nested-submenu-title:hover {
            background-color: #f5f5f5;
            color: #333;
        }
        .nested-submenu-title i.material-icons:first-child {
            font-size: 18px;
            margin-right: 8px;
            transition: transform 0.2s ease;
        }
        .nested-items {
            background-color: #fafafa;
        }
        .nested-items .submenu-item {
            padding-left: 50px;
            font-size: 13px;
            color: #777;
        }
        .nested-items .submenu-item:hover {
            background-color: #f0f0f0;
            color: #333;
        }
        .nested-submenu-title.open i.material-icons:first-child {
            transform: rotate(90deg);
        }
        .status-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 8px;
            margin-top: 10px;
        }
        .status-checkbox input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        .status-checkbox label {
            margin: 0;
            cursor: pointer;
            user-select: none;
        }
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .info-box strong {
            color: #1976d2;
        }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<!-- Main Content -->
<main class="main-content">
    <!-- Form Header -->
    <div class="form-header">
        <button class="back-button" onclick="window.location.href='{{ route('companies.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">REDAKTƏ ET: ŞİRKƏT</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="confirmCancel()">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="companyEditForm">
                <span class="btn-loading-spinner" style="display: none;"></span>
                <span class="btn-text">Yadda saxla</span>
            </button>
        </div>
    </div>

    <!-- Form Content -->
    <div class="form-content">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Xəta!</strong> Formanı düzgün doldurun və yenidən cəhd edin.
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form id="companyEditForm" method="POST" action="{{ route('companies.update', $company->id) }}">
            @csrf
            @method('PUT')

            <div class="detail-container">
                <!-- Company Information Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">ŞİRKƏT MƏLUMATLARI</h3>
                    </div>

                    <div class="section-content">
                        <div class="row">
                            <!-- VÖEN -->
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span>VÖEN:
                                    </label>
                                    <input type="text"
                                           id="voen"
                                           name="voen"
                                           class="form-control main-form-field @error('voen') is-invalid @enderror"
                                           value="{{ old('voen', $company->voen) }}"
                                           maxlength="10"
                                           pattern="[0-9]{10}"
                                           placeholder="1234567890"
                                           required>
                                    <small class="form-text text-muted">10 rəqəmdən ibarət VÖEN daxil edin</small>
                                    @error('voen')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label class="form-label">Status:</label>
                                    <div class="status-checkbox">
                                        <input type="checkbox"
                                               id="status"
                                               name="status"
                                               value="1"
                                            {{ old('status', $company->status) ? 'checked' : '' }}>
                                        <label for="status">Şirkət aktiv statusdadır</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        @if($company->users->count() > 0 || $company->cars->count() > 0)
                                            ⚠️ Bu şirkətə bağlı {{ $company->users->count() }} əməkdaş və {{ $company->cars->count() }} avtomobil var
                                        @else
                                            Aktiv şirkətlər sistemdə istifadə edilə bilər
                                        @endif
                                    </small>
                                </div>
                            </div>

                            <!-- Hüquqi Ad -->
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span>HÜQUQİ AD:
                                    </label>
                                    <input type="text"
                                           id="legalName"
                                           name="legal_name"
                                           class="form-control main-form-field @error('legal_name') is-invalid @enderror"
                                           value="{{ old('legal_name', $company->legal_name) }}"
                                           maxlength="255"
                                           placeholder="Şirkətin tam hüquqi adı"
                                           required>
                                    @error('legal_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Metadata -->
                                <div class="form-group">
                                    <label class="form-label">Yaradılma tarixi:</label>
                                    <input type="text"
                                           class="form-control main-form-field"
                                           value="{{ $company->created_at->format('d.m.Y H:i') }}"
                                           readonly
                                           style="background-color: #f5f5f5;">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Son yenilənmə:</label>
                                    <input type="text"
                                           class="form-control main-form-field"
                                           value="{{ $company->updated_at->format('d.m.Y H:i') }}"
                                           readonly
                                           style="background-color: #f5f5f5;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Alert -->
                @if($company->users->count() > 0 || $company->cars->count() > 0)
                    <div class="form-section mt-4">
                        <div class="section-content">
                            <div class="alert alert-warning" role="alert">
                                <i class="material-icons" style="vertical-align: middle; margin-right: 8px;">warning</i>
                                <strong>Diqqət:</strong> Bu şirkətə bağlı
                                <strong>{{ $company->users->count() }} əməkdaş</strong> və
                                <strong>{{ $company->cars->count() }} avtomobil</strong> mövcuddur.
                                Şirkəti silmək üçün əvvəlcə bunları başqa şirkətə köçürün və ya silin.
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </form>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset("js/script.js") }}"></script>

<script>
    $(document).ready(function() {
        // VÖEN input - yalnız rəqəmlərə icazə ver
        $('#voen').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');

            // Real-time validation
            if (this.value.length === 10) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else if (this.value.length > 0) {
                $(this).removeClass('is-valid').addClass('is-invalid');
            } else {
                $(this).removeClass('is-valid is-invalid');
            }
        });

        // Form submit
        $('#companyEditForm').on('submit', function(e) {
            e.preventDefault();

            const submitBtn = $('.btn-save');
            const btnText = submitBtn.find('.btn-text');
            const btnSpinner = submitBtn.find('.btn-loading-spinner');

            // Validation
            let isValid = true;
            const voen = $('#voen').val();
            const legalName = $('#legalName').val();

            if (voen.length !== 10) {
                $('#voen').addClass('is-invalid');
                isValid = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Xəta',
                    text: 'VÖEN 10 rəqəmdən ibarət olmalıdır'
                });
                return;
            }

            if (legalName.trim() === '') {
                $('#legalName').addClass('is-invalid');
                isValid = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Xəta',
                    text: 'Hüquqi ad daxil edilməlidir'
                });
                return;
            }

            if (!isValid) return;

            // Show loading
            submitBtn.prop('disabled', true);
            btnText.text('Yadda saxlanılır...');
            btnSpinner.show();

            // Submit form
            this.submit();
        });

        // Real-time validation for legal name
        $('#legalName').on('input', function() {
            if (this.value.trim().length > 0) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        });

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 7000);
    });

    // Cancel button confirmation
    function confirmCancel() {
        Swal.fire({
            title: 'Əminsiniz?',
            text: 'Edilmiş dəyişikliklər yadda saxlanmayacaq',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Bəli, çıx',
            cancelButtonText: 'Xeyr',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '{{ route("companies.index") }}';
            }
        });
    }

    // Submenu toggle function
    function toggleSubmenu(element) {
        const submenuItems = element.nextElementSibling;
        const arrow = element.querySelector('.submenu-arrow');
        const chevron = element.querySelector('i.material-icons:first-child');

        if (submenuItems.style.display === 'none' || submenuItems.style.display === '') {
            submenuItems.style.display = 'block';
            arrow.textContent = 'expand_less';
            if (chevron && chevron.textContent === 'chevron_right') {
                element.classList.add('open');
            }
        } else {
            submenuItems.style.display = 'none';
            arrow.textContent = 'expand_more';
            if (chevron && chevron.textContent === 'chevron_right') {
                element.classList.remove('open');
            }
        }
    }
</script>

</body>
</html>
