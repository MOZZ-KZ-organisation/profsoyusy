@extends('voyager::master')

@section('content')
<div class="container">
    <h1 class="page-title"><i class="voyager-eye"></i> Просмотр анкеты</h1>
    <div class="panel">
        <div class="panel-body">
            <h3>{{ $survey->title }}</h3>
            <p><strong>Дата создания:</strong> {{ $survey->created_at->format('d.m.Y H:i') }}</p>

            <h4>Вопросы:</h4>
            @php
                $questions = json_decode($survey->questions, true);
            @endphp

            @if ($questions)
                <ul>
                    @foreach ($questions as $q)
                        <li>
                            <strong>{{ $q['question'] }}</strong>
                            <ul>
                                @foreach ($q['options'] as $option)
                                    <li>{{ $option }}</li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            @endif

            <h4>Изображения:</h4>
            @php
                $images = json_decode($survey->images, true);
            @endphp

            @if ($images)
                @foreach ($images as $image)
                    <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" width="100">
                @endforeach
            @else
                <p>Нет изображений</p>
            @endif
        </div>
    </div>
</div>
@endsection
