<!DOCTYPE html>
<html lang="az">
<head>
    <style>
        body {transition: opacity ease-in 0.2s; }
        body[unresolved] {opacity: 0; display: block; overflow: hidden; position: relative; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://test-reis.etsn.az/Ministry_of_Ecology_and_Natural_Resources__Azerbaijan__logo.svg-removebg-preview.png">

    <title>Yeni İstifadəçi</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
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
        .input-with-icon.active .input-group-icon {
            color: #2196F3;
        }
        .material-icons.sort-icon{
            font-size: 12px;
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
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.aside')

<!-- Main Content -->
<main class="main-content">
    <!-- Form Header -->
    <div class="form-header">
        <button class="back-button" onclick="window.location.href='{{ route('utilizers.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">ƏLAVƏ ET: İSTİFADƏÇİ</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('utilizers.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="utilizerCreateForm">
                <span class="btn-loading-spinner" style="display: none;"></span>
                <span class="btn-text">Təsdiq et</span>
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

        <form id="utilizerCreateForm" method="POST" action="{{ route('utilizers.store') }}">
            @csrf
            <div class="detail-container">
                <!-- Əsas Məlumatlar Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">ƏSAS MƏLUMATLAR</h3>
                    </div>

                    <div class="section-content">
                        <div class="row">
                            <!-- Sol kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- Ad -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> AD :
                                    </label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           class="form-control main-form-field @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}"
                                           placeholder="İstifadəçi adı"
                                           required>
                                    @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Ünvan -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> ÜNVAN :
                                    </label>
                                    <textarea id="address"
                                              name="address"
                                              class="form-control main-form-field @error('address') is-invalid @enderror"
                                              rows="3"
                                              placeholder="Ünvan daxil edin"
                                              required>{{ old('address') }}</textarea>
                                    @error('address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Latitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        LATİTUDE :
                                    </label>
                                    <input type="number"
                                           id="latitude"
                                           name="latitude"
                                           class="form-control main-form-field @error('latitude') is-invalid @enderror"
                                           value="{{ old('latitude') }}"
                                           step="0.0000001"
                                           min="-90"
                                           max="90"
                                           placeholder="40.4093">
                                    @error('latitude')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Longitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        LONGİTUDE :
                                    </label>
                                    <input type="number"
                                           id="longitude"
                                           name="longitude"
                                           class="form-control main-form-field @error('longitude') is-invalid @enderror"
                                           value="{{ old('longitude') }}"
                                           step="0.0000001"
                                           min="-180"
                                           max="180"
                                           placeholder="49.8671">
                                    @error('longitude')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sağ kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- Əlaqə şəxsinin tam adı -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> ƏLAQƏ ŞƏXSİNİN TAM ADI :
                                    </label>
                                    <input type="text"
                                           id="contact_full_name"
                                           name="contact_full_name"
                                           class="form-control main-form-field @error('contact_full_name') is-invalid @enderror"
                                           value="{{ old('contact_full_name') }}"
                                           placeholder="Ad Soyad"
                                           required>
                                    @error('contact_full_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Vəzifə -->
                                <div class="form-group">
                                    <label class="form-label">
                                        VƏZİFƏ :
                                    </label>
                                    <input type="text"
                                           id="contact_position"
                                           name="contact_position"
                                           class="form-control main-form-field @error('contact_position') is-invalid @enderror"
                                           value="{{ old('contact_position') }}"
                                           placeholder="Məsul şəxs">
                                    @error('contact_position')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Telefon -->
                                <div class="form-group">
                                    <label class="form-label">
                                        TELEFON :
                                    </label>
                                    <input type="text"
                                           id="contact_phone"
                                           name="contact_phone"
                                           class="form-control main-form-field @error('contact_phone') is-invalid @enderror"
                                           value="{{ old('contact_phone') }}"
                                           placeholder="+994501234567">
                                    @error('contact_phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label class="form-label">
                                        EMAİL :
                                    </label>
                                    <input type="email"
                                           id="contact_email"
                                           name="contact_email"
                                           class="form-control main-form-field @error('contact_email') is-invalid @enderror"
                                           value="{{ old('contact_email') }}"
                                           placeholder="ornek@mail.com">
                                    @error('contact_email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> STATUS :
                                    </label>
                                    <select id="status"
                                            name="status"
                                            class="form-select main-form-field @error('status') is-invalid @enderror"
                                            required>
                                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktiv</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Deaktiv</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
    $(document).ready(function() {
        // Form submit işləmə prosesi
        $('#utilizerCreateForm').on('submit', function(e) {
            const submitBtn = $('.btn-save');
            const btnText = submitBtn.find('.btn-text');
            const btnSpinner = submitBtn.find('.btn-loading-spinner');

            // Loading state
            submitBtn.prop('disabled', true);
            btnText.text('Yüklənir...');
            btnSpinner.show();
        });

        // Telefon nömrəsi formatı
        $('#contact_phone').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            if (value.startsWith('994')) {
                value = '+' + value;
            } else if (value.startsWith('0')) {
                value = '+994' + value.substring(1);
            }
            $(this).val(value);
        });

        // Real-time validation
        $('input[required], textarea[required], select[required]').on('blur', function() {
            if ($(this).val().trim() === '') {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        });

        // Email validation
        $('#contact_email').on('blur', function() {
            const email = $(this).val();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email && !emailRegex.test(email)) {
                $(this).addClass('is-invalid');
            } else if (email) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        });

        // Latitude validation
        $('#latitude').on('blur', function() {
            const lat = parseFloat($(this).val());
            if ($(this).val() && (lat < -90 || lat > 90)) {
                $(this).addClass('is-invalid');
                Swal.fire({
                    icon: 'warning',
                    title: 'Səhv dəyər',
                    text: 'Latitude -90 ilə 90 arasında olmalıdır',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else if ($(this).val()) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        });

        // Longitude validation
        $('#longitude').on('blur', function() {
            const lng = parseFloat($(this).val());
            if ($(this).val() && (lng < -180 || lng > 180)) {
                $(this).addClass('is-invalid');
                Swal.fire({
                    icon: 'warning',
                    title: 'Səhv dəyər',
                    text: 'Longitude -180 ilə 180 arasında olmalıdır',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else if ($(this).val()) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        });

        // Alert auto-dismiss
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>

</body>
</html>
