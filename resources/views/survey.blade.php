<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Satisfaction Measurement</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/ched-logo.png') }}" type="image/png">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="max-w-5xl mx-auto mt-10 bg-white rounded-lg shadow-md p-8">
    <h1 class="text-2xl font-bold text-center text-blue-800 mb-6">
        CHEDRO5: Client Satisfaction Questionnaire
    </h1>

    <form id="surveyForm" action="{{ url('/submit-survey/' . $client->id) }}" method="POST">
        @csrf

        @php 
            $allQuestions = collect($questions); 
            $emojiMap = [
                0 => '🚫',
                1 => '😠',
                2 => '😐',
                3 => '🙂',
                4 => '😃',
                5 => '🤩',
            ];
        @endphp

        <!-- SURVEY SECTION -->
        <div id="surveySection">
            @foreach($allQuestions->filter(fn($q) => !isset($q['type']) || $q['type'] !== 'rating') as $index => $question)
                <div class="border-b pb-4 mb-6 hover:bg-blue-50 transition rounded-lg p-2">
                    <p class="font-semibold mb-3">{{ $index + 1 }}. {{ $question['text'] }}</p>

                    <input type="hidden" name="question[{{ $index }}]" value="{{ $question['text'] }}">
                    <input type="hidden" name="answer[{{ $index }}]" value="single">

                    <div class="space-y-2">
                        @foreach ($question['options'] as $option)
                            <label class="flex items-center space-x-2 cursor-pointer hover:text-blue-700 transition">
                                <input type="radio" name="answer[{{ $index }}]" value="{{ $option }}" class="text-blue-600 rounded" required>
                                <span>{{ $option }}</span>
                            </label>
                        @endforeach

                        <!-- Optional Other -->
                        <div class="flex items-center space-x-2 mt-2">
                            <input type="radio" name="answer[{{ $index }}]" value="Other" class="text-blue-600 rounded cursor-pointer" onclick="toggleOtherInput({{ $index }})">
                            <label class="cursor-pointer">Other:</label>
                            <input type="text" name="other_answer[{{ $index }}]" id="other_input_{{ $index }}" class="border rounded px-2 py-1 w-full sm:w-1/2 hidden" placeholder="Please specify">
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="text-center mt-6">
                <button type="button" onclick="showRatings()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-md hover:shadow-lg transition transform hover:scale-105">
                    Next
                </button>
            </div>
        </div>

        <!-- RATINGS SECTION -->
        <div id="ratingsSection" class="hidden">
            <div class="mb-4">
                <p class="font-bold text-lg text-gray-800">Rate our Services</p>
                <p class="text-gray-700 mb-4">Click the emoji that best corresponds to your answer.</p>
            </div>

            <div class="overflow-x-auto mb-6">
                <table class="min-w-full border border-gray-300 text-center table-auto">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2 text-left">Statement</th>
                            @foreach($ratingOptions as $value => $label)
                                <th class="border px-2 py-2 hover:bg-blue-50 transition">
                                    <div class="flex flex-col justify-between h-full">
                                        <span>{{ $label }}</span>
                                        <span class="text-sm text-gray-600">({{ $value }})</span>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allQuestions->filter(fn($q) => isset($q['type']) && $q['type'] === 'rating') as $index => $question)
                            <tr class="border hover:bg-blue-50 transition">
                                <td class="border px-4 py-2 text-justify align-top">
                                    {{ $index + 1 }}. {{ $question['text'] }}
                                    <input type="hidden" name="question[{{ $index }}]" value="{{ $question['text'] }}">
                                    <input type="hidden" name="type[{{ $index }}]" value="rating">
                                </td>
                                @foreach($ratingOptions as $value => $label)
                                    <td class="border px-2 py-2 text-center align-middle w-1/12">
                                        <button type="button" 
                                                class="text-2xl emoji-btn opacity-30 hover:opacity-70 transition cursor-pointer"
                                                data-question="{{ $index }}"
                                                data-value="{{ $value }}">
                                            {!! $emojiMap[$value] !!}
                                        </button>
                                        <input type="radio" name="answer[{{ $index }}]" value="{{ $value }}" class="hidden" required>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-md hover:shadow-lg transition transform hover:scale-105">
                    Submit
                </button>
            </div>
        </div>

    </form>
</div>

<script>
function toggleOtherInput(index) {
    const input = document.getElementById(`other_input_${index}`);
    input.classList.toggle('hidden');
}

function showRatings() {
    document.getElementById('surveySection').classList.add('hidden');
    document.getElementById('ratingsSection').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Emoji selection
document.querySelectorAll('.emoji-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const questionIndex = this.getAttribute('data-question');
        const value = this.getAttribute('data-value');

        const radios = document.getElementsByName(`answer[${questionIndex}]`);
        radios.forEach(r => r.checked = r.value === value);

        // Reset opacity
        const allButtons = this.closest('tr').querySelectorAll('.emoji-btn');
        allButtons.forEach(b => b.style.opacity = '0.3');
        this.style.opacity = '1';
    });
});
</script>

</body>
</html>
