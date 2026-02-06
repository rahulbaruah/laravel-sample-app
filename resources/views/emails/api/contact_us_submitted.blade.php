<x-emails.simple-layout :title="'New Contact Us Message'">
    <p>Hello,</p>
    <p>You have received a new message from the contact us form:</p>
    <p><strong>Name:</strong> {{ $contactUsMessage->name }}</p>
    <p><strong>Email:</strong> {{ $contactUsMessage->email }}</p>
    <p><strong>Phone:</strong> {{ $contactUsMessage->phone }}</p>
    <p><strong>Message:</strong></p>
    <p>{!! $contactUsMessage->message !!}</p>
</x-emails.simple-layout>
