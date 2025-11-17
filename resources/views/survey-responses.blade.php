<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Responses - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/ched-logo.png') }}" type="image/png">
</head>
<body class="bg-gray-50 text-gray-800">

<div class="max-w-full mx-auto mt-10 bg-white rounded-lg shadow-md p-6 overflow-x-auto">
    <h1 class="text-2xl font-bold text-center text-blue-800 mb-6">
        CHEDRO5: Survey Responses (Admin View)
    </h1>

    <table class="min-w-full border border-gray-300 text-left">
        <thead class="bg-gray-100">
            <tr>
                {{-- Static client columns --}}
                <th class="border px-4 py-2 text-center font-bold">Client ID</th>
                <th class="border px-4 py-2 text-center font-bold">Email</th>
                <th class="border px-4 py-2 text-center font-bold">Contact Number</th>
                <th class="border px-4 py-2 text-center font-bold">Sex</th>
                <th class="border px-4 py-2 text-center font-bold">Region</th>
                <th class="border px-4 py-2 text-center font-bold">Client Type</th>
                <th class="border px-4 py-2 text-center font-bold">Survey Type</th>
                <th class="border px-4 py-2 text-center font-bold">Specific Service</th>
                <th class="border px-4 py-2 text-center font-bold">Date Submitted</th>

                {{-- Dynamic survey questions --}}
                @foreach($questionOrder as $question)
                    <th class="border px-4 py-2 text-center font-bold">{{ $question }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr class="border hover:bg-gray-50">
                    {{-- Client info --}}
                    <td class="border px-2 py-1 text-center">{{ $row['Client ID'] }}</td>
                    <td class="border px-2 py-1 text-left">{{ $row['Email'] }}</td>
                    <td class="border px-2 py-1 text-left">{{ $row['Contact Number'] }}</td>
                    <td class="border px-2 py-1 text-center">{{ $row['Sex'] }}</td>
                    <td class="border px-2 py-1 text-left">{{ $row['Region'] }}</td>
                    <td class="border px-2 py-1 text-left">{{ $row['Client Type'] }}</td>
                    <td class="border px-2 py-1 text-left">{{ $row['Survey Type'] }}</td>
                    <td class="border px-2 py-1 text-left">{{ $row['Specific Service'] }}</td>
                    <td class="border px-2 py-1 text-center">{{ $row['Date Submitted'] }}</td>

                    {{-- Survey responses --}}
                    @foreach($questionOrder as $question)
                        <td class="border px-2 py-1 text-left">
                            {{ $row[$question] ?? '' }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td class="border px-4 py-2 text-center" colspan="{{ 9 + count($questionOrder) }}">
                        No survey responses yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
