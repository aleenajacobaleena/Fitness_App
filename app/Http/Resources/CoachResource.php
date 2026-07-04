<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class CoachResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'coachId' => $this->id,
            'name' => $this->name,
            'image' => $this->getImageUrl(),
            'specialities' => $this->specialities,
            'philosophyQuote' => $this->philosophy_quote,
            'sessionsRemaining' => $this->sessions_remaining,
        ];
    }

    private function getImageUrl()
    {
        $path = "storage/coaches/{$this->id}.jpg";

        return file_exists(public_path($path))
            ? asset($path)
            : asset('storage/coaches/default.jpg'); 
    }
}