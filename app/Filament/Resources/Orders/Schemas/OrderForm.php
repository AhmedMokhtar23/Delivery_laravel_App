<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Helpers\LocationHelper;
use Dotswan\MapPicker\Fields\Map;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Cache;

class OrderForm
{

    public static function configure(Schema $schema): Schema
    {

        return $schema
            ->components([
                TextInput::make('title')
                    ->label('وصف الطلب')
                    ->required(),
                Select::make('driver_id')
                    ->label('السائق')
                    ->relationship('driver', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                DateTimePicker::make('pickup_date')
                    ->label('تاريخ الاستلام')
                    ->required(),
                DateTimePicker::make('dropoff_date')
                    ->label('تاريخ التسليم')
                    ->required(),
                Grid::make(1)->schema([
                    TextInput::make('pickup_address')
                        ->label('عنوان الاستلام')
                        ->required(),
                    TextInput::make('pickup_latitude')
                        ->label('خط عرض الاستلام')
                        ->required(),
                    TextInput::make('pickup_longitude')
                        ->label('خط طول الاستلام')
                        ->required(),
                ]),
                Map::make('pickup_location')
                    ->label('موقع الاستلام')
                    ->draggable(true)
                    ->clickable(true)
                    ->zoom(10)
                    ->liveLocation(true, false, 5000)
                    ->extraStyles([
                        'height: 300px',
                        'border-radius: 10px'
                    ])
                    ->showFullscreenControl()
                    ->afterStateUpdated(function (Set $set, ?array $state): void {
                        OrderForm::SetLocationFields($set, $state, 'pickup');
                    })
                ,
                Grid::make(1)->schema([
                    TextInput::make('dropoff_address')
                        ->label('عنوان التسليم')
                        ->required(),
                    TextInput::make('dropoff_latitude')
                        ->label('خط عرض التسليم')
                        ->required(),
                    TextInput::make('dropoff_longitude')
                        ->label('خط طول التسليم')
                        ->required(),
                ]),
                Map::make('dropoff_location')
                    ->label('موقع التسليم')
                    ->draggable(true)
                    ->clickable(true)
                    ->zoom(10)
                    ->liveLocation(true, false, 5000)
                    ->extraStyles([
                        'height: 300px',
                        'border-radius: 10px'
                    ])
                    ->showFullscreenControl()
                    ->afterStateUpdated(function (Set $set, ?array $state): void {
                        OrderForm::SetLocationFields($set, $state, 'dropoff');
                    }),
            ]);
    }

    public static function SetLocationFields(Set $set, ?array $state, $input)
    {
        $set($input . '_address', LocationHelper::GetAddress($state['lat'],$state['lng']));
        $set($input . '_latitude', $state['lat']);
        $set($input . '_longitude', $state['lng']);

    }
}
