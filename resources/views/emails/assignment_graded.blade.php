<!DOCTYPE html>
<html>

<head>
    <title>Assignment Graded</title>
</head>

<body style="font-family: Arial, sans-serif;">
    <h2>Hello {{ $submission->student->name }},</h2>
    <p>Your submission for the assignment <strong>{{ $submission->assignment->title }}</strong> has been graded.</p>

    <div style="background-color: #f8f9fc; padding: 15px; border-left: 4px solid #4e73df; margin: 20px 0;">
        <p><strong>Marks:</strong> {{ $submission->marks }} / {{ $submission->assignment->total_marks }}</p>
        @if($submission->feedback)
            <p><strong>Feedback:</strong> {{ $submission->feedback }}</p>
        @endif
    </div>

    <p>
        <a href="{{ route('student.assignments.show', $submission->assignment->id) }}"
            style="background-color: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">View
            Submission</a>
    </p>
    <p>Keep up the good work,<br>The LMS Team</p>
</body>

</html>