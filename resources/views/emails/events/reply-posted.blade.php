<x-mail::message>
# New Reply to Your Comment

**{{ $reply->user->name }}** replied to your comment on **{{ $reply->event->title }}**.

> {{ $reply->content }}

<x-mail::button :url="url('/events/' . $reply->event->slug . '#comment-' . $reply->id)">
View Reply
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
