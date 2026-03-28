<x-mail::message>
# New Comment on Your Event

**{{ $comment->user->name }}** has commented on your event: **{{ $comment->event->title }}**.

> {{ $comment->content }}

<x-mail::button :url="url('/events/' . $comment->event->slug . '#comment-' . $comment->id)">
View Comment
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
