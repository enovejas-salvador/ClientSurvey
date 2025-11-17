<?php

namespace App\Filament\Admin\Resources\Clients\RelationManagers;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SurveyResponsesExport;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Admin\Resources\Clients\ClientResource;
use Filament\Resources\RelationManagers\RelationManager;

class SurveyResponsesRelationManager extends RelationManager
{
    protected static string $relationship = 'surveyResponses';

    protected static ?string $recordTitleAttribute = 'question';
    // protected static ?string $relatedResource = ClientResource::class;

    public function table(Table $table): Table
    {
        $ratingMap = [
            5 => '5 - Strongly Agree',
            4 => '4 - Agree',
            3 => '3 - Neither Agree nor Disagree',
            2 => '2 - Disagree',
            1 => '1 - Strongly Disagree',
            0 => '0 - Not Applicable',
        ];

        return $table
            ->columns([
                TextColumn::make('question')
                    ->label('Question')
                    ->wrap()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('answer')
                    ->label('Answer')
                    ->wrap()
                    ->getStateUsing(function ($record) use ($ratingMap) {

                        // If rating exists → convert number to text
                        if ($record->rating !== null) {
                            return $ratingMap[$record->rating] ?? $record->rating;
                        }

                        // Otherwise return normal answer
                        return $record->answer;
                    })
                    ->searchable(),
            ])
            ->defaultSort('id', 'asc');
    }
}
