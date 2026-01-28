<?php

namespace App\Http\Resources;

class ChildVacationApplicationHistoryResource extends BaseApplicationResource
{
    protected function title(): string
    {
        return "Заявка на отдых для детей ID:{$this->id}";
    }

    protected function fields(): array
    {
        return [
            $this->field('Ребёнок', $this->child_name),
            $this->field('Дата рождения', $this->child_birthdate),
            $this->field('Желаемый месяц', $this->desired_month),
            $this->field('Второй родитель', $this->second_parent_name),
            $this->field('Телефон', $this->second_parent_phone),
        ];
    }
}