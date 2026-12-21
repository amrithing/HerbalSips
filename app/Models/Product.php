<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_new' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function hasUploadedImage(): bool
    {
        return (bool) $this->image;
    }

    public function imageUrl(): string
    {
        if (! $this->image) {
            return '';
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/'.$this->image);
    }

    public function cardTone(): string
    {
        if ($this->card_tone) {
            return $this->card_tone;
        }

        $tones = ['#e7e7e1', '#e2e9e2', '#ece8da', '#e2e7dd'];

        return $tones[$this->id % count($tones)];
    }
}
