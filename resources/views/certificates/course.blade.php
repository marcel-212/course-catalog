<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Certyfikat ukończenia kursu</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #26354a;
        }

        /* Zewnętrzna ramka: 8 mm od krawędzi strony.
           Wymiar całkowity = 191 + 2*1.5 = 194 mm, 278 + 2*1.5 = 281 mm */
        .frame-outer {
            position: absolute;
            top: 8mm;
            left: 8mm;
            width: 191mm;
            height: 278mm;
            border: 1.5mm double #b08d57;
        }

        /* Wewnętrzna cienka ramka: 4 mm w głąb zewnętrznej */
        .frame-inner {
            position: absolute;
            top: 13.5mm;
            left: 13.5mm;
            width: 182.5mm;
            height: 269.5mm;
            border: 1px solid #d6bd91;
        }

        /* Treść: dokładnie na obszarze wewnętrznej ramki */
        .content {
            position: absolute;
            top: 13.5mm;
            left: 13.5mm;
            width: 183mm;
            height: 270mm;
        }

        .layout {
            width: 183mm;
            height: 270mm;
            border-collapse: collapse;
        }

        .layout td {
            height: 270mm;
            vertical-align: middle;
            text-align: center;
            padding: 0;
        }

        .text-wrap {
            margin: 0 14mm;
            text-align: center;
        }

        .ornament {
            color: #b08d57;
            font-size: 36px;
            margin-bottom: 14mm;
        }

        .eyebrow {
            color: #a17b42;
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 8mm;
        }

        h1 {
            font-size: 44px;
            color: #26354a;
            margin: 0 0 14mm;
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        .intro {
            font-size: 15px;
            color: #6b7280;
            margin-bottom: 8mm;
        }

        .student-name {
            font-size: 30px;
            font-weight: bold;
            color: #a17b42;
            margin: 0 0 8mm;
            word-wrap: break-word;
        }

        .description {
            font-size: 15px;
            color: #6b7280;
            margin-bottom: 6mm;
        }

        .course-name {
            font-size: 24px;
            font-weight: bold;
            color: #26354a;
            margin: 0 0 14mm;
            word-wrap: break-word;
        }

        .divider {
            width: 60px;
            border-top: 2px solid #b08d57;
            margin: 0 auto 12mm;
        }

        .score-label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4mm;
        }

        .score {
            font-size: 22px;
            font-weight: bold;
            color: #26354a;
            margin-bottom: 14mm;
        }

        .date {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 14mm;
        }

        .footer {
            color: #a17b42;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="frame-outer"></div>
    <div class="frame-inner"></div>

    <div class="content">
        <table class="layout">
            <tr>
                <td>
                <div class="text-wrap">

                    <div class="ornament">✦</div>

                    <div class="eyebrow">Potwierdzenie osiągnięcia</div>

                    <h1>Certyfikat</h1>

                    <div class="intro">Niniejszym potwierdza się, że</div>

                    <div class="student-name">{{ $user->name }}</div>

                    <div class="description">pomyślnie ukończył(a) kurs</div>

                    <div class="course-name">{{ $course->title }}</div>

                    <div class="divider"></div>

                    <div class="score-label">Średni wynik z wymaganych egzaminów</div>

                    <div class="score">
                        {{ $averageScore !== null ? number_format($averageScore, 2, ',', ' ') . '%' : 'Nie dotyczy' }}
                    </div>

                    <div class="date">
                        Data ukończenia:
                        <strong>
                            {{ $completedAt ? \Carbon\Carbon::parse($completedAt)->format('d.m.Y') : '—' }}
                        </strong>
                    </div>

                    <div class="footer">Certyfikat ukończenia kursu</div>

                </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>