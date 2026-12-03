<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - فرسان الفجر</title>
    <style>
        * { box-sizing: border-box; font-family: Tahoma, Arial, sans-serif; }
        body {
            margin: 0;
            background: #f4f6f9;
            color: #1f2937;
            padding: 24px;
        }
        .container {
            max-width: 1150px;
            margin: 0 auto;
        }
        .topbar {
            background: #ffffff;
            padding: 16px 22px;
            border-radius: 12px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
            border-right: 5px solid #0f766e;
        }
        .topbar h1 { margin: 0 0 4px; font-size: 20px; color: #0f766e; }
        .topbar small { color: #6b7280; }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .lookup-link {
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid #0f766e;
            color: #0f766e;
            font-size: 13px;
            font-weight: bold;
        }
        .lookup-link:hover {
            background: #f0fdfa;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }
        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
        }
        .card h2 {
            margin: 0 0 14px;
            font-size: 17px;
            color: #0f766e;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }
        .card-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }
        .card-header-row h2 {
            margin: 0;
            border: none;
            padding: 0;
        }
        .form-group { margin-bottom: 12px; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; }
        input[type="text"],
        input[type="date"],
        input[type="number"],
        select {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
        }
        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-size: 13px;
        }
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #0f766e;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn:hover { background: #115e59; }
        .btn-sm {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 6px;
            background: #0f766e;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-sm:hover { background: #115e59; }
        .btn-logout {
            background: #dc2626;
        }
        .btn-logout:hover { background: #b91c1c; }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 10px 12px;
            text-align: right;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        th { background: #f9fafb; color: #374151; }
        .qr-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .qr-box {
            width: 64px;
            height: 64px;
            padding: 4px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .qr-box canvas,
        .qr-box img {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }
        .qr-token-text {
            font-family: monospace;
            font-size: 12px;
            color: #374151;
            direction: ltr;
            text-align: right;
        }

        /* نوافذ البطاقة الفردية، المسح، والطباعة الجماعية */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 999;
        }
        .modal-backdrop.show {
            display: flex;
        }
        .id-card {
            background: #ffffff;
            width: 100%;
            max-width: 360px;
            border-radius: 14px;
            padding: 22px;
            text-align: center;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            border-top: 6px solid #0f766e;
        }
        .id-card-brand {
            font-size: 13px;
            color: #0f766e;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .id-card-name {
            font-size: 20px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 4px;
        }
        .id-card-mosque {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 16px;
        }
        .id-card-qr {
            width: 190px;
            height: 190px;
            margin: 0 auto 12px;
            padding: 8px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }
        .id-card-qr canvas,
        .id-card-qr img {
            width: 100% !important;
            height: 100% !important;
        }
        .id-card-token {
            font-family: monospace;
            font-size: 14px;
            color: #374151;
            margin-bottom: 18px;
            direction: ltr;
        }
        .id-card-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn-secondary {
            padding: 9px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            color: #374151;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-secondary:hover {
            background: #f3f4f6;
        }
        .batch-modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 820px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
        }
        .batch-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .batch-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        .batch-item-card {
            border: 1.5px solid #cbd5e1;
            border-top: 5px solid #0f766e;
            border-radius: 12px;
            padding: 14px;
            text-align: center;
            background: #ffffff;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .batch-item-qr {
            width: 120px;
            height: 120px;
            margin: 8px auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .batch-item-qr canvas,
        .batch-item-qr img {
            width: 100% !important;
            height: 100% !important;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .container,
            #qrScannerModal,
            .batch-toolbar,
            .btn-secondary,
            .id-card-actions .btn {
                display: none !important;
            }
            #qrCardModal.show {
                position: static;
                background: transparent;
                display: block !important;
                padding: 0;
            }
            #qrCardModal.show .id-card {
                box-shadow: none;
                border: 2px solid #0f766e;
                margin: 0 auto;
            }
            #allCardsModal.show {
                position: static;
                background: transparent;
                display: block !important;
                padding: 0;
            }
            #allCardsModal.show .batch-modal-box {
                max-width: 100%;
                max-height: none;
                overflow: visible;
                box-shadow: none;
                padding: 0;
                border-radius: 0;
            }
            #allCardsModal.show .batch-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            #allCardsModal.show .batch-item-card {
                border: 1.5px solid #0f766e;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <h1>لوحة متابعة فرسان الفجر</h1>
                <small>المستخدم: <strong>{{ $user->name }}</strong> | الدور: <strong>{{ $user->role }}</strong> | رقم المسجد: <strong>{{ $user->mosque_id ?? 'الكل' }}</strong></small>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('knights.lookup') }}" class="lookup-link">صفحة استعلام الطلاب</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-logout">تسجيل الخروج</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="grid">
            @if ($user->isSuperAdmin())
                <div class="card">
                    <h2>إضافة مسجد جديد</h2>
                    <form method="POST" action="{{ route('dashboard.mosques.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="mosque_name">اسم المسجد</label>
                            <input id="mosque_name" type="text" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">المدينة</label>
                                <input id="city" type="text" name="city" value="{{ old('city') }}" placeholder="مثال: حمص">
                            </div>
                            <div class="form-group">
                                <label for="neighborhood">الحي</label>
                                <input id="neighborhood" type="text" name="neighborhood" value="{{ old('neighborhood') }}" placeholder="مثال: القصور">
                            </div>
                        </div>

                        <button type="submit" class="btn">إضافة المسجد</button>
                    </form>
                </div>
            @endif

            @if ($user->isSuperAdmin() || $user->isMosqueAdmin())
                <div class="card">
                    <h2>إضافة موسم جديد</h2>
                    <form method="POST" action="{{ route('dashboard.seasons.store') }}">
                        @csrf

                        @if ($user->isSuperAdmin())
                            <div class="form-group">
                                <label for="season_mosque_id">المسجد</label>
                                <select id="season_mosque_id" name="mosque_id" required>
                                    @foreach ($mosques as $mosque)
                                        <option value="{{ $mosque->id }}" {{ old('mosque_id') == $mosque->id ? 'selected' : '' }}>
                                            {{ $mosque->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="season_title">عنوان الموسم</label>
                            <input id="season_title" type="text" name="title" value="{{ old('title') }}" placeholder="مثال: موسم الفجر الشتوي" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="start_date">تاريخ البداية</label>
                                <input id="start_date" type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date">تاريخ النهاية</label>
                                <input id="end_date" type="date" name="end_date" value="{{ old('end_date', now()->addMonths(2)->toDateString()) }}" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="points_per_attendance">نقاط كل حضور</label>
                                <input id="points_per_attendance" type="number" name="points_per_attendance" value="{{ old('points_per_attendance', 10) }}" min="1" required>
                            </div>
                            <div class="form-group">
                                <label for="streak_bonus_every_days">مكافأة السلسلة كل (أيام)</label>
                                <input id="streak_bonus_every_days" type="number" name="streak_bonus_every_days" value="{{ old('streak_bonus_every_days', 7) }}" min="1" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="streak_bonus_points">نقاط مكافأة السلسلة</label>
                            <input id="streak_bonus_points" type="number" name="streak_bonus_points" value="{{ old('streak_bonus_points', 25) }}" min="0" required>
                        </div>

                        <div class="checkbox-row">
                            <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                            <label for="is_active" style="margin: 0; font-weight: normal;">تفعيل هذا الموسم كنشط حالياً</label>
                        </div>

                        <button type="submit" class="btn">إضافة الموسم</button>
                    </form>
                </div>
            @endif

            <div class="card">
                <h2>إضافة فارس جديد</h2>
                <form method="POST" action="{{ route('dashboard.knights.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="full_name">اسم الفارس الكامل</label>
                        <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required>
                    </div>

                    @if ($user->isSuperAdmin())
                        <div class="form-group">
                            <label for="mosque_id">المسجد</label>
                            <select id="mosque_id" name="mosque_id" required>
                                @foreach ($mosques as $mosque)
                                    <option value="{{ $mosque->id }}">{{ $mosque->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="qr_token">رمز QR (اختياري - يُولّد تلقائياً إذا تُرك فارغاً)</label>
                        <input id="qr_token" type="text" name="qr_token" value="{{ old('qr_token') }}" placeholder="مثال: QR-FAJR-101">
                    </div>

                    <button type="submit" class="btn">إضافة الفارس</button>
                </form>
            </div>

            <div class="card">
                <h2>تسجيل حضور فارس</h2>
                <form id="attendanceForm" method="POST" action="{{ route('dashboard.attendances.store') }}">
                    @csrf
                    <input type="hidden" id="att_method" name="method" value="{{ old('method', 'manual') }}">

                    <div class="form-group">
                        <label for="knight_id">اختر الفارس</label>
                        <select id="knight_id" name="knight_id">
                            <option value="">-- اختر فارساً أو أدخل رمز QR --</option>
                            @foreach ($knights as $knight)
                                <option value="{{ $knight->id }}" {{ old('knight_id') == $knight->id ? 'selected' : '' }}>
                                    {{ $knight->full_name }} ({{ $knight->total_points }} نقطة)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="att_qr_token">أو أدخل رمز QR / امسحه بالكاميرا</label>
                        <input id="att_qr_token" type="text" name="qr_token" value="{{ old('qr_token') }}" placeholder="مثال: QR-FAJR-101">
                    </div>

                    <div class="form-group">
                        <label for="attended_date">تاريخ الحضور (اختياري - الافتراضي اليوم)</label>
                        <input id="attended_date" type="date" name="attended_date" value="{{ old('attended_date', now()->toDateString()) }}">
                    </div>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="submit" class="btn">تسجيل الحضور</button>
                        <button type="button" class="btn-secondary" onclick="openQrScanner()">مسح QR بالكاميرا</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <h2>قائمة الفرسان والنقاط والسلاسل</h2>
                @if ($knights->whereNotNull('qr_token')->count() > 0)
                    <button type="button" class="btn-sm" onclick="openAllQrCards()">طباعة كل البطاقات</button>
                @endif
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>المسجد</th>
                            <th>رمز QR</th>
                            <th>السلسلة الحالية</th>
                            <th>أطول سلسلة</th>
                            <th>إجمالي النقاط</th>
                            <th>البطاقة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($knights as $knight)
                            <tr>
                                <td>{{ $knight->full_name }}</td>
                                <td>{{ $knight->mosque?->name ?? '-' }}</td>
                                <td>
                                    @if ($knight->qr_token)
                                        <div class="qr-cell">
                                            <div class="qr-box" data-qr="{{ $knight->qr_token }}"></div>
                                            <span class="qr-token-text">{{ $knight->qr_token }}</span>
                                        </div>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                                <td>{{ $knight->current_streak }}</td>
                                <td>{{ $knight->max_streak }}</td>
                                <td><strong>{{ $knight->total_points }}</strong></td>
                                <td>
                                    @if ($knight->qr_token)
                                        <button
                                            type="button"
                                            class="btn-sm"
                                            data-name="{{ $knight->full_name }}"
                                            data-mosque="{{ $knight->mosque?->name ?? '-' }}"
                                            data-token="{{ $knight->qr_token }}"
                                            onclick="openQrCard(this)"
                                        >
                                            بطاقة QR
                                        </button>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">لا يوجد فرسان مسجلون بعد. أضيفي أول فارس من النموذج أعلاه.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- نافذة معاينة وطباعة بطاقة الفارس -->
    <div id="qrCardModal" class="modal-backdrop" onclick="if (event.target === this) closeQrCard()">
        <div class="id-card">
            <div class="id-card-brand">فرسان الفجر — بطاقة الفارس</div>
            <div id="cardKnightName" class="id-card-name"></div>
            <div id="cardKnightMosque" class="id-card-mosque"></div>
            <div id="cardQrRender" class="id-card-qr"></div>
            <div id="cardKnightToken" class="id-card-token"></div>
            <div class="id-card-actions">
                <button type="button" class="btn" onclick="window.print()">طباعة البطاقة</button>
                <button type="button" class="btn-secondary" onclick="closeQrCard()">إغلاق</button>
            </div>
        </div>
    </div>

    <!-- نافذة عرض وطباعة كل البطاقات في شبكة -->
    <div id="allCardsModal" class="modal-backdrop" onclick="if (event.target === this) closeAllQrCards()">
        <div class="batch-modal-box">
            <div class="batch-toolbar">
                <div>
                    <strong style="color:#0f766e;font-size:16px;">بطاقات الفرسان الجاهزة للطباعة والقص</strong>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn" onclick="window.print()">طباعة الكل</button>
                    <button type="button" class="btn-secondary" onclick="closeAllQrCards()">إغلاق</button>
                </div>
            </div>

            <div id="allCardsGrid" class="batch-grid"></div>
        </div>
    </div>

    <!-- نافذة ماسح QR بالكاميرا -->
    <div id="qrScannerModal" class="modal-backdrop" onclick="if (event.target === this) closeQrScanner()">
        <div class="id-card" style="max-width: 420px;">
            <div class="id-card-brand">مسح رمز QR لتسجيل الحضور الفوري</div>
            <div class="id-card-mosque" style="margin-bottom: 12px;">وجّه الكاميرا نحو رمز QR الخاص بالفارس</div>

            <div id="qr-reader" style="width: 100%; min-height: 240px; border-radius: 10px; overflow: hidden; background: #f9fafb; margin-bottom: 12px;"></div>
            <div id="scannerStatus" style="font-size: 13px; color: #374151; margin-bottom: 14px; min-height: 20px;"></div>

            <div class="id-card-actions">
                <button type="button" class="btn-secondary" onclick="closeQrScanner()">إغلاق الكاميرا</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function renderQrInto(element, text, size) {
            element.innerHTML = '';
            if (!text) return;

            if (typeof QRCode !== 'undefined') {
                new QRCode(element, {
                    text: text,
                    width: size,
                    height: size,
                    correctLevel: QRCode.CorrectLevel.M
                });
            } else {
                element.innerHTML = '<span style="font-size:11px;color:#6b7280;">تعذر تحميل مولد QR</span>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.qr-box[data-qr]').forEach(function (box) {
                renderQrInto(box, box.getAttribute('data-qr'), 64);
            });
        });

        function openQrCard(button) {
            const name = button.getAttribute('data-name') || '';
            const mosque = button.getAttribute('data-mosque') || '-';
            const token = button.getAttribute('data-token') || '';

            document.getElementById('cardKnightName').textContent = name;
            document.getElementById('cardKnightMosque').textContent = 'المسجد: ' + mosque;
            document.getElementById('cardKnightToken').textContent = token;

            renderQrInto(document.getElementById('cardQrRender'), token, 180);
            document.getElementById('qrCardModal').classList.add('show');
        }

        function closeQrCard() {
            document.getElementById('qrCardModal').classList.remove('show');
        }

        const knightsForPrint = [
            @foreach ($knights as $knight)
                @if ($knight->qr_token)
                    {
                        name: @json($knight->full_name),
                        mosque: @json($knight->mosque?->name ?? '-'),
                        token: @json($knight->qr_token),
                    },
                @endif
            @endforeach
        ];

        function openAllQrCards() {
            const grid = document.getElementById('allCardsGrid');
            if (!grid) return;

            grid.innerHTML = '';

            knightsForPrint.forEach(function (item, index) {
                const card = document.createElement('div');
                card.className = 'batch-item-card';

                const qrContainerId = 'batch-qr-' + index;
                card.innerHTML = `
                    <div class="id-card-brand" style="margin-bottom:4px;">فرسان الفجر — بطاقة الفارس</div>
                    <div style="font-size:17px;font-weight:bold;color:#111827;">${escapeHtml(item.name)}</div>
                    <div style="font-size:12px;color:#6b7280;margin-bottom:6px;">المسجد: ${escapeHtml(item.mosque)}</div>
                    <div id="${qrContainerId}" class="batch-item-qr"></div>
                    <div class="id-card-token" style="margin-bottom:0;font-size:12px;">${escapeHtml(item.token)}</div>
                `;

                grid.appendChild(card);
                renderQrInto(document.getElementById(qrContainerId), item.token, 120);
            });

            document.getElementById('allCardsModal').classList.add('show');
        }

        function closeAllQrCards() {
            document.getElementById('allCardsModal').classList.remove('show');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        let html5QrCode = null;
        let isScannerBusy = false;

        function setScannerStatus(message, isError = false) {
            const el = document.getElementById('scannerStatus');
            if (!el) return;
            el.textContent = message;
            el.style.color = isError ? '#b91c1c' : '#0f766e';
        }

        async function openQrScanner() {
            const modal = document.getElementById('qrScannerModal');
            modal.classList.add('show');
            isScannerBusy = false;
            setScannerStatus('جاري تشغيل الكاميرا...');

            if (typeof Html5Qrcode === 'undefined') {
                setScannerStatus('تعذر تحميل مكتبة الكاميرا. يمكنك إدخال الرمز يدوياً في الحقل.', true);
                return;
            }

            try {
                if (!html5QrCode) {
                    html5QrCode = new Html5Qrcode('qr-reader');
                }

                await html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 210, height: 210 } },
                    async (decodedText) => {
                        if (isScannerBusy) return;
                        isScannerBusy = true;

                        const cleanToken = (decodedText || '').trim();
                        if (!cleanToken) {
                            isScannerBusy = false;
                            return;
                        }

                        setScannerStatus('تم التقاط الرمز: ' + cleanToken + ' — جاري تسجيل الحضور...');

                        const tokenInput = document.getElementById('att_qr_token');
                        const methodInput = document.getElementById('att_method');
                        const knightSelect = document.getElementById('knight_id');
                        const form = document.getElementById('attendanceForm');

                        if (knightSelect) knightSelect.value = '';
                        if (tokenInput) tokenInput.value = cleanToken;
                        if (methodInput) methodInput.value = 'qr';

                        await stopQrScannerOnly();
                        form.submit();
                    },
                    () => {}
                );

                setScannerStatus('الكاميرا جاهزة — قرّبي رمز QR');
            } catch (err) {
                setScannerStatus('تعذر فتح الكاميرا (تحققي من أذونات المتصفح أو اتصال HTTPS/localhost).', true);
            }
        }

        async function stopQrScannerOnly() {
            if (html5QrCode && html5QrCode.isScanning) {
                try {
                    await html5QrCode.stop();
                } catch (e) {}
            }
        }

        async function closeQrScanner() {
            await stopQrScannerOnly();
            document.getElementById('qrScannerModal').classList.remove('show');
        }
    </script>
</body>
</html>