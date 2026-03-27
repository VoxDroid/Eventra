<x-mail::message>
# Event Status Update

We refer to your event submission for **{{ $eventTitle }}**.

Unfortunately, your event has been denied for the following reason:

> {{ $reason }}

If you believe this is an error, please contact support or revise the event details in your dashboard.

<x-mail::button :url="$eventUrl">
View Details
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
