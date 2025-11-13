<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Task;
use Illuminate\Support\Facades\Storage;
use App\Jobs\SendCommentNotification;


class CommentController extends Controller
{
    // POST /api/tasks/{task}/comments
    public function store(StoreCommentRequest $request, Task $task)
    {
        $data = $request->validated();

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            // store in S3 under "attachments/" folder
            $attachmentPath = $request->file('attachment')->store(
                'attachments',
                's3'
            );
        }

        $comment = $task->comments()->create([
            'user_id'         => $request->user()->id,
            'body'            => $data['body'],
            'attachment_path' => $attachmentPath,
        ]);

        // NEW: queue the email
        SendCommentNotification::dispatch($comment);

        // For Part 5 we will dispatch an email notification job here
        // SendCommentNotification::dispatch($comment);

        // Eager load user for the resource
        $comment->load('user');

        return new CommentResource($comment);
    }
}
