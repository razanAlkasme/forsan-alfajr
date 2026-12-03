<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعلام الفرسان - فرسان الفجر</title>
    <style>
        * { box-sizing: border-box; font-family: Tahoma, Arial, sans-serif; }
        body {
            margin: 0;
            background: #f4f6f9;
            color: #1f2937;
            padding: 24px;
        }
        .container {
            max-width: 820px;
            margin: 0 auto;
        }
        .header {
            background: #ffffff;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #0f766e;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .header h1 { margin: 0 0 6px; font-size: 22px; color: #0f766e; }
        .header p { margin: 0; font-size: 14px; color: #6b7280; }
        .login-link {
            text-decoration: none;
            font-size: 13px;
            color: #0f766e;
            border: 1px solid #0f766e;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: bold;
        }
        .login-link:hover { background: #0f766e; color: #fff; }
        .search-card {
            background: #ffffff;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            margin-bottom: 22px;
        }
        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-form input {
            flex: 1;
            min-width: 220px;
            padding: 11px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
        }
        .search-form input:focus { outline: none; border-color: #0f766e; }
        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            background: #0f766e;
            color: #fff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn:hover { background: #115e59; }
        .knight-card {
            background: #ffffff;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            margin-bottom: 18px;
            border-right: 5px solid #0f766e;
        }
        .knight-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }
        .knight-name { margin: 0; font-size: 20px; color: #111827; }
        .mosque-badge {
            background: #f0fdfa;
            color: #0f766e;
            border: 1px solid #99f6e4;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: bold;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }
        .stat-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px;
            text-align: center;
        }
        .stat-box .value {
            font-size: 22px;
            font-weight: bold;
            color: #0f766e;
            margin-bottom: 4px;
        }
        .stat-box .label { font-size: 12px; color: #6b7280; }
        .history-title {
            font-size: 15px;
            font-weight: bold;
            margin: 0 0 10px;
            color: #374151;
        }
        .dates-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .date-chip {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 13px;
        }
        .empty-box {
            background: #ffffff;
            padding: 22px;
            border-radius: 14px;
            text-align: center;
            color: #6b7280;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>فرسان الفجر — متابعة النقاط والحضور</h1>
                <p>اكتب اسمك لمعرفة نقاطك الحالية وسلسلة حضورك والأيام التي سجلت فيها</p>
            </div>
            <a href="{{ route('login') }}" class="login-link">دخول المشرفين والمتطوعين</a>
        </div>

        <div class="search-card">
            <form method="GET" action="{{ route('knights.lookup') }}" class="search-form">
                <input
                    type="text"
                    name="name"
                    value="{{ $name }}"
                    placeholder="اكتب اسم الفارس هنا..."
                    required
                    autofocus
                >
                <button type="submit" class="btn">بحث</button>
            </form>
        </div>

        @if ($name !== '')
            @forelse ($knights as $knight)
                <div class="knight-card">
                    <div class="knight-top">
                        <h2 class="knight-name">{{ $knight->full_name }}</h2>
                        <span class="mosque-badge">{{ $knight->mosque?->name ?? 'مسجد غير محدد' }}</span>
                    </div>

                    <div class="stats">
                        <div class="stat-box">
                            <div class="value">{{ $knight->total_points }}</div>
                            <div class="label">إجمالي النقاط</div>
                        </div>
                        <div class="stat-box">
                            <div class="value">{{ $knight->current_streak }}</div>
                            <div class="label">السلسلة الحالية (أيام)</div>
                        </div>
                        <div class="stat-box">
                            <div class="value">{{ $knight->max_streak }}</div>
                            <div class="label">أطول سلسلة</div>
                        </div>
                    </div>

                    <div class="history-title">الأيام التي تم تسجيل الحضور فيها ({{ $knight->attendances->count() }})</div>
                    @if ($knight->attendances->isNotEmpty())
                        <div class="dates-list">
                            @foreach ($knight->attendances as $attendance)
                                <span class="date-chip">
                                    {{ \Illuminate\Support\Carbon::parse($attendance->attended_date)->toDateString() }}
                                    (+{{ $attendance->points_earned }})
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div style="color: #6b7280; font-size: 13px;">لم يتم تسجيل أي أيام حضور بعد.</div>
                    @endif
                </div>
            @empty
                <div class="empty-box">
                    لا توجد نتائج مطابقة للاسم "<strong>{{ $name }}</strong>". تأكد من كتابة الاسم بشكل صحيح.
                </div>
            @endforelse
        @endif
    </div>
</body>
</html>