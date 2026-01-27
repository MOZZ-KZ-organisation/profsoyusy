@php
    $data = $data ?? $dataTypeContent ?? null;
    $answers = $data?->{$row->field} ?? [];
    $surveyQuestions = $data?->survey?->questions ?? [];
@endphp

@if(is_array($answers))
	<ul style="list-style-type: none; margin: 0; padding: 0;">
        @foreach($answers as $answer)
            @php
                $questionText = $surveyQuestions[$answer['question_id'] - 1]['question'] ?? 'Вопрос ' . $answer['question_id'];
            @endphp
            <li>
                <strong>{{ $questionText }}:</strong> {{ $answer['option'] }}
            </li>
        @endforeach
    </ul>
@else
    <em>Нет ответов</em>
@endif