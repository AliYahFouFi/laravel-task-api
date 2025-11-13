@component('mail::message')
# New Comment on Your Task

**Task:** {{ $comment->task->title }}

**Comment by:** {{ $comment->user->name }}

> {{ $comment->body }}

Thanks,
{{ config('app.name') }}
@endcomponent
