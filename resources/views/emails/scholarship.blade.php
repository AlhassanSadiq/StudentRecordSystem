<x-mail::message>
    # Congratulations, {{ $student->full_name }}!

    We are thrilled to inform you that, based on your outstanding academic performance (CGPA: **{{ number_format($student->cgpa, 2) }}**), you are now eligible for the University Scholarship Program!

    Your hard work and dedication have paid off. Please contact the administrative department for the next steps regarding your scholarship award.

    <x-mail::button :url="config('app.url')">
        Login to Dashboard
    </x-mail::button>

    Best regards,<br>
    {{ config('app.name') }} Administration
</x-mail::message>