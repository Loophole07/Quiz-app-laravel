<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz - {{ $category }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .option-unanswered { border-color: #f87171; background-color: #fee2e2; }
        .option-correct { border-color: #22c55e; background-color: #d1fae5; }
        .option-wrong { border-color: #f87171; background-color: #fee2e2; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-3xl bg-white rounded-xl shadow-xl p-6">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Category: {{ $category }}</h1>
        <span class="text-red-600 font-bold text-lg" id="timer">2:00</span>
    </div>

    <div class="w-full bg-gray-300 h-4 rounded-lg mb-6">
        <div id="progressBar" class="bg-blue-600 h-4 rounded-lg" style="width: 100%;"></div>
    </div>

    <p class="mb-4 text-gray-700">Welcome, <b>{{ session('username') }}</b>! Answer the questions below:</p>

    <form id="quizForm">
        @csrf

        @foreach($questions as $index => $q)
            <div class="mb-6 p-4 bg-gray-50 rounded-lg shadow-sm border border-gray-200 question-box" data-index="{{ $index }}">
                <h2 class="font-semibold text-gray-800 mb-3">{{ $index+1 }}. {{ $q['question'] }}</h2>

                <div class="space-y-2">
                    @foreach($q['options'] as $i => $option)
                        <label class="flex items-center p-2 rounded-lg border border-gray-300 cursor-pointer option-label hover:bg-blue-50">
                            <input type="radio" name="answer_{{ $index }}" value="{{ $i }}" class="mr-3">
                            <span class="text-gray-700">{{ $option }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex justify-between">
            <button type="button" id="showAnswersBtn" class="bg-green-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-green-700">Show Answers</button>
            <button type="button" id="finishBtn" class="bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-blue-700">Finish Quiz</button>
        </div>
    </form>

    <div id="scoreBox" class="mt-4 text-center hidden">
        <h2 class="text-xl font-bold text-blue-600">Your Score: <span id="scoreDisplay"></span></h2>
    </div>

</div>

<script>
    let totalTime = 120;
    let timeLeft = totalTime;
    let timerInterval;

    function startTimer() {
        const timerEl = document.getElementById("timer");
        const progressBar = document.getElementById("progressBar");

        timerInterval = setInterval(() => {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            timerEl.innerText = minutes + ":" + seconds;

            progressBar.style.width = (timeLeft / totalTime * 100) + "%";

            if(timeLeft <= 0){
                clearInterval(timerInterval);
                showAnswers();
            }
            timeLeft--;
        }, 1000);
    }

    function showAnswers(){
        const answers = @json(array_column($questions,'answer'));
        let score = 0;

        document.querySelectorAll('.question-box').forEach(qBox => {
            let index = qBox.dataset.index;
            let correct = answers[index];
            let selected = document.querySelector(`input[name="answer_${index}"]:checked`);

            qBox.querySelectorAll('input[type="radio"]').forEach((input,i)=>{
                let label = input.parentElement;
                if(i==correct) label.classList.add('option-correct');
                if(selected && input.checked && input.value!=correct) label.classList.add('option-wrong');
            });

            if(selected && parseInt(selected.value) === correct) score++;
        });

        document.getElementById('scoreDisplay').innerText = score + " / " + answers.length;
        document.getElementById('scoreBox').classList.remove('hidden');

        // Disable all inputs
        document.querySelectorAll('input[type="radio"]').forEach(i => i.disabled = true);
    }

    document.getElementById('showAnswersBtn').addEventListener('click', showAnswers);

    document.getElementById('finishBtn').addEventListener('click', ()=>{
        // Manually submit the score to the result page
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('quiz.submit') }}";

        form.innerHTML = `@csrf`;

        document.querySelectorAll('.question-box').forEach(qBox=>{
            let index = qBox.dataset.index;
            let selected = document.querySelector(`input[name="answer_${index}"]:checked`);
            let input = document.createElement('input');
            input.type = 'hidden';
            input.name = `answer_${index}`;
            input.value = selected ? selected.value : '';
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
    });

    window.onload = startTimer;

</script>

</body>
</html>
