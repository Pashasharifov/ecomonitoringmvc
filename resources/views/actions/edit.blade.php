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

    <title>Hərəkəti Redaktə Et</title>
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

        .location-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        .location-btn:hover {
            background: #1976D2;
        }
        .location-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .location-info {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #4CAF50;
            font-size: 13px;
            margin-left: 10px;
        }
        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #e3f2fd;
            border-radius: 4px;
            font-size: 13px;
            color: #1976d2;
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
        <button class="back-button" onclick="window.location.href='{{ route('actions.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">REDAKTƏ ET: HƏRƏKƏT</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('actions.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="actionEditForm">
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

        <form id="actionEditForm" method="POST" action="{{ route('actions.update', $action->id) }}">
            @csrf
            @method('PUT')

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
                                <!-- Avtomobil -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> AVTOMOBİL :
                                    </label>
                                    <select id="car_id"
                                            name="car_id"
                                            class="form-select main-form-field select2 @error('car_id') is-invalid @enderror"
                                            required>
                                        <option value="">Avtomobil seçin</option>
                                        @foreach($cars as $car)
                                            <option value="{{ $car->id }}"
                                                {{ old('car_id', $action->car_id) == $car->id ? 'selected' : '' }}>
                                                {{ $car->name }} - {{ $car->plate_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('car_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Başlama tarixi -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> BAŞLAMA TARİXİ VƏ SAATI :
                                    </label>
                                    <input type="datetime-local"
                                           id="start_datetime"
                                           name="start_datetime"
                                           class="form-control main-form-field @error('start_datetime') is-invalid @enderror"
                                           value="{{ old('start_datetime', $action->start_datetime->format('Y-m-d\TH:i')) }}"
                                           required>
                                    @error('start_datetime')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Başlama Latitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        BAŞLAMA LATİTUDE :
                                    </label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number"
                                               id="start_latitude"
                                               name="start_latitude"
                                               class="form-control main-form-field @error('start_latitude') is-invalid @enderror"
                                               value="{{ old('start_latitude', $action->start_latitude) }}"
                                               step="0.00000001"
                                               min="-90"
                                               max="90"
                                               placeholder="40.4093">
                                        <button type="button" class="location-btn" onclick="getStartLocation()">
                                            <i class="material-icons" style="font-size: 18px;">my_location</i>
                                            Yenilə
                                        </button>
                                    </div>
                                    @if($action->start_latitude)
                                        <span class="location-info">
                                            <i class="material-icons" style="font-size: 16px;">check_circle</i>
                                            Mövcud koordinat: {{ $action->start_latitude }}
                                        </span>
                                    @endif
                                    @error('start_latitude')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Başlama Longitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        BAŞLAMA LONGİTUDE :
                                    </label>
                                    <input type="number"
                                           id="start_longitude"
                                           name="start_longitude"
                                           class="form-control main-form-field @error('start_longitude') is-invalid @enderror"
                                           value="{{ old('start_longitude', $action->start_longitude) }}"
                                           step="0.00000001"
                                           min="-180"
                                           max="180"
                                           placeholder="49.8671">
                                    @if($action->start_longitude)
                                        <span class="location-info">
                                            <i class="material-icons" style="font-size: 16px;">check_circle</i>
                                            Mövcud koordinat: {{ $action->start_longitude }}
                                        </span>
                                    @endif
                                    @error('start_longitude')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sağ kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- Bitmə tarixi -->
                                <div class="form-group">
                                    <label class="form-label">
                                        BİTMƏ TARİXİ VƏ SAATI :
                                    </label>
                                    <input type="datetime-local"
                                           id="end_datetime"
                                           name="end_datetime"
                                           class="form-control main-form-field @error('end_datetime') is-invalid @enderror"
                                           value="{{ old('end_datetime', $action->end_datetime ? $action->end_datetime->format('Y-m-d\TH:i') : '') }}">
                                    <small class="text-muted">Boş buraxsanız, hərəkət davam edən kimi qalacaq</small>
                                    @error('end_datetime')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Bitmə Latitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        BİTMƏ LATİTUDE :
                                    </label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number"
                                               id="end_latitude"
                                               name="end_latitude"
                                               class="form-control main-form-field @error('end_latitude') is-invalid @enderror"
                                               value="{{ old('end_latitude', $action->end_latitude) }}"
                                               step="0.00000001"
                                               min="-90"
                                               max="90"
                                               placeholder="40.4093">
                                        <button type="button" class="location-btn" onclick="getEndLocation()">
                                            <i class="material-icons" style="font-size: 18px;">my_location</i>
                                            Yenilə
                                        </button>
                                    </div>
                                    @if($action->end_latitude)
                                        <span class="location-info">
                                            <i class="material-icons" style="font-size: 16px;">check_circle</i>
                                            Mövcud koordinat: {{ $action->end_latitude }}
                                        </span>
                                    @endif
                                    @error('end_latitude')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Bitmə Longitude -->
                                <div class="form-group">
                                    <label class="form-label">
                                        BİTMƏ LONGİTUDE :
                                    </label>
                                    <input type="number"
                                           id="end_longitude"
                                           name="end_longitude"
                                           class="form-control main-form-field @error('end_longitude') is-invalid @enderror"
                                           value="{{ old('end_longitude', $action->end_longitude) }}"
                                           step="0.00000001"
                                           min="-180"
                                           max="180"
                                           placeholder="49.8671">
                                    @if($action->end_longitude)
                                        <span class="location-info">
                                            <i class="material-icons" style="font-size: 16px;">check_circle</i>
                                            Mövcud koordinat: {{ $action->end_longitude }}
                                        </span>
                                    @endif
                                    @error('end_longitude')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Əlavə məlumatlar -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6 class="mb-3"><i class="material-icons" style="vertical-align: middle;">info</i> Əlavə Məlumatlar:</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="info-badge mb-2">
                                                <i class="material-icons" style="font-size: 16px;">computer</i>
                                                <strong>IP Ünvan:</strong> {{ $action->ip_address ?? 'N/A' }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-badge mb-2">
                                                <i class="material-icons" style="font-size: 16px;">devices</i>
                                                <strong>User Agent:</strong> {{ Str::limit($action->user_agent ?? 'N/A', 50) }}
                                            </div>
                                        </div>
                                        @if($action->current_latitude && $action->current_longitude)
                                            <div class="col-md-6">
                                                <div class="info-badge mb-2">
                                                    <i class="material-icons" style="font-size: 16px;">location_on</i>
                                                    <strong>Cari Lokasiya:</strong> {{ $action->current_latitude }}, {{ $action->current_longitude }}
                                                </div>
                                            </div>
                                        @endif
                                        <div class="col-md-6">
                                            <div class="info-badge mb-2">
                                                <i class="material-icons" style="font-size: 16px;">calendar_today</i>
                                                <strong>Yaradılma:</strong> {{ $action->created_at->format('d.m.Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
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
<script src="{{ asset('js/script.js') }}"></script>

<script>
    $(document).ready(function() {
        // Select2 initialization
        $('.select2').select2({
            placeholder: 'Seçin',
            allowClear: true,
            width: '100%'
        });

        // Form submit işləmə prosesi
        $('#actionEditForm').on('submit', function(e) {
            const submitBtn = $('.btn-save');
            const btnText = submitBtn.find('.btn-text');
            const btnSpinner = submitBtn.find('.btn-loading-spinner');

            // Validation
            const carId = $('#car_id').val();
            const startDatetime = $('#start_datetime').val();

            if (!carId) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Xəbərdarlıq',
                    text: 'Zəhmət olmasa avtomobil seçin!',
                    confirmButtonText: 'Bağla'
                });
                return false;
            }

            if (!startDatetime) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Xəbərdarlıq',
                    text: 'Başlama tarixi və saatını daxil edin!',
                    confirmButtonText: 'Bağla'
                });
                return false;
            }

            // Loading state
            submitBtn.prop('disabled', true);
            btnText.text('Yüklənir...');
            btnSpinner.show();
        });

        // Get start location
        window.getStartLocation = function() {
            if (navigator.geolocation) {
                const btn = event.target.closest('.location-btn');
                btn.disabled = true;
                btn.innerHTML = '<i class="material-icons" style="font-size: 18px;">hourglass_empty</i> Yüklənir...';

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        $('#start_latitude').val(position.coords.latitude.toFixed(8));
                        $('#start_longitude').val(position.coords.longitude.toFixed(8));

                        btn.disabled = false;
                        btn.innerHTML = '<i class="material-icons" style="font-size: 18px;">my_location</i> Yenilə';

                        Swal.fire({
                            icon: 'success',
                            title: 'Uğurlu!',
                            text: 'Başlama lokasiyası yeniləndi',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    },
                    function(error) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="material-icons" style="font-size: 18px;">my_location</i> Yenilə';

                        Swal.fire({
                            icon: 'error',
                            title: 'Xəta!',
                            text: 'Lokasiya məlumatı alına bilmədi. Brauzer icazəsini yoxlayın.',
                            confirmButtonText: 'Bağla'
                        });
                    }
                );
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Dəstəklənmir',
                    text: 'Brauzeriniz geolokasiya dəstəkləmir',
                    confirmButtonText: 'Bağla'
                });
            }
        };

        // Get end location
        window.getEndLocation = function() {
            if (navigator.geolocation) {
                const btn = event.target.closest('.location-btn');
                btn.disabled = true;
                btn.innerHTML = '<i class="material-icons" style="font-size: 18px;">hourglass_empty</i> Yüklənir...';

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        $('#end_latitude').val(position.coords.latitude.toFixed(8));
                        $('#end_longitude').val(position.coords.longitude.toFixed(8));

                        btn.disabled = false;
                        btn.innerHTML = '<i class="material-icons" style="font-size: 18px;">my_location</i> Yenilə';

                        Swal.fire({
                            icon: 'success',
                            title: 'Uğurlu!',
                            text: 'Bitmə lokasiyası yeniləndi',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    },
                    function(error) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="material-icons" style="font-size: 18px;">my_location</i> Yenilə';

                        Swal.fire({
                            icon: 'error',
                            title: 'Xəta!',
                            text: 'Lokasiya məlumatı alına bilmədi. Brauzer icazəsini yoxlayın.',
                            confirmButtonText: 'Bağla'
                        });
                    }
                );
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Dəstəklənmir',
                    text: 'Brauzeriniz geolokasiya dəstəkləmir',
                    confirmButtonText: 'Bağla'
                });
            }
        };

        // Real-time validation
        $('input[required], select[required]').on('blur change', function() {
            if ($(this).val() === '' || $(this).val() === null) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        });

        // Latitude validation
        $('#start_latitude, #end_latitude').on('blur', function() {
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
        $('#start_longitude, #end_longitude').on('blur', function() {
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

        // End datetime validation
        $('#end_datetime').on('change', function() {
            const startDatetime = new Date($('#start_datetime').val());
            const endDatetime = new Date($(this).val());

            if ($(this).val() && endDatetime <= startDatetime) {
                $(this).addClass('is-invalid');
                Swal.fire({
                    icon: 'warning',
                    title: 'Səhv tarix',
                    text: 'Bitmə tarixi başlama tarixindən sonra olmalıdır',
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
            $('.alert-danger').fadeOut('slow');
        }, 5000);
    });
</script>

</body>
</html>
