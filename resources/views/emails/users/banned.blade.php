<x-mail::message>
# Account Suspension Notification

Your account on **{{ config('app.name') }}** has been suspended.

**Reason:**
{{ $reason }}

If you believe this was a mistake, please contact our support team.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
