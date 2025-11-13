<?php

namespace App\Jobs;

use App\Mail\CommentAddedMail;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendCommentNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Comment $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    public function handle(): void
    {
        // Reload with needed relationships
        $comment = $this->comment->fresh(['task.user', 'user']);

        $taskOwner = $comment->task->user;

        Mail::to($taskOwner->email)->send(new CommentAddedMail($comment));
    }
}
