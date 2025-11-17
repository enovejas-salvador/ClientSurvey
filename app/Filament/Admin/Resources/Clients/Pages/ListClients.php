<?php

namespace App\Filament\Admin\Resources\Clients\Pages;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SurveyResponsesExport;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Admin\Resources\Clients\ClientResource;

class ListClients extends ListRecords
{
    protected static string $resource = ClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportFiltered')
                ->label('Download Responses')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function () {

                    // Get the currently filtered table query
                    $query = $this->getFilteredTableQuery();

                    return Excel::download(
                        new SurveyResponsesExport($query),
                        'filtered_survey_responses.xlsx'
                    );
                }),
        ];
    }
}
