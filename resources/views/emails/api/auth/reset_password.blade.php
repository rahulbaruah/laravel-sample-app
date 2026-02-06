<x-emails.message :message="$message">
    <p class="main_content">
        Your six-digit PIN is <h4>{{$pin}}</h4>
        <p>Please do not share your One Time Pin With Anyone. You made a request to reset your password. Please discard if this wasn't you.</p>

        <br>
        <br>
        <br>
        <br>
        <br>
        Thanks,<br>
        {{ config('settings.app_name') }}
    </p>
</x-emails.message>
