<?php

namespace App\Filament\Admin\Resources\Clients\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sex')
                    ->options(['Male' => 'Male', 'Female' => 'Female'])
                    ->required(),
                TextInput::make('age')
                    ->required()
                    ->numeric(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('contact_number')
                    ->required(),
                Select::make('region')
                    ->options([
                        'Region I – Ilocos Region' => 'Region i– ilocos region',
                        'Region II – Cagayan Valley' => 'Region i i– cagayan valley',
                        'Region III – Central Luzon' => 'Region i i i– central luzon',
                        'Region IV-A – CALABARZON' => 'Region i v  a– c a l a b a r z o n',
                        'MIMAROPA Region' => 'M i m a r o p a region',
                        'Region V – Bicol Region' => 'Region v– bicol region',
                        'Region VI – Western Visayas' => 'Region v i– western visayas',
                        'Region VII – Central Visayas' => 'Region v i i– central visayas',
                        'Region VIII – Eastern Visayas' => 'Region v i i i– eastern visayas',
                        'Region IX – Zamboanga Peninsula' => 'Region i x– zamboanga peninsula',
                        'Region X – Northern Mindanao' => 'Region x– northern mindanao',
                        'Region XI – Davao Region' => 'Region x i– davao region',
                        'Region XII – SOCCSKSARGEN' => 'Region x i i– s o c c s k s a r g e n',
                        'Region XIII – Caraga' => 'Region x i i i– caraga',
                        'NCR – National Capital Region' => 'N c r– national capital region',
                        'CAR – Cordillera Administrative Region' => 'C a r– cordillera administrative region',
                        'BARMM – Bangsamoro Autonomous Region in Muslim Mindanao' => 'B a r m m– bangsamoro autonomous region in muslim mindanao',
                    ])
                    ->required(),
                Select::make('client_type')
                    ->options(['Citizen' => 'Citizen', 'Business' => 'Business', 'Government' => 'Government'])
                    ->required(),
                TextInput::make('choice')
                    ->required(),
                TextInput::make('specific_service'),
            ]);
    }
}
