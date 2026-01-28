<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SanatoriumApplicationHistoryResource extends BaseApplicationResource
{
    protected function title(): string
    {
        return "Заявка на санаторно-курортное лечение ID:{$this->id}";
    }

    protected function fields(): array
    {
        return [
            $this->field('Дата рождения', $this->birth_date),
            $this->field('Планируемая дата', $this->planned_date),
            $this->field('Количество дней', $this->days),
            $this->field('Диагноз', $this->diagnosis),
            $this->field('Санаторий', $this->sanatorium?->name),
        ];
    }
}