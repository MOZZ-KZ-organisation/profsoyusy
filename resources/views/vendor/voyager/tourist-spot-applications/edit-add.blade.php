@extends('voyager::master')

@section('page_title', 'Ответ на заявку')

@section('content')

<div class="page-content container-fluid">

    <div class="panel panel-bordered">

        <div class="panel-heading">
            <h3 class="panel-title">Ответ на заявку</h3>
        </div>

        <div class="panel-body">

            <div style="margin-bottom:25px; font-size:16px;">

                <p><strong>Пользователь:</strong>
                    {{ $dataTypeContent->user->name ?? '-' }}
                </p>

                <p><strong>Место отдыха:</strong>
                    {{ $dataTypeContent->touristSpot->name ?? '-' }}
                </p>

                <p><strong>Дата заезда:</strong>
                    {{ $dataTypeContent->schedule->arrival_date ?? '-' }}
                    {{ $dataTypeContent->schedule->arrival_time ?? '' }}
                </p>

                <p><strong>Дата выезда:</strong>
                    {{ $dataTypeContent->schedule->departure_date ?? '-' }}
                    {{ $dataTypeContent->schedule->departure_time ?? '' }}
                </p>

                <p><strong>Количество номеров:</strong>
                    {{ $dataTypeContent->schedule->number_of_rooms ?? '-' }}
                </p>

            </div>

            <form id="statusForm" method="POST"
                action="{{ route('voyager.' . $dataType->slug . '.update', $dataTypeContent->id) }}">

                @csrf
                @method("PUT")

                <input type="hidden" name="status" id="statusInput">
                <input type="hidden" name="response_comment" id="commentInput">

                <div style="display:flex; gap:20px;">

                    <button type="button"
                            class="btn btn-success btn-lg"
                            onclick="setStatus('completed')">
                        Забронировано
                    </button>

                    <button type="button"
                            class="btn btn-warning btn-lg"
                            onclick="setStatus('rejected')">
                        Отклонено
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>

function setStatus(status){

    let comment = '';

    if(status === 'completed'){
        comment = 'Ваш номер (дом) забронирован. Вы должны явиться для оформления путевки за 10 дней до даты заезда в Профсоюз.';
    }

    if(status === 'rejected'){
        comment = 'Ваша бронь не может быть предоставлена в связи с отсутствием свободных номеров (домов) на указанную дату. Пересмотрите дату либо свяжитесь с нами.';
    }

    document.getElementById('statusInput').value = status;
    document.getElementById('commentInput').value = comment;

    document.getElementById('statusForm').submit();
}

</script>

@stop