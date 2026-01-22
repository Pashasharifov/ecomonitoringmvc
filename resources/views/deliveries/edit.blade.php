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

    <title>Çatdırılmanı Redaktə Et</title>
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
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
        }
        .waste-type-item .btn-remove {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .waste-type-item .btn-remove:hover {
            background: #c82333;
        }
        .btn-add-waste {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-add-waste:hover {
            background: #218838;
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
        #special_case_fields {
            display: none;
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
        <button class="back-button" onclick="window.location.href='{{ route('deliveries.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="form-title">REDAKTƏ ET: ÇATDIRILMA #{{ $delivery->id }}</h2>
        <div class="form-actions">
            <button class="btn-cancel" onclick="window.location.href='{{ route('deliveries.index') }}'">
                İmtina et
            </button>
            <button class="btn-save" type="submit" form="deliveryEditForm">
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

        <form id="deliveryEditForm" method="POST" action="{{ route('deliveries.update', $delivery->id) }}">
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
                                <!-- Sifariş -->
                                <div class="form-group">
                                    <label class="form-label">
                                        SİFARİŞ :
                                    </label>
                                    <select id="order_id"
                                            name="order_id"
                                            class="form-select main-form-field select2 @error('order_id') is-invalid @enderror">
                                        <option value="">Seçin</option>
                                        @foreach($orders as $order)
                                            <option value="{{ $order->id }}"
                                                {{ old('order_id', $delivery->order_id) == $order->id ? 'selected' : '' }}>
                                                Sifariş #{{ $order->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('order_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Utilizator -->
                                <div class="form-group">
                                    <label class="form-label">
                                        UTİLİZATOR :
                                    </label>
                                    <select id="utilizer_id"
                                            name="utilizer_id"
                                            class="form-select main-form-field select2 @error('utilizer_id') is-invalid @enderror">
                                        <option value="">Seçin</option>
                                        @foreach($utilizers as $utilizer)
                                            <option value="{{ $utilizer->id }}"
                                                {{ old('utilizer_id', $delivery->utilizer_id) == $utilizer->id ? 'selected' : '' }}>
                                                {{ $utilizer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('utilizer_id')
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
                                        <option value="">Seçin</option>
                                        <option value="pending" {{ old('status', $delivery->status) == 'pending' ? 'selected' : '' }}>
                                            Gözləmədə
                                        </option>
                                        <option value="collected" {{ old('status', $delivery->status) == 'collected' ? 'selected' : '' }}>
                                            Toplanıb
                                        </option>
                                        <option value="delivered" {{ old('status', $delivery->status) == 'delivered' ? 'selected' : '' }}>
                                            Çatdırılıb
                                        </option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Toplanma tarixi -->
                                <div class="form-group">
                                    <label class="form-label">
                                        TOPLANMA TARİXİ :
                                    </label>
                                    <input type="datetime-local"
                                           id="collected_at"
                                           name="collected_at"
                                           class="form-control main-form-field @error('collected_at') is-invalid @enderror"
                                           value="{{ old('collected_at', $delivery->collected_at ? $delivery->collected_at->format('Y-m-d\TH:i') : '') }}">
                                    @error('collected_at')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Çatdırılma tarixi -->
                                <div class="form-group">
                                    <label class="form-label">
                                        ÇATDIRILMA TARİXİ :
                                    </label>
                                    <input type="datetime-local"
                                           id="delivered_at"
                                           name="delivered_at"
                                           class="form-control main-form-field @error('delivered_at') is-invalid @enderror"
                                           value="{{ old('delivered_at', $delivery->delivered_at ? $delivery->delivered_at->format('Y-m-d\TH:i') : '') }}">
                                    @error('delivered_at')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sağ kolon -->
                            <div class="col-12 col-lg-6">
                                <!-- Xüsusi hal -->
                                <div class="form-group">
                                    <label class="form-label">
                                        XÜSUSİ HAL :
                                    </label>
                                    <div class="form-check form-switch" style="padding-left: 2.5em;">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="special_case"
                                               name="special_case"
                                               value="1"
                                               {{ old('special_case', $delivery->special_case) ? 'checked' : '' }}
                                               style="width: 50px; height: 25px; cursor: pointer;">
                                        <label class="form-check-label" for="special_case" style="margin-left: 10px; cursor: pointer;">
                                            Xüsusi hal mövcuddur
                                        </label>
                                    </div>
                                </div>

                                <!-- Xüsusi hal detalları (Xüsusi hal aktiv olduqda görünür) -->
                                <div id="special_case_fields">
                                    <!-- Xüsusi hal tarixi -->
                                    <div class="form-group">
                                        <label class="form-label">
                                            XÜSUSİ HAL TARİXİ :
                                        </label>
                                        <input type="datetime-local"
                                               id="special_case_date"
                                               name="special_case_date"
                                               class="form-control main-form-field @error('special_case_date') is-invalid @enderror"
                                               value="{{ old('special_case_date', $delivery->special_case_date ? \Carbon\Carbon::parse($delivery->special_case_date)->format('Y-m-d\TH:i') : '') }}">
                                        @error('special_case_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Xüsusi hal növü -->
                                    <div class="form-group">
                                        <label class="form-label">
                                            XÜSUSİ HAL NÖVÜ :
                                        </label>
                                        <textarea id="special_case_type"
                                                  name="special_case_type"
                                                  class="form-control main-form-field @error('special_case_type') is-invalid @enderror"
                                                  rows="3"
                                                  placeholder="Xüsusi hal növünü daxil edin">{{ old('special_case_type', $delivery->special_case_type) }}</textarea>
                                        @error('special_case_type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Xüsusi hal qeydi -->
                                    <div class="form-group">
                                        <label class="form-label">
                                            XÜSUSİ HAL QEYDİ :
                                        </label>
                                        <textarea id="special_case_note"
                                                  name="special_case_note"
                                                  class="form-control main-form-field @error('special_case_note') is-invalid @enderror"
                                                  rows="3"
                                                  placeholder="Əlavə qeyd daxil edin">{{ old('special_case_note', $delivery->special_case_note) }}</textarea>
                                        @error('special_case_note')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Yaradılma tarixi (readonly) -->
                                <div class="form-group">
                                    <label class="form-label">
                                        YARADILMA TARİXİ :
                                    </label>
                                    <input type="text"
                                           class="form-control main-form-field"
                                           value="{{ $delivery->created_at->format('d.m.Y H:i') }}"
                                           readonly
                                           style="background-color: #e9ecef;">
                                </div>

                                <!-- Son yeniləmə tarixi (readonly) -->
                                <div class="form-group">
                                    <label class="form-label">
                                        SON YENİLƏNMƏ TARİXİ :
                                    </label>
                                    <input type="text"
                                           class="form-control main-form-field"
                                           value="{{ $delivery->updated_at->format('d.m.Y H:i') }}"
                                           readonly
                                           style="background-color: #e9ecef;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tullantı Növləri Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">TULLANTI NÖVLƏRİ</h3>
                    </div>

                    <div class="section-content">
                        <div id="wasteTypesContainer">
                            @php
                                $existingWasteTypes = old('waste_types',
                                    $delivery->wasteTypes->map(function($wt) {
                                        return [
                                            'id' => $wt->id,
                                            'quantity' => $wt->pivot->quantity,
                                            'unit' => $wt->pivot->unit
                                        ];
                                    })->toArray()
                                );
                            @endphp

                            @forelse($existingWasteTypes as $index => $wasteType)
                                <div class="waste-type-item" data-index="{{ $index }}">
                                    @if($index > 0)
                                        <button type="button" class="btn-remove" onclick="removeWasteType(this)">
                                            <i class="material-icons" style="font-size: 18px;">close</i>
                                        </button>
                                    @endif
                                    <div class="row">
                                        <div class="col-12 col-md-5">
                                            <div class="form-group">
                                                <label class="form-label">TULLANTI NÖVÜ:</label>
                                                <select name="waste_types[{{ $index }}][id]"
                                                        class="form-select main-form-field select2"
                                                        required>
                                                    <option value="">Seçin</option>
                                                    @foreach($wasteTypes as $wt)
                                                        <option value="{{ $wt->id }}"
                                                            {{ $wasteType['id'] == $wt->id ? 'selected' : '' }}>
                                                            {{ $wt->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">MİQDAR:</label>
                                                <input type="number"
                                                       name="waste_types[{{ $index }}][quantity]"
                                                       class="form-control main-form-field"
                                                       step="0.01"
                                                       min="0"
                                                       value="{{ $wasteType['quantity'] }}"
                                                       placeholder="0.00"
                                                       required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label class="form-label">ÖLÇÜ BİRLİYİ:</label>
                                                <input type="text"
                                                       name="waste_types[{{ $index }}][unit]"
                                                       class="form-control main-form-field"
                                                       value="{{ $wasteType['unit'] }}"
                                                       placeholder="kg, ton, m³"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="waste-type-item" data-index="0">
                                    <div class="row">
                                        <div class="col-12 col-md-5">
                                            <div class="form-group">
                                                <label class="form-label">TULLANTI NÖVÜ:</label>
                                                <select name="waste_types[0][id]"
                                                        class="form-select main-form-field select2"
                                                        required>
                                                    <option value="">Seçin</option>
                                                    @foreach($wasteTypes as $wasteType)
                                                        <option value="{{ $wasteType->id }}">{{ $wasteType->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">MİQDAR:</label>
                                                <input type="number"
                                                       name="waste_types[0][quantity]"
                                                       class="form-control main-form-field"
                                                       step="0.01"
                                                       min="0"
                                                       placeholder="0.00"
                                                       required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label class="form-label">ÖLÇÜ BİRLİYİ:</label>
                                                <input type="text"
                                                       name="waste_types[0][unit]"
                                                       class="form-control main-form-field"
                                                       placeholder="kg, ton, m³"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <button type="button" class="btn-add-waste" id="addWasteType">
                            <i class="material-icons">add</i>
                            Tullantı növü əlavə et
                        </button>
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
        // Select2 initialize
        $('.select2').select2({
            width: '100%',
            placeholder: 'Seçin',
            allowClear: true
        });

        let wasteTypeIndex = {{ count($existingWasteTypes) }};

        // Xüsusi hal checkbox toggle
        $('#special_case').on('change', function() {
            if ($(this).is(':checked')) {
                $('#special_case_fields').slideDown();
            } else {
                $('#special_case_fields').slideUp();
                $('#special_case_date').val('');
                $('#special_case_type').val('');
                $('#special_case_note').val('');
            }
        });

        // İlk yükləmədə check et
        if ($('#special_case').is(':checked')) {
            $('#special_case_fields').show();
        }

        // Tullantı növü əlavə et
        $('#addWasteType').on('click', function() {
            const newItem = `
                <div class="waste-type-item" data-index="${wasteTypeIndex}">
                    <button type="button" class="btn-remove" onclick="removeWasteType(this)">
                        <i class="material-icons" style="font-size: 18px;">close</i>
                    </button>
                    <div class="row">
                        <div class="col-12 col-md-5">
                            <div class="form-group">
                                <label class="form-label">TULLANTI NÖVÜ:</label>
                                <select name="waste_types[${wasteTypeIndex}][id]"
                                        class="form-select main-form-field select2-new"
                                        required>
                                    <option value="">Seçin</option>
                                    @foreach($wasteTypes as $wasteType)
            <option value="{{ $wasteType->id }}">{{ $wasteType->name }}</option>
                                    @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="form-group">
            <label class="form-label">MİQDAR:</label>
            <input type="number"
                   name="waste_types[${wasteTypeIndex}][quantity]"
                                       class="form-control main-form-field"
                                       step="0.01"
                                       min="0"
                                       placeholder="0.00"
                                       required>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label class="form-label">ÖLÇÜ BİRLİYİ:</label>
                                <input type="text"
                                       name="waste_types[${wasteTypeIndex}][unit]"
                                       class="form-control main-form-field"
                                       placeholder="kg, ton, m³"
                                       required>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            $('#wasteTypesContainer').append(newItem);

            // Yeni select2 initialize
            $('.select2-new').select2({
                width: '100%',
                placeholder: 'Seçin',
                allowClear: true
            }).removeClass('select2-new');

            wasteTypeIndex++;
        });

        // Form submit
        $('#deliveryEditForm').on('submit', function(e) {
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

    // Tullantı növü sil
    function removeWasteType(btn) {
        const item = $(btn).closest('.waste-type-item');
        const itemCount = $('.waste-type-item').length;

        if (itemCount > 1) {
            item.fadeOut(300, function() {
                $(this).remove();
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Xəbərdarlıq',
                text: 'Ən azı bir tullantı növü olmalıdır',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    }
</script>

</body>
</html>
