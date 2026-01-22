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

    <title>Təşkilatı Redaktə Et</title>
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
<!-- Sidebar -->
@include('layouts.aside')

<!-- Main Content -->
<main class="main-content">
    <!-- Form Header -->
    <div class="form-header">
        <button class="back-button" onclick="window.location.href='{{ route('organizations.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">REDAKTƏ ET: TƏŞKİLAT</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('organizations.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="organizationEditForm">
                <span class="btn-loading-spinner" style="display: none;"></span>
                <span class="btn-text">Yadda saxla</span>
            </button>
        </div>
    </div>

    <!-- Form Content -->
    <div class="form-content">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Xəta!</strong> Formanı doldurun və yenidən cəhd edin.
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form id="organizationEditForm" method="POST" action="{{ route('organizations.update', $organization->id) }}">
            @csrf
            @method('PUT')

            <div class="detail-container">
                <!-- Təşkilat Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">TƏŞKİLAT MƏLUMATLARI</h3>
                    </div>

                    <div class="section-content">
                        <div class="row">
                            <!-- Sol kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- Təşkilat adı -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> TƏŞKİLAT ADI:
                                    </label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           class="form-control main-form-field"
                                           value="{{ old('name', $organization->name) }}"
                                           required>
                                    @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Ünvan -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> ÜNVAN:
                                    </label>
                                    <textarea id="address"
                                              name="address"
                                              class="form-control main-form-field"
                                              rows="3"
                                              required>{{ old('address', $organization->address) }}</textarea>
                                    @error('address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Latitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        ENLİK (LATITUDE):
                                    </label>
                                    <input type="number"
                                           id="latitude"
                                           name="latitude"
                                           class="form-control main-form-field"
                                           step="0.0000001"
                                           min="-90"
                                           max="90"
                                           value="{{ old('latitude', $organization->latitude) }}"
                                           placeholder="40.4093">
                                    @error('latitude')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Longitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        UZUNLUQ (LONGITUDE):
                                    </label>
                                    <input type="number"
                                           id="longitude"
                                           name="longitude"
                                           class="form-control main-form-field"
                                           step="0.0000001"
                                           min="-180"
                                           max="180"
                                           value="{{ old('longitude', $organization->longitude) }}"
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
                                        <span class="required-star">*</span> ƏLAQƏ ŞƏXSİNİN TAM ADI:
                                    </label>
                                    <input type="text"
                                           id="contact_full_name"
                                           name="contact_full_name"
                                           class="form-control main-form-field"
                                           value="{{ old('contact_full_name', $organization->contact_full_name) }}"
                                           required>
                                    @error('contact_full_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Vəzifə -->
                                <div class="form-group">
                                    <label class="form-label">
                                        VƏZİFƏ:
                                    </label>
                                    <input type="text"
                                           id="contact_position"
                                           name="contact_position"
                                           class="form-control main-form-field"
                                           value="{{ old('contact_position', $organization->contact_position) }}"
                                           placeholder="Direktor">
                                    @error('contact_position')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Telefon -->
                                <div class="form-group">
                                    <label class="form-label">
                                        TELEFON:
                                    </label>
                                    <input type="text"
                                           id="contact_phone"
                                           name="contact_phone"
                                           class="form-control main-form-field"
                                           value="{{ old('contact_phone', $organization->contact_phone) }}"
                                           placeholder="+994501234567">
                                    @error('contact_phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label class="form-label">
                                        EMAIL:
                                    </label>
                                    <input type="email"
                                           id="contact_email"
                                           name="contact_email"
                                           class="form-control main-form-field"
                                           value="{{ old('contact_email', $organization->contact_email) }}"
                                           placeholder="info@organization.az">
                                    @error('contact_email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> STATUS:
                                    </label>
                                    <select id="status"
                                            name="status"
                                            class="form-select main-form-field"
                                            required>
                                        <option value="1" {{ old('status', $organization->status) == 1 ? 'selected' : '' }}>Aktiv</option>
                                        <option value="0" {{ old('status', $organization->status) == 0 ? 'selected' : '' }}>Deaktiv</option>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
<script>
    $(document).ready(function() {
        // Form submit animation
        $('#organizationEditForm').on('submit', function() {
            $('.btn-save .btn-loading-spinner').show();
            $('.btn-save .btn-text').text('Yüklənir...');
            $('.btn-save').prop('disabled', true);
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
        $('#latitude').on('input', function() {
            const value = parseFloat($(this).val());
            if (value && (value < -90 || value > 90)) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Longitude validation
        $('#longitude').on('input', function() {
            const value = parseFloat($(this).val());
            if (value && (value < -180 || value > 180)) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
    });
</script>

</body>
</html>
