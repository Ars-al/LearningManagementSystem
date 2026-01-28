<!DOCTYPE html>
<html>

<head>
    <title>Enrollment Confirmation</title>
</head>

<body style="font-family: Arial, sans-serif;">
    <h2>Hello {{ $student->name }},</h2>
    <p>You have successfully enrolled in the course: <strong>{{ $course->name }}</strong>.</p>
    <p>You can start learning right away!</p>
    <p>
        <a href="{{ route('student.courses.show', $course->id) }}"
            style="background-color: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Go
            to Course</a>
    </p>
    <p>Happy Learning,<br>The LMS Team</p>
</body>

</html>