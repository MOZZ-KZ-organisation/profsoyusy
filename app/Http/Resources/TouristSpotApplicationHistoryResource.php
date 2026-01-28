<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TouristSpotApplicationHistoryResource extends BaseApplicationResource
{
    protected function title(): string
    {
        return "Заявка на отдых ID:{$this->id}";
    }

    protected function fields(): array
    {
        return [
            $this->field('Туристическая база', $this->touristSpot->name),
            $this->field('Сотрудник', $this->employee),
            $this->field('Самостоятельный проезд', $this->is_self_transport ? 'Да' : 'Нет'),
            $this->field('Скидка', $this->discount),
        ];
    }
}