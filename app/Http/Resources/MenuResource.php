<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MenuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Generate valid URL for image, or placeholder if null
        $imageUrl = $this->image_path 
            ? asset('storage/' . $this->image_path) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=f4eceb&color=271310&size=400';

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            // Keep price as pure numeric for frontend formatting
            'price' => (float) $this->price,
            'discount' => (int) $this->discount,
            'stock' => (int) $this->stock,
            // Cast to pure boolean
            'is_available' => (bool) $this->is_available,
            'image_url' => $imageUrl,
            
            // Nested Category
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                ];
            }),
        ];
    }
}
