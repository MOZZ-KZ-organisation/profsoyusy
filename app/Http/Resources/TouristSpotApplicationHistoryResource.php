<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TouristSpotApplicationHistoryResource extends BaseApplicationResource
{
    protected function title(): string
    {
        return "Заявка на отдых";
    }

    protected function fields(): array
    {
        return [
            $this->field('Туристическая база', $this->touristSpot->name),
            $this->field(
                'Дата заезда',
                optional($this->schedule)->arrival_date
            ),
            $this->field('Сотрудник', $this->employee),
            $this->field('Самостоятельный проезд', $this->is_self_transport ? 'Да' : 'Нет'),
            $this->field('Скидка', $this->discount),
            $this->field('Комментарий', $this->response_comment),
        ];
    }
}