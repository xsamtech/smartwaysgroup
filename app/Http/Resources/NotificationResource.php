<?php

namespace App\Http\Resources;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Notification */
class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'is_read' => $this->is_read,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'from_user_id' => $this->from_user_id,
            'to_user_id' => $this->to_user_id,
            'product_id' => $this->product_id,
            'post_id' => $this->post_id,
            'payment_id' => $this->payment_id,
        ];
    }
}
