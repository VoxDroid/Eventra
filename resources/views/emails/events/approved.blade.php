<x-mail::message>
# Event Approved

Congratulations! Your event **{{ $eventTitle }}** has been approved by the administration.

You can now start managing your event and registrations through the dashboard.

<x-mail::button :url="$eventUrl">
View Event
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
