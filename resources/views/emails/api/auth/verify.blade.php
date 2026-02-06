<x-emails.message :message="$message">
    <p class="main_content">
        <h2>Hi {{ $userName ?? 'there' }},</h2>
        <p>Use the verification code below to confirm your email address for your {{ config('settings.app_name') }} account:</p>
        <h4>{{$pin}}</h4>
        <p>This code will expire in 15 minutes.</p>
        <p>If you didn’t request this verification, you can safely ignore this email and no further action is required.</p>
        <br>
        Thanks,<br>
        Team {{ config('settings.app_name') }}
    </p>
</x-emails.message>
