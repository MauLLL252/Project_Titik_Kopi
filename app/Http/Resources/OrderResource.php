<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class OrderResource extends JsonResource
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
            'order_number' => $this->order_number,
            'status' => strtoupper($this->status),
            'order_type' => $this->order_type,
            'is_takeaway' => $this->table_id === null || $this->order_type === 'takeaway',
            'total_amount' => $this->total_amount,
            'customer_name' => $this->customer_name,
            'notes' => $this->notes,
            // Format waktu & tanggal sesuai instruksi
            'time' => Carbon::parse($this->created_at)->format('H:i') . ' WIB',
            'date' => Carbon::parse($this->created_at)->translatedFormat('d M Y'),
            
            // Eager Loaded Relations
            'table' => $this->whenLoaded('table', function () {
                return [
                    'id' => $this->table->id,
                    'table_number' => $this->table->table_number,
                ];
            }),
            'shift' => $this->whenLoaded('shift'),
            'user' => $this->whenLoaded('user'),
            'cashier_name' => $this->user ? $this->user->name : ($this->shift && $this->shift->user ? $this->shift->user->name : 'Sistem'),
            
            // Pertahankan items walau status BATAL untuk keperluan frontend
            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'menu_name' => $item->menu ? $item->menu->name : 'Unknown Item',
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal,
                        'notes' => $item->notes,
                    ];
                });
            }),
        ];
    }
}
