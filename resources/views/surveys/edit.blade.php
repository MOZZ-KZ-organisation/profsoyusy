@extends('voyager::master')

@section('content')
<div class="container">
    <h1 class="page-title"><i class="voyager-edit"></i> Редактировать анкету</h1>
    <div class="panel">
        <div class="panel-body">
            <form action="{{ route('surveys.update', $survey) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Название анкеты</label>
                    <input type="text" name="title" class="form-control" value="{{ $survey->title }}" required>
                </div>

                <div id="questionsContainer">
                    <h3 class="title">Вопросы</h3>
                    @php
                        $questions = json_decode($survey->questions, true);
                    @endphp

                    @if ($questions)
                        @foreach ($questions as $index => $q)
                            <div class="form-group border p-3 mb-3">
                                <label>Вопрос</label>
                                <input type="text" name="questions[{{ $index }}][question]" class="mb-2 form-control question-input" value="{{ $q['question'] }}" required>

                                <div class="optionsContainer">
                                    @foreach ($q['options'] as $optionIndex => $option)
                                        <div class="input-group mt-2">
                                            <input type="text" name="questions[{{ $index }}][options][]" class="form-control" value="{{ $option }}" required>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-danger removeOptionBtn"><i class="voyager-trash"></i></button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" class="btn btn-secondary btn-add-new mt-2 addOptionBtn">
                                    <i class="voyager-plus"></i> <span>Добавить вариант ответа</span>
                                </button>
                                <button type="button" class="btn btn-danger mt-2 removeQuestionBtn">
                                    <i class="voyager-trash"></i> Удалить вопрос
                                </button>
                            </div>
                        @endforeach
                    @endif
                </div>

                <button type="button" class="btn btn-primary mt-2" id="addQuestionBtn">
                    <i class="voyager-plus"></i> <span>Добавить вопрос</span>
                </button>

                <div class="form-group mt-4">
                    <label>Загрузить новые фото</label>
                    <input type="file" name="images[]" id="imageUpload" class="form-control" multiple>
                </div>

                <h4>Текущие изображения:</h4>
                @php
                    $images = json_decode($survey->images, true);
                @endphp

                @if ($images)
                    <div id="existingImages">
                        @foreach ($images as $image)
                            <div class="d-inline-block position-relative m-1">
                                <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" width="100">
                                <button type="button" class="btn btn-danger btn-sm position-absolute" style="top: 5px; right: 5px;" onclick="removeExistingImage('{{ $image }}')">✖</button>
                            </div>
                        @endforeach
                    </div>
                @endif

                <input type="hidden" name="remove_images" id="removeImages" value="">

                <button type="submit" class="btn btn-success mt-3">Сохранить изменения</button>
                <a href="{{ route('surveys.index') }}" class="btn btn-secondary mt-3">Отмена</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let removeImages = [];

    document.querySelectorAll(".removeOptionBtn").forEach(btn => {
        btn.addEventListener("click", function () {
            this.closest(".input-group").remove();
        });
    });

    document.getElementById("addQuestionBtn").addEventListener("click", function () {
        const questionIndex = document.querySelectorAll(".form-group.border").length;
        const questionDiv = document.createElement("div");
        questionDiv.classList.add("form-group", "border", "p-3", "mb-3");
        questionDiv.innerHTML = `
            <label>Вопрос</label>
            <input type="text" name="questions[${questionIndex}][question]" class="mb-2 form-control question-input" required>
            <div class="optionsContainer"></div>
            <button type="button" class="btn btn-secondary btn-add-new mt-2 addOptionBtn">
                <i class="voyager-plus"></i> <span>Добавить вариант ответа</span>
            </button>
            <button type="button" class="btn btn-danger mt-2 removeQuestionBtn">
                <i class="voyager-trash"></i> Удалить вопрос
            </button>
        `;
        document.getElementById("questionsContainer").appendChild(questionDiv);

        questionDiv.querySelector(".addOptionBtn").addEventListener("click", function () {
            addOption(questionDiv, questionIndex);
        });

        questionDiv.querySelector(".removeQuestionBtn").addEventListener("click", function () {
            questionDiv.remove();
        });

        addOption(questionDiv, questionIndex);
    });

    function addOption(questionDiv, questionIndex) {
        const optionsContainer = questionDiv.querySelector(".optionsContainer");
        const optionDiv = document.createElement("div");
        optionDiv.classList.add("input-group", "mt-2");
        optionDiv.innerHTML = `
            <input type="text" name="questions[${questionIndex}][options][]" class="form-control" placeholder="ответ" required>
            <div class="input-group-append">
                <button type="button" class="btn btn-danger removeOptionBtn"><i class="voyager-trash"></i></button>
            </div>
        `;
        optionsContainer.appendChild(optionDiv);
        optionDiv.querySelector(".removeOptionBtn").addEventListener("click", function () {
            optionDiv.remove();
        });
    }

    window.removeExistingImage = function(image) {
        removeImages.push(image);
        document.getElementById("removeImages").value = JSON.stringify(removeImages);
    }
    document.getElementById("editSurveyForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const updateBtn = document.getElementById("updateBtn");
    const updateText = document.getElementById("updateText");
    const loadingSpinner = document.getElementById("loadingSpinner");

    updateBtn.disabled = true;
    updateText.textContent = "Сохранение...";
    loadingSpinner.classList.remove("d-none");

    const formData = new FormData(this);

    fetch("{{ route('surveys.update', $survey->id) }}", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        window.location.href = "{{ route('surveys.show', $survey->id) }}";
    })
    .catch(error => console.error("Ошибка:", error));
});

});
</script>
@endsection
