<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/ched-logo.png') }}" type="image/png">
    <style>
        /* Fade-in animation */
        .fade-in {
            opacity: 0;
            transform: translateY(-20px);
            animation: fadeIn 1s forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen">
    <div class="bg-white p-10 rounded-lg shadow-md text-center max-w-md fade-in">
        <!-- Checkmark Icon -->
        <div class="mx-auto w-16 h-16 mb-4 flex items-center justify-center rounded-full bg-green-100">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-3xl font-bold mb-4 text-green-700">Thank You!</h1>
        <p class="text-gray-700 mb-6">Your feedback has been successfully submitted.</p>

        <a href="{{ url('/') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-md hover:shadow-lg transition transform hover:scale-105">
            Back to Home
        </a>
    </div>
</body>
</html>
