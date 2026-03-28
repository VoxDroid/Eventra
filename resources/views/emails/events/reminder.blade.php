<x-mail::message>
# Upcoming Event Reminder

Your event **{{ $event->title }}** is coming up!

**Date:** {{ $event->start_date->format('M d, Y h:ia') }}
**Venue:** {{ $event->venue->name }}

<x-mail::button :url="url('/events/' . $event->slug)">
View Event Details
</x-mail::button>

We hope to see you there!

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
