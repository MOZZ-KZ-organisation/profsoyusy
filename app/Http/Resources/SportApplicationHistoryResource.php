<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SportApplicationHistoryResource extends BaseApplicationResource
{
    protected function title(): string
    {
        return "Заявка на спорт ID:{$this->id}";
    }

    protected function fields(): array
    {
        return [
            $this->field('Вид спорта', $this->sportType->name),
            $this->field('Дата рождения', $this->birth_date),
            $this->field('Рост', $this->height),
            $this->field('Вес', $this->weight),
            $this->field('Предыдущий спорт', $this->previous_sport),
            $this->field(
                'Опыт',
                "{$this->years_experience} лет {$this->months_experience} месяцев"
            ),
            $this->field('Возраст начала', $this->start_age),
            $this->field('Достижения', $this->achievements),
        ];
    }
}