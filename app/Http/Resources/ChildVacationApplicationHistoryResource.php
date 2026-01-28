<?php

namespace App\Http\Resources;

class ChildVacationApplicationHistoryResource extends BaseApplicationResource
{
    protected function title(): string
    {
        return "Заявка на отдых для детей";
    }

    protected function fields(): array
    {
        return [
            $this->field('Ребёнок', $this->child_name),
            $this->field('Дата рождения', $this->child_birthdate),
            $this->field('Желаемый месяц', $this->desired_month),
            $this->field('Второй родитель', $this->second_parent_name),
            $this->field('Телефон', $this->second_parent_phone),
            $this->field('Хронические заболевания', $this->chronic_diseases_details),
            $this->field('Наблюдающий врач', $this->supervising_doctor),
            $this->field('Примечания', $this->important_notes),
        ];
    }
}