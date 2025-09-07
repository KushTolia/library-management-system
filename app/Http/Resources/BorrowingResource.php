<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowingResource extends JsonResource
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
            'status' => $this->status,
            'issue_date' => $this->issue_date->toIso8601String(),
            'due_date' => $this->due_date->toIso8601String(),
            'return_date' => $this->return_date?->toIso8601String(),
            'late_fee' => $this->late_fee ? number_format($this->late_fee, 2) : null,
            'book' => [
                'id' => $this->book->id,
                'title' => $this->book->title,
                'author' => $this->book->author->name,
            ],
            'issued_by' => $this->librarian->name,
        ];
    }
}