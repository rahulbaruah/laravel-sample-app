<x-emails.simple-layout :title="'New Grow With Us Message'">
    <p>Hello,</p>
    <p>You have received a new Grow With Us message:</p>
    <p><strong>Name:</strong> {{ $model->name }}</p>
    <p><strong>Email:</strong> {{ $model->email }}</p>
    <p><strong>Phone:</strong> {{ $model->phone }}</p>
    <p><strong>Business Details:</strong></p>
    <p>{!! $model->business_details !!}</p>
    <p><strong>Business Address:</strong></p>
    <p>{!! $model->business_address !!}</p>
    <p><strong>Website:</strong> {{ $model->website }}</p>
    <p><strong>Services:</strong></p>
    <p>{!! implode('<br/>', $model->services) !!}</p>
</x-emails.simple-layout>
