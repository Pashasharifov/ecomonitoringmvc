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

    <title>Sifarişi Redaktə Et</title>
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
        .waste-type-item {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
            position: relative;
        }
        .waste-type-item .remove-waste-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .waste-type-item .remove-waste-btn:hover {
            background: #c82333;
            transform: scale(1.1);
        }
        .add-waste-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .add-waste-btn:hover {
            background: #218838;
        }
        .special-case-section {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
        }
        .special-case-section.show {
            display: block;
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
        <button class="back-button" onclick="window.location.href='{{ route('orders.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">REDAKTƏ ET: SİFARİŞ #{{ $order->id }}</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('orders.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="orderEditForm">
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

        <form id="orderEditForm" method="POST" action="{{ route('orders.update', $order->id) }}">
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
                            <!-- Təşkilat -->
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> TƏŞKİLAT :
                                    </label>
                                    <select id="organization_id"
                                            name="organization_id"
                                            class="form-select main-form-field select2 @error('organization_id') is-invalid @enderror"
                                            required>
                                        <option value="">Seçin...</option>
                                        @foreach($organizations as $organization)
                                            <option value="{{ $organization->id }}"
                                                {{ old('organization_id', $order->organization_id) == $organization->id ? 'selected' : '' }}>
                                                {{ $organization->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('organization_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Utilizator -->
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> UTİLİZATOR :
                                    </label>
                                    <select id="utilizer_id"
                                            name="utilizer_id"
                                            class="form-select main-form-field select2 @error('utilizer_id') is-invalid @enderror"
                                            required>
                                        <option value="">Seçin...</option>
                                        @foreach($utilizers as $utilizer)
                                            <option value="{{ $utilizer->id }}"
                                                {{ old('utilizer_id', $order->utilizer_id) == $utilizer->id ? 'selected' : '' }}>
                                                {{ $utilizer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('utilizer_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Maşın -->
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <span class="required-star">*</span> MAŞIN :
                                    </label>
                                    <select id="car_id"
                                            name="car_id"
                                            class="form-select main-form-field select2 @error('car_id') is-invalid @enderror"
                                            required>
                                        <option value="">Seçin...</option>
                                        @foreach($cars as $car)
                                            <option value="{{ $car->id }}"
                                                {{ old('car_id', $order->car_id) == $car->id ? 'selected' : '' }}>
                                                {{ $car->plate_number }} - {{ $car->model }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('car_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tullantı Növləri Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">TULLANTI NÖVLƏRİ</h3>
                        <button type="button" class="add-waste-btn" onclick="addWasteType()">
                            <i class="material-icons">add</i>
                            Tullantı növü əlavə et
                        </button>
                    </div>

                    <div class="section-content">
                        <div id="wasteTypesContainer">
                            @foreach($order->wasteTypes as $index => $wasteType)
                                <div class="waste-type-item">
                                    <button type="button" class="remove-waste-btn" onclick="removeWasteType(this)">
                                        <i class="material-icons">close</i>
                                    </button>
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <span class="required-star">*</span> TULLANTI NÖVÜ :
                                                </label>
                                                <select name="waste_types[{{ $index }}][id]" class="form-select main-form-field select2-waste" required>
                                                    <option value="">Seçin...</option>
                                                    @foreach($wasteTypes as $wType)
                                                        <option value="{{ $wType->id }}" {{ $wasteType->id == $wType->id ? 'selected' : '' }}>
                                                            {{ $wType->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <span class="required-star">*</span> MİQDAR :
                                                </label>
                                                <input type="number"
                                                       name="waste_types[{{ $index }}][quantity]"
                                                       class="form-control main-form-field"
                                                       placeholder="Miqdar"
                                                       step="0.01"
                                                       min="0"
                                                       value="{{ old('waste_types.'.$index.'.quantity', $wasteType->pivot->quantity) }}"
                                                       required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <span class="required-star">*</span> ÖLÇÜ VAHİDİ :
                                                </label>
                                                <select name="waste_types[{{ $index }}][unit]" class="form-select main-form-field" required>
                                                    <option value="">Seçin...</option>
                                                    <option value="kg" {{ old('waste_types.'.$index.'.unit', $wasteType->pivot->unit) == 'kg' ? 'selected' : '' }}>Kiloqram (kg)</option>
                                                    <option value="ton" {{ old('waste_types.'.$index.'.unit', $wasteType->pivot->unit) == 'ton' ? 'selected' : '' }}>Ton</option>
                                                    <option value="litr" {{ old('waste_types.'.$index.'.unit', $wasteType->pivot->unit) == 'litr' ? 'selected' : '' }}>Litr</option>
                                                    <option value="m3" {{ old('waste_types.'.$index.'.unit', $wasteType->pivot->unit) == 'm3' ? 'selected' : '' }}>Kubmetr (m³)</option>
                                                    <option value="ədəd" {{ old('waste_types.'.$index.'.unit', $wasteType->pivot->unit) == 'ədəd' ? 'selected' : '' }}>Ədəd</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Xüsusi Hal Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">XÜSUSİ HAL</h3>
                    </div>

                    <div class="section-content">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           role="switch"
                                           id="special_case"
                                           name="special_case"
                                           value="1"
                                        {{ old('special_case', $order->special_case) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="special_case">
                                        Xüsusi hal sifarişidir
                                    </label>
                                </div>

                                <div class="special-case-section {{ old('special_case', $order->special_case) ? 'show' : '' }}" id="specialCaseSection">
                                    <div class="row">
                                        <!-- Xüsusi Hal Tarixi -->
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    XÜSUSİ HAL TARİXİ :
                                                </label>
                                                <input type="datetime-local"
                                                       id="special_case_date"
                                                       name="special_case_date"
                                                       class="form-control main-form-field @error('special_case_date') is-invalid @enderror"
                                                       value="{{ old('special_case_date', $order->special_case_date ? \Carbon\Carbon::parse($order->special_case_date)->format('Y-m-d\TH:i') : '') }}">
                                                @error('special_case_date')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Xüsusi Hal Növü -->
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    XÜSUSİ HAL NÖVÜ :
                                                </label>
                                                <input type="text"
                                                       id="special_case_type"
                                                       name="special_case_type"
                                                       class="form-control main-form-field @error('special_case_type') is-invalid @enderror"
                                                       placeholder="Xüsusi hal növü"
                                                       value="{{ old('special_case_type', $order->special_case_type) }}">
                                                @error('special_case_type')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Xüsusi Hal Qeydi -->
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    XÜSUSİ HAL QEYDİ :
                                                </label>
                                                <input type="text"
                                                       id="special_case_note"
                                                       name="special_case_note"
                                                       class="form-control main-form-field @error('special_case_note') is-invalid @enderror"
                                                       placeholder="Xüsusi hal qeydi"
                                                       value="{{ old('special_case_note', $order->special_case_note) }}">
                                                @error('special_case_note')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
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

<!-- Waste Type Template (gizli) -->
<template id="wasteTypeTemplate">
    <div class="waste-type-item">
        <button type="button" class="remove-waste-btn" onclick="removeWasteType(this)">
            <i class="material-icons">close</i>
        </button>
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label class="form-label">
                        <span class="required-star">*</span> TULLANTI NÖVÜ :
                    </label>
                    <select name="waste_types[INDEX][id]" class="form-select main-form-field select2-waste" required>
                        <option value="">Seçin...</option>
                        @foreach($wasteTypes as $wasteType)
                            <option value="{{ $wasteType->id }}">{{ $wasteType->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label class="form-label">
                        <span class="required-star">*</span> MİQDAR :
                    </label>
                    <input type="number"
                           name="waste_types[INDEX][quantity]"
                           class="form-control main-form-field"
                           placeholder="Miqdar"
                           step="0.01"
                           min="0"
                           required>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="form-group">
                    <label class="form-label">
                        <span class="required-star">*</span> ÖLÇÜ VAHİDİ :
                    </label>
                    <select name="waste_types[INDEX][unit]" class="form-select main-form-field" required>
                        <option value="">Seçin...</option>
                        <option value="kg">Kiloqram (kg)</option>
                        <option value="ton">Ton</option>
                        <option value="litr">Litr</option>
                        <option value="m3">Kubmetr (m³)</option>
                        <option value="ədəd">Ədəd</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</template>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
    let wasteTypeIndex = {{ $order->wasteTypes->count() }};

    $(document).ready(function() {
        // Select2 initialize
        $('.select2').select2({
            placeholder: 'Seçin...',
            allowClear: true
        });

        // Existing waste types üçün select2
        $('.select2-waste').select2({
            placeholder: 'Seçin...',
            allowClear: true
        });

        // Special case toggle
        $('#special_case').on('change', function() {
            if ($(this).is(':checked')) {
                $('#specialCaseSection').addClass('show');
            } else {
                $('#specialCaseSection').removeClass('show');
                $('#special_case_date').val('');
                $('#special_case_type').val('');
                $('#special_case_note').val('');
            }
        });

        // Form submit işləmə prosesi
        $('#orderEditForm').on('submit', function(e) {
            const submitBtn = $('.btn-save');
            const btnText = submitBtn.find('.btn-text');
            const btnSpinner = submitBtn.find('.btn-loading-spinner');

            // Loading state
            submitBtn.prop('disabled', true);
            btnText.text('Yüklənir...');
            btnSpinner.show();
        });

        // Real-time validation
        $('input[required], textarea[required], select[required]').on('blur', function() {
            if ($(this).val() === '' || $(this).val() === null) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        });

        // Alert auto-dismiss
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });

    // Waste type əlavə et
    function addWasteType() {
        const template = document.getElementById('wasteTypeTemplate');
        const clone = template.content.cloneNode(true);
        const container = document.getElementById('wasteTypesContainer');

        // INDEX-i əvəz et
        const html = clone.querySelector('.waste-type-item').outerHTML.replace(/INDEX/g, wasteTypeIndex);
        container.insertAdjacentHTML('beforeend', html);

        // Yeni əlavə edilən select2-ni initialize et
        $(`select[name="waste_types[${wasteTypeIndex}][id]"]`).select2({
            placeholder: 'Seçin...',
            allowClear: true
        });

        wasteTypeIndex++;
    }

    // Waste type sil
    function removeWasteType(button) {
        const wasteTypesCount = document.querySelectorAll('.waste-type-item').length;

        if (wasteTypesCount <= 1) {
            Swal.fire({
                icon: 'warning',
                title: 'Xəbərdarlıq',
                text: 'Ən azı bir tullantı növü olmalıdır!',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }

        Swal.fire({
            title: 'Əminsiniz?',
            text: "Bu tullantı növünü silmək istəyirsiniz?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Bəli, sil!',
            cancelButtonText: 'Xeyr'
        }).then((result) => {
            if (result.isConfirmed) {
                $(button).closest('.waste-type-item').fadeOut(300, function() {
                    $(this).remove();
                });
            }
        });
    }
</script>

</body>
</html>
