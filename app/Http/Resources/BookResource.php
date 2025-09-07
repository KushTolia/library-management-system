<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'publication_year' => $this->publication_year,
            'author' => $this->author->name,
            'genre' => $this->genre->name,
            'total_copies' => $this->total_copies,
            
            // FIX: Add the missing 'available_copies' field
            'available_copies' => $this->available_copies,

            'cover_image_url' => $this->cover_image_path ? url('storage/' . $this->cover_image_path) : null,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}