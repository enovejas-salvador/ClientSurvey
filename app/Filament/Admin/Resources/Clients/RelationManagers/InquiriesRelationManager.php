<?php

namespace App\Filament\Admin\Resources\Clients\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class InquiriesRelationManager extends RelationManager
{
    protected static string $relationship = 'inquiries';

    protected static ?string $recordTitleAttribute = 'details';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('details')
                    ->label('Inquiry Message')
                    ->wrap()
                    ->alignJustify()
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
