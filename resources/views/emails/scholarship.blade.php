<x-mail::message>
    # Dear {{ $student->guardian_name ?? 'Guardian' }},
    # Congratulations, {{ $student->full_name }}!

    We are thrilled to inform you that your child/ward, **{{ $student->full_name }}**, based on their outstanding academic performance (CGPA: **{{ number_format($student->cgpa, 2) }}**), is now eligible for the University Scholarship Program!

    This achievement is a testament to their hard work and dedication. Please contact the administrative department for the next steps regarding the scholarship award.

    <x-mail::button :url="config('app.url')">
        Login to Dashboard
    </x-mail::button>

    Best regards,<br>
    {{ config('app.name') }} Administration
</x-mail::message>