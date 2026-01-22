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

    <title>ÇATDIRILMA - {{ $delivery->id }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create-detail.css') }}" rel="stylesheet">
    <link href="{{ asset('css/create.css') }}" rel="stylesheet">
    <style>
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
        .waste-types-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .waste-types-table th,
        .waste-types-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        .waste-types-table th {
            background-color: #f5f5f5;
            font-weight: 600;
            font-size: 13px;
            color: #666;
            text-transform: uppercase;
        }
        .waste-types-table td {
            font-size: 14px;
            color: #333;
        }
        .waste-types-table tbody tr:hover {
            background-color: #f9f9f9;
        }
        .badge-special-case {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-yes {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-no {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-collected {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }
        .timeline-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            position: relative;
            padding-left: 40px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 30px;
            bottom: -20px;
            width: 2px;
            background-color: #e0e0e0;
        }
        .timeline-item:last-child::before {
            display: none;
        }
        .timeline-icon {
            position: absolute;
            left: 0;
            top: 0;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .timeline-icon.pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .timeline-icon.collected {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .timeline-icon.delivered {
            background-color: #d4edda;
            color: #155724;
        }
        .timeline-content {
            flex: 1;
        }
        .timeline-title {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 4px;
        }
        .timeline-date {
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>
@include('layouts.header')
@include('layouts.aside')

<main class="main-content">
    <!-- Detail Header -->
    <div class="detail-header">
        <button class="back-button" onclick="window.location.href='{{ route('deliveries.index') }}'">
            <i class="material-icons">arrow_back</i>
        </button>
        <h2 class="detail-title">
            ÇATDIRILMA - #{{ $delivery->id }}
            @php
                $statusClass = match($delivery->status) {
                    'pending' => 'status-pending',
                    'collected' => 'status-collected',
                    'delivered' => 'status-delivered',
                    default => 'status-pending'
                };
                $statusText = match($delivery->status) {
                    'pending' => 'Gözləmədə',
                    'collected' => 'Toplanıb',
                    'delivered' => 'Çatdırılıb',
                    default => 'Gözləmədə'
                };
            @endphp
            <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
        </h2>
        <div class="header-actions">
            <div class="detail-actions-dropdown">
                <button class="btn-icon" id="detailActionsBtn" title="Daha çox" onclick="toggleDetailActionsMenu(event)">
                    <i class="material-icons">more_vert</i>
                </button>
                <div class="detail-actions-menu" id="detailActionsMenu">
                    <a href="{{ route('deliveries.edit', $delivery->id) }}" class="detail-action-item">
                        <i class="material-icons">edit</i>
                        Redaktə et
                    </a>
                    @if($delivery->status === 'pending')
                        <button type="button" class="detail-action-item" onclick="updateStatus('collected')" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                            <i class="material-icons">check_circle</i>
                            Toplandı
                        </button>
                    @endif
                    @if($delivery->status === 'collected')
                        <button type="button" class="detail-action-item" onclick="updateStatus('delivered')" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                            <i class="material-icons">local_shipping</i>
                            Çatdırıldı
                        </button>
                    @endif
                    <form action="{{ route('deliveries.destroy', $delivery->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Silmək istədiyinizə əminsiniz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="detail-action-item" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer; color: #dc3545;">
                            <i class="material-icons">delete</i>
                            Sil
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Content -->
    <div class="detail-content">
        <div class="detail-container">

            <!-- Əsas Məlumatlar Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Əsas Məlumatlar</h3>
                </div>

                <div class="section-content">
                    <div class="info-row">
                        <div class="info-col">
                            <div class="info-label">İD:</div>
                            <div class="info-value">{{ $delivery->id }}</div>

                            <div class="info-label">SİFARİŞ:</div>
                            <div class="info-value">
                                @if($delivery->order)
                                    <a href="{{ route('orders.show', $delivery->order_id) }}" style="color: #2196F3; text-decoration: none;">
                                        <i class="material-icons" style="font-size: 14px; vertical-align: middle;">shopping_cart</i>
                                        Sifariş #{{ $delivery->order_id }}
                                    </a>
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </div>

                            <div class="info-label">UTİLİZATOR:</div>
                            <div class="info-value">
                                {{ $delivery->utilizer->name ?? '-' }}
                            </div>

                            <div class="info-label">STATUS:</div>
                            <div class="info-value">
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            </div>
                        </div>

                        <div class="info-col">
                            <div class="info-label">XÜSUSİ HAL:</div>
                            <div class="info-value">
                                @if($delivery->special_case)
                                    <span class="badge-special-case badge-yes">
                                        <i class="material-icons" style="font-size: 14px; vertical-align: middle;">check_circle</i>
                                        Bəli
                                    </span>
                                @else
                                    <span class="badge-special-case badge-no">
                                        <i class="material-icons" style="font-size: 14px; vertical-align: middle;">cancel</i>
                                        Xeyr
                                    </span>
                                @endif
                            </div>

                            @if($delivery->special_case)
                                @if($delivery->special_case_date)
                                    <div class="info-label">XÜSUSİ HAL TARİXİ:</div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($delivery->special_case_date)->format('d.m.Y H:i') }}
                                    </div>
                                @endif

                                @if($delivery->special_case_type)
                                    <div class="info-label">XÜSUSİ HAL NÖVÜ:</div>
                                    <div class="info-value">
                                        {{ $delivery->special_case_type }}
                                    </div>
                                @endif

                                @if($delivery->special_case_note)
                                    <div class="info-label">XÜSUSİ HAL QEYDI:</div>
                                    <div class="info-value">
                                        {{ $delivery->special_case_note }}
                                    </div>
                                @endif
                            @endif

                            <div class="info-label">YARADILMA TARİXİ:</div>
                            <div class="info-value">{{ $delivery->created_at->format('d.m.Y H:i') }}</div>

                            <div class="info-label">SON YENİLƏNMƏ:</div>
                            <div class="info-value">{{ $delivery->updated_at->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Timeline Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Çatdırılma Tarixçəsi</h3>
                </div>

                <div class="section-content">
                    <div class="timeline-item">
                        <div class="timeline-icon pending">
                            <i class="material-icons" style="font-size: 14px;">schedule</i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Çatdırılma yaradıldı</div>
                            <div class="timeline-date">{{ $delivery->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>

                    @if($delivery->collected_at)
                        <div class="timeline-item">
                            <div class="timeline-icon collected">
                                <i class="material-icons" style="font-size: 14px;">check_circle</i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Tullantı toplandı</div>
                                <div class="timeline-date">{{ $delivery->collected_at->format('d.m.Y H:i') }}</div>
                            </div>
                        </div>
                    @endif

                    @if($delivery->delivered_at)
                        <div class="timeline-item">
                            <div class="timeline-icon delivered">
                                <i class="material-icons" style="font-size: 14px;">local_shipping</i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Utilizatora çatdırıldı</div>
                                <div class="timeline-date">{{ $delivery->delivered_at->format('d.m.Y H:i') }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tullantı Növləri Section -->
            <div class="form-section">
                <div class="section-header" onclick="toggleSection(this)">
                    <i class="material-icons section-icon">expand_more</i>
                    <h3 class="section-title">Tullantı Növləri</h3>
                    <span class="section-badge">{{ $delivery->wasteTypes->count() }}</span>
                </div>

                <div class="section-content">
                    @if($delivery->wasteTypes->count() > 0)
                        <table class="waste-types-table">
                            <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Tullantı Növü</th>
                                <th style="width: 150px;">Miqdar</th>
                                <th style="width: 120px;">Ölçü Birliyi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($delivery->wasteTypes as $index => $wasteType)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $wasteType->name }}</strong>
                                        @if($wasteType->code)
                                            <br>
                                            <small style="color: #999;">Kod: {{ $wasteType->code }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ number_format($wasteType->pivot->quantity, 2, '.', ',') }}</strong>
                                    </td>
                                    <td>
                                        <span style="background: #e3f2fd; color: #1976d2; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">
                                            {{ $wasteType->pivot->unit }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr style="background-color: #f5f5f5; font-weight: 600;">
                                <td colspan="4" style="text-align: right; padding-right: 20px;">
                                    <strong>Ümumi tullantı növü sayı: {{ $delivery->wasteTypes->count() }}</strong>
                                </td>
                            </tr>
                            </tfoot>
                        </table>
                    @else
                        <div style="text-align: center; padding: 40px; color: #999;">
                            <i class="material-icons" style="font-size: 48px; display: block; margin-bottom: 10px;">inbox</i>
                            <p>Heç bir tullantı növü əlavə edilməyib</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Utilizator Məlumatları Section -->
            @if($delivery->utilizer)
                <div class="form-section">
                    <div class="section-header" onclick="toggleSection(this)">
                        <i class="material-icons section-icon">expand_more</i>
                        <h3 class="section-title">Utilizator Məlumatları</h3>
                    </div>

                    <div class="section-content">
                        <div class="info-row">
                            <div class="info-col">
                                <div class="info-label">AD:</div>
                                <div class="info-value">{{ $delivery->utilizer->name }}</div>

                                <div class="info-label">ÜNVAN:</div>
                                <div class="info-value">{{ $delivery->utilizer->address ?? '-' }}</div>

                                <div class="info-label">ƏLAQƏ ŞƏXS:</div>
                                <div class="info-value">{{ $delivery->utilizer->contact_full_name ?? '-' }}</div>
                            </div>

                            <div class="info-col">
                                <div class="info-label">TELEFON:</div>
                                <div class="info-value">
                                    @if($delivery->utilizer->contact_phone)
                                        <a href="tel:{{ $delivery->utilizer->contact_phone }}" style="color: #2196F3; text-decoration: none;">
                                            <i class="material-icons" style="font-size: 14px; vertical-align: middle;">phone</i>
                                            {{ $delivery->utilizer->contact_phone }}
                                        </a>
                                    @else
                                        <span style="color: #999;">-</span>
                                    @endif
                                </div>

                                <div class="info-label">EMAİL:</div>
                                <div class="info-value">
                                    @if($delivery->utilizer->contact_email)
                                        <a href="mailto:{{ $delivery->utilizer->contact_email }}" style="color: #2196F3; text-decoration: none;">
                                            <i class="material-icons" style="font-size: 14px; vertical-align: middle;">email</i>
                                            {{ $delivery->utilizer->contact_email }}
                                        </a>
                                    @else
                                        <span style="color: #999;">-</span>
                                    @endif
                                </div>

                                <div class="info-label">VƏZİFƏ:</div>
                                <div class="info-value">{{ $delivery->utilizer->contact_position ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</main>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/script.js') }}"></script>
<script>
    function updateStatus(newStatus) {
        if (!confirm('Statusu dəyişmək istədiyinizə əminsiniz?')) {
            return;
        }

        $.ajax({
            url: '{{ route('deliveries.updateStatus', $delivery->id) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: newStatus
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Uğurlu!',
                    text: 'Status uğurla yeniləndi!',
                    timer: 2000,
                    showConfirmButton: false
                });
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Xəta!',
                    text: 'Status yenilənərkən xəta baş verdi!'
                });
            }
        });
    }

    function toggleDetailActionsMenu(event) {
        event.stopPropagation();
        const menu = document.getElementById('detailActionsMenu');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    function toggleSection(header) {
        const section = header.parentElement;
        const content = section.querySelector('.section-content');
        const icon = header.querySelector('.section-icon');

        if (content.style.display === 'none') {
            content.style.display = 'block';
            icon.textContent = 'expand_more';
            section.classList.remove('collapsed');
        } else {
            content.style.display = 'none';
            icon.textContent = 'chevron_right';
            section.classList.add('collapsed');
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('detailActionsMenu');
        const btn = document.getElementById('detailActionsBtn');

        if (!menu.contains(event.target) && !btn.contains(event.target)) {
            menu.style.display = 'none';
        }
    });
</script>

</body>
</html>
