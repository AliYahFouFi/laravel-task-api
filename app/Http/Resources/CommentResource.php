<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CommentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'body'           => $this->body,
            'attachment_url' => $this->attachment_path
                ? Storage::disk('s3')->url($this->attachment_path)
                : null,
            'user'           => [
                'id'   => $this->user->id,
                'name' => $this->user->name,
            ],
            'created_at'     => $this->created_at?->toDateTimeString(),
        ];
    }
}
