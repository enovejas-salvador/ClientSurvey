<?php

namespace App\Filament\Admin\Resources\Clients;

use BackedEnum;
use App\Models\Client;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SurveyResponsesExport;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Admin\Resources\Clients\Pages\EditClient;
use App\Filament\Admin\Resources\Clients\Pages\ViewClient;
use App\Filament\Admin\Resources\Clients\Pages\ListClients;
use App\Filament\Admin\Resources\Clients\Pages\CreateClient;
use App\Filament\Admin\Resources\Clients\Schemas\ClientForm;
use App\Filament\Admin\Resources\Clients\Schemas\ClientInfolist;
use App\Filament\Admin\Resources\Clients\RelationManagers\InquiriesRelationManager;
use App\Filament\Admin\Resources\Clients\RelationManagers\SurveyResponsesRelationManager;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Schema $schema): Schema
    {
        return ClientForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ClientInfolist::configure($schema);
    }
    public static function table(Table $table): Table
    {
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

        $ratingMap = [
            5 => 'Strongly Agree',
            4 => 'Agree',
            3 => 'Neither Agree or Disagree',
            2 => 'Disagree',
            1 => 'Strongly Disagree',
            0 => 'Not Applicable',
        ];

        return $table
            ->columns(array_merge(
                [
                    TextColumn::make('id')->label('ID')->sortable()->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 80px;']),
                    TextColumn::make('email')->label('Email')->formatStateUsing(fn($state) => str($state)->limit(25))->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 250px;']),
                    TextColumn::make('contact_number')->label('Contact')->formatStateUsing(fn($state) => str($state)->limit(15))->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 120px;']),
                    TextColumn::make('sex')->label('Sex')->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 80px;']),
                    TextColumn::make('region')->label('Region')->formatStateUsing(fn($state) => str($state)->limit(15))->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 150px;']),
                    TextColumn::make('client_type')->label('Client Type')->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 120px;']),
                    TextColumn::make('choice')->label('Service Type')->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 120px;']),
                    TextColumn::make('specific_service')->label('Specific Service')->formatStateUsing(fn($state) => str($state)->limit(20))->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 200px;']),
                    TextColumn::make('created_at')->label('Date Submitted')->dateTime()->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 150px;']),
                ],
                array_map(function($question) use ($ratingMap) {
                    return TextColumn::make($question)
                        ->label($question)
                        ->getStateUsing(function($record) use ($question, $ratingMap) {
                            $response = $record->surveyResponses->firstWhere('question', $question);
                            if (!$response) return '';
                            
                            // If numeric rating exists, show mapped label
                            if ($response->rating !== null) {
                                return $ratingMap[$response->rating] ?? $response->answer;
                            }
                            
                            // Otherwise show the answer text
                            return $response->answer;
                        })
                        ->wrap()
                        ->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 200px;']);
                }, $questionOrder),
                [
                    TextColumn::make('inquiries')
                        ->label('Inquiries')
                        ->getStateUsing(fn($record) => $record->inquiries->pluck('details')->implode(' | '))
                        ->formatStateUsing(fn($state) => str($state)->limit(30))
                        ->wrap()
                        ->extraAttributes(['class' => 'text-center font-bold','style' => 'width: 400px;']),
                ]
            ))
            ->filters([
                SelectFilter::make('choice')->label('Service Type')->options(Client::query()->distinct()->pluck('choice', 'choice')->toArray()),
                Filter::make('created_at')
                    ->label('Date Submitted')
                    ->form([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('to')->label('To'),
                    ])
                    ->query(fn($query, array $data) => $query
                        ->when($data['from'] ?? null, fn($q) => $q->whereDate('created_at', '>=', $data['from']))
                        ->when($data['to'] ?? null, fn($q) => $q->whereDate('created_at', '<=', $data['to']))
                    ),
            ])
            // ->actions([
            //     Action::make('export')
            //         ->label('Export Filtered')
            //         ->icon('heroicon-o-arrow-down-tray')
            //         ->action(fn($records) => Excel::download(new SurveyResponsesExport($records), 'survey_responses.xlsx')),
            // ])
            ->defaultSort('created_at', 'desc');
    }



    public static function getRelations(): array
    {
        return [
            SurveyResponsesRelationManager::class,
            InquiriesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClients::route('/'),
            'create' => CreateClient::route('/create'),
            'view' => ViewClient::route('/{record}'),
            'edit' => EditClient::route('/{record}/edit'),
        ];
    }
}
