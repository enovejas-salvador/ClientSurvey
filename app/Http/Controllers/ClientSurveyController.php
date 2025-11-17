<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use App\Models\SurveyResponse;
use Illuminate\Support\Facades\Mail;

class ClientSurveyController extends Controller
{
    // Landing page: choose Inquiries or Services
    public function choosePage()
    {
        return view('choose');
    }

    // Store client info and redirect to survey
    public function storeClient(Request $request)
    {

        $validated = $request->validate([
            'choice' => 'required|in:Inquiries,Services',
            'specific_service' => $request->choice === 'Services' ? 'required|string|max:255' : 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20',
            'sex' => 'required|string',
            'age' => 'required|integer|min:1|max:120',
            'region' => 'required|string',
            'client_type' => 'required|in:Citizen,Business,Government',
        ]);

        $client = Client::create($validated);

        // Redirect based on choice
        if ($request->choice === 'Inquiries') {
            return redirect()->route('inquiries.show', $client);
        } else {
            return redirect()->route('survey.show', $client);
        }
    }

    // Show survey form
    public function showSurvey(Client $client)
    {
        $ratingOptions = [
            5 => 'Strongly Agree',
            4 => 'Agree',
            3 => 'Neither Agree or Disagree',
            2 => 'Disagree',
            1 => 'Strongly Disagree',
            0 => 'Not Applicable',
        ];

        $questions = [
            [
                'text' => 'CC1: Which of the following best describes your awareness of the CC?',
                'options' => ['I know what a CC is and I saw this office’s CC.',
                    'I know what a CC is but I did NOT see this office’s CC.',
                    'I learned of the CC only when I saw this office’s CC',
                    'I do not know what a CC is and I did not see one in this office. (Answer ‘NA’ on CC2 and CC3)'],
            ],
            [
                'text' => 'CC2: If aware of CC (answered 1-3 in CC1), would you say that the C of this office was…',
                'options' => ['Easy to see', ' Somewhat easy to see', 'Difficult to see', 'Not visible at all', 'N/A'],
            ],
            [
                'text' => 'CC3: If aware of CC (answered options 1-3 in CC1), how much did the CC help you in your transaction?',
                'options' => ['Helped very much', ' Somewhat helped', 'Did not help', 'N/A'],
            ],
            [
                'text' => 'I am satisfied with the service that I availed.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'I spent a reasonable amount of time for my transaction.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'The office followed the transaction’s requirements and steps based on the information provided.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'The steps (including payment) I needed to do for my transaction were easy and simple.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'I easily found information about my transaction from the office or its website.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'I paid a reasonable amount of fees for my transaction.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'I feel the office was fair to everyone, or walang palakasan, during my transaction.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'I was treated courteously by the staff, and (if asked for help) the staff was helpful.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
            [
                'text' => 'I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.',
                'options' => $ratingOptions,
                'type' => 'rating',
            ],
        ];

        return view('survey', compact('client', 'questions', 'ratingOptions'));
    }

    // Store survey answers
    public function storeSurvey(Request $request, Client $client)
    {
        $questions = $request->input('question');
        $answers = $request->input('answer');
        $types = $request->input('type');
        $otherAnswers = $request->input('other_answer');

        foreach ($questions as $i => $q) {
            $type = $types[$i] ?? 'checkbox';
            $answerValue = $answers[$i] ?? null;
            $otherAnswer = $otherAnswers[$i] ?? null;

            // Determine answer string
            if ($otherAnswer && $otherAnswer !== '') {
                $answerString = 'Other: ' . $otherAnswer;
            } else {
                $answerString = $answerValue;
            }

            // Determine rating value
            $rating = $type === 'rating' ? $answerValue : null;

            SurveyResponse::create([
                'client_id' => $client->id,
                'question' => $q,
                'answer' => $answerString,
                'rating' => $rating,
            ]);
        }


        return redirect()->route('thankyou')->with('success', 'Survey submitted successfully!');
    }




    public function storeInquiries(Request $request, Client $client)
    {
        $validated = $request->validate([
            'inquiry_details' => 'required|string|max:2000',
        ]);

        // Store the inquiry
        \App\Models\Inquiry::create([
            'details' => $validated['inquiry_details'],
            'client_id' => $client->id,
        ]);

        $formattedContact = '+63' . ltrim($client->contact_number, '0');
        // Public URL for CHED logo
        $logoUrl = 'https://i.imgur.com/jn01h3h.png'; // Ensure 'public/images/ched-logo.png' exists

        // HTML content
        $htmlContent = "
        <div style='font-family: Arial, sans-serif; line-height:1.6; color: #333; max-width:600px; margin:auto; border:1px solid #ddd; padding:20px; border-radius:10px;'>
            <div style='text-align:center; margin-bottom:20px;'>
                <img src='{$logoUrl}' alt='CHED Logo' style='height:80px;'/>
                <h2 style='color:#004aad;'>New Client Inquiry</h2>
            </div>
            <p><strong>Client ID:</strong> {$client->id}</p>
            <p><strong>Email:</strong> {$client->email}</p>
            <p><strong>Contact:</strong> {$formattedContact}</p>
            <p><strong>Type:</strong> {$client->choice}</p>
            <hr style='border:none; border-top:1px solid #ddd; margin:15px 0;'/>
            <p><strong>Inquiry Details:</strong></p>
            <p style='background:#f0f4ff; padding:10px; border-radius:5px; text-align:justify;'>{$validated['inquiry_details']}</p>
            <p style='margin-top:20px; font-size:12px; color:#777;'>This email was automatically generated by the CHED Client Inquiry System.</p>
        </div>
        ";

        // Send the email
        Mail::html($htmlContent, function ($message) use ($client) {
            $message->to('rodavlas.sajevone21@gmail.com')  // admin email
                    ->subject('New Client Inquiry')
                    ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // Redirect to survey after sending email
        return redirect()->route('survey.show', $client)
            ->with('success', 'Your inquiry has been submitted and emailed!');
    }



    public function showInquiries(Client $client)
    {
        return view('inquiries', compact('client'));
    }
    
    public function showSurveyResponsesAdmin()
    {
        $ratingMap = [
            5 => 'Strongly Agree',
            4 => 'Agree',
            3 => 'Neither Agree or Disagree',
            2 => 'Disagree',
            1 => 'Strongly Disagree',
            0 => 'Not Applicable',
        ];

        $questionOrder = [
            'CC1: Which of the following best describes your awareness of the CC?',
            'CC2: If aware of CC (answered 1-3 in CC1), would you say that the C of this office was…',
            'CC3: If aware of CC (answered options 1-3 in CC1), how much did the CC help you in your transaction?',
            'I am satisfied with the service that I availed.',
            'I spent a reasonable amount of time for my transaction.',
            'The office followed the transaction’s requirements and steps based on the information provided.',
            'The steps (including payment) I needed to do for my transaction were easy and simple.',
            'I easily found information about my transaction from the office or its website.',
            'I paid a reasonable amount of fees for my transaction.',
            'I feel the office was fair to everyone, or walang palakasan, during my transaction.',
            'I was treated courteously by the staff, and (if asked for help) the staff was helpful.',
            'I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.',
        ];

        $clients = Client::with('surveyResponses')->get();
        $data = [];

        foreach ($clients as $client) {
            $row = [
                'Client ID' => $client->id,
                'Email' => $client->email,
                'Contact Number' => $client->contact_number,
                'Sex' => $client->sex,
                'Region' => $client->region,
                'Client Type' => $client->client_type,
                'Survey Type' => $client->choice,
                'Specific Service' => $client->specific_service,
                'Date Submitted' => $client->created_at->format('Y-m-d H:i:s'),
            ];

            foreach ($questionOrder as $question) {
                $row[$question] = '';
            }

            foreach ($client->surveyResponses as $response) {
                $row[$response->question] = $response->rating !== null
                    ? ($ratingMap[$response->rating] ?? $response->answer)
                    : $response->answer;
            }

            $data[] = $row;
        }

        return view('survey-responses', compact('data', 'questionOrder'));
    }

}
