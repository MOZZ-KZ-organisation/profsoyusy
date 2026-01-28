<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BayanulTourApplicationHistoryResource extends BaseApplicationResource
{
    protected function title(): string
    {
        return "Заявка на тур. базы Баянаул ID:{$this->id}";
    }

    protected function fields(): array
    {
        return [
            $this->field('Турбаза', $this->touristSpot->name),
            $this->field('Дата заезда', $this->arrival_date->toDateString()),
            $this->field('Количество ночей', $this->nights),
            $this->field('Класс номера', $this->room_class),
            $this->field('Питание (чел.)', $this->people_for_meals),
            $this->field('Транспорт', $this->transportation === 'bus' ? 'Автобус' : 'Свой'),
        ];
    }
}