<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries Section</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/ched-logo.png') }}" type="image/png">
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen">
    <div class="bg-white p-10 rounded-lg shadow-md text-center max-w-md">
        <h1 class="text-3xl font-bold mb-4 text-blue-700">Inquiries Section</h1>
        <p class="text-gray-700 mb-6">Please provide your inquiries below before proceeding to the survey.</p>
        
        <form action="{{ route('inquiries.store', $client) }}" method="POST">
            @csrf
            <textarea 
                name="inquiry_details" 
                class="w-full h-40 border border-gray-300 rounded-lg px-3 py-2 mb-4 resize-y text-justify" 
                placeholder="Your inquiry..." 
                required
            ></textarea>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-md hover:shadow-lg transition transform hover:scale-105">
                Proceed
            </button>
        </form>
    </div>
</body>
</html>
