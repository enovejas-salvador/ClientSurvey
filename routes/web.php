<?php

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use App\Exports\SurveyResponsesExport;
use App\Http\Controllers\ClientSurveyController;

Route::get('/', [ClientSurveyController::class, 'choosePage'])->name('client.choose');
Route::post('/submit-client', [ClientSurveyController::class, 'storeClient'])->name('client.store');

Route::get('/survey/{client}', [ClientSurveyController::class, 'showSurvey'])->name('survey.show');
Route::post('/submit-survey/{client}', [ClientSurveyController::class, 'storeSurvey'])->name('survey.store');

Route::get('/thank-you', function () {
    return view('thankyou');
})->name('thankyou');

Route::get('/inquiries/{client}', [ClientSurveyController::class, 'showInquiries'])->name('inquiries.show');
Route::post('/inquiries/{client}', [ClientSurveyController::class, 'storeInquiries'])->name('inquiries.store');

Route::get('/export-survey-responses', function () {
    return Excel::download(new SurveyResponsesExport, 'survey_responses.xlsx');
})->name('survey.export');