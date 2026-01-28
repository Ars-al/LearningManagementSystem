<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Completion - {{ $course->name }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            position: relative;
            width: 800px;
            /* A4 landscape approx width */
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            border: 10px solid #4e73df;
        }

        .inner-border {
            border: 2px solid #ddd;
            padding: 40px;
            height: 100%;
        }

        h1 {
            font-size: 48px;
            color: #4e73df;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        h2 {
            font-size: 24px;
            color: #555;
            margin-top: 0;
            font-weight: normal;
        }

        h3 {
            font-size: 32px;
            margin: 20px 0;
            color: #333;
            border-bottom: 2px solid #eee;
            display: inline-block;
            padding-bottom: 10px;
            min-width: 400px;
        }

        p {
            font-size: 18px;
            color: #666;
            margin: 10px 0;
        }

        .course-name {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            margin: 20px 0;
        }

        .footer {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 0 50px;
        }

        .signature,
        .date {
            text-align: center;
        }

        .line {
            border-top: 1px solid #333;
            width: 200px;
            margin-bottom: 10px;
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #4e73df;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
        }

        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
        }

        @media print {
            body {
                background-color: white;
                box-shadow: none;
            }

            .container {
                width: 100%;
                height: 100%;
                border: 5px solid #4e73df;
                /* Adjust for printer margins */
                box-shadow: none;
                page-break-after: always;
            }

            .print-btn,
            .back-btn {
                display: none;
            }

            @page {
                size: landscape;
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <a href="{{ route('student.dashboard') }}" class="back-btn">← Back to Dashboard</a>
    <button onclick="window.print()" class="print-btn">Print Certificate</button>

    <div class="container">
        <div class="inner-border">
            <h1>Certificate</h1>
            <h2>of Completion</h2>

            <p>This is to certify that</p>

            <h3>{{ $enrollment->student->name }}</h3>

            <p>has successfully completed the course</p>

            <div class="course-name">{{ $course->name }}</div>

            <p>on {{ \Carbon\Carbon::parse($enrollment->completed_at)->format('F d, Y') }}</p>

            <div class="footer">
                <div class="date">
                    <div class="line"></div>
                    <p>Date</p>
                </div>

                <div class="logo">
                    <!-- <img src="/logo.png" alt="LMS Logo" style="height: 60px;"> -->
                    <div style="font-size: 24px; font-weight: bold; color: #ccc;">LMS</div>
                </div>

                <div class="signature">
                    <div class="line"></div>
                    <p>Instructor: {{ $course->teacher->name }}</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>