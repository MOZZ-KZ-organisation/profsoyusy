<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

abstract class BaseApplicationResource extends JsonResource
{
    abstract protected function title(): string;
    abstract protected function fields(): array;

    public function toArray($request): array
    {
        return [
            'title' => $this->title() . " ID:{$this->id}",
            'status' => $this->status_label,
            'created_at' => $this->created_at->toDateString(),
            'fields' => $this->fields(),
        ];
    }

    protected function field(string $label, $value): array
    {
        return [
            'label' => $label,
            'value' => $value,
        ];
    }
}
