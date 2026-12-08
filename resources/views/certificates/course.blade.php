
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Certyfikat ukończenia kursu</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            background: #ffffff;
        }

        .certificate {
            width: 100%;
            height: 100%;
            min-height: 520px;
            border: 5px double #b08d57;
            padding: 35px 55px;
            text-align: center;
            position: relative;
        }

        .inner-border {
            border: 1px solid #d6bd91;
            height: 100%;
            min-height: 440px;
            padding: 30px;
        }

        .eyebrow {
            color: #a17b42;
            font-size: 13px;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 38px;
            color: #26354a;
            margin: 10px 0 25px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .intro {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 12px;
        }

        .student-name {
            font-size: 30px;
            font-weight: bold;
            color: #a17b42;
            margin: 15px 0;
        }

        .description {
            font-size: 15px;
            color: #6b7280;
            margin-top: 20px;
        }

        .course-name {
            font-size: 23px;
            font-weight: bold;
            color: #26354a;
            margin: 12px 0 25px;
        }

        .score {
            font-size: 14px;
            margin: 10px 0;
        }

        .footer {
            width: 100%;
            margin-top: 45px;
        }

        .footer td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
            font-size: 12px;
            color: #6b7280;
        }

        .signature-line {
            width: 220px;
            border-top: 1px solid #9ca3af;
            margin: 0 auto 10px;
        }

        .date {
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="inner-border">

            <div class="eyebrow">Potwierdzenie osiągnięcia</div>

            <h1>Certyfikat</h1>

            <div class="intro">
                Niniejszym potwierdza się, że
            </div>

            <div class="student-name">
                {{ $user->name }}
            </div>

            <div class="description">
                pomyślnie ukończył(a) kurs
            </div>

            <div class="course-name">
                {{ $course->title }}
            </div>

            <div class="score">
                Średni wynik z wymaganych egzaminów:
                <strong>
                    {{ $averageScore !== null ? number_format($averageScore, 2, ',', ' ') . '%' : 'Nie dotyczy' }}
                </strong>
            </div>

            <div class="date">
                Data ukończenia:
                <strong>
                    {{ $completedAt ? \Carbon\Carbon::parse($completedAt)->format('d.m.Y') : '—' }}
                </strong>
            </div>

            <table class="footer">
                <tr>
                    <td>
                        <div class="signature-line"></div>
                        Data wystawienia
                    </td>
                    <td>
                        <div class="signature-line"></div>
                        Podpis
                    </td>
                </tr>
            </table>

        </div>
    </div>
</body>
</html>
