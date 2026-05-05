<?php

namespace App\Filament\Resources\Orders\Schemas;


use App\Helpers\LocationHelper;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;


class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('driver.name')
                    ->label('السائق'),

                TextEntry::make('title')
                    ->label('وصف الطلب'),

                TextEntry::make('pickup_date')
                    ->label('تاريخ الاستلام')
                    ->dateTime(),

                TextEntry::make('dropoff_date')
                    ->label('تاريخ التسليم')
                    ->dateTime(),

                TextEntry::make('pickup_address')
                    ->label('عنوان الاستلام')
                    ->columnSpanFull(),

                TextEntry::make('pickup_latitude')
                    ->label('خط عرض الاستلام')
                    ->numeric(),

                TextEntry::make('pickup_longitude')
                    ->label('خط طول الاستلام')
                    ->numeric(),

                TextEntry::make('dropoff_address')
                    ->label('عنوان التسليم')
                    ->columnSpanFull(),

                TextEntry::make('dropoff_latitude')
                    ->label('خط عرض التسليم')
                    ->numeric(),

                TextEntry::make('dropoff_longitude')
                    ->label('خط طول التسليم')
                    ->numeric(),

                TextEntry::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->placeholder('-'),

                TextEntry::make('updated_at')
                    ->label('آخر تعديل')
                    ->dateTime()
                    ->placeholder('-'),

                ImageEntry::make('picked_receite')
                    ->label('ايصال الاستلام')
                    ->visible(fn($record) => $record->picked_receite)
                    ->getStateUsing(fn($record) => url($record->picked_receite)),
                ImageEntry::make('delivered_receite')
                    ->label('ايصال التسليم')
                    ->visible(fn($record) => $record->delivered_receite)
                    ->getStateUsing(fn($record) => url($record->delivered_receite)),

                ViewEntry::make('status')
                    ->view('filament.components.order_status')->columnSpanFull(),

                Grid::make(1)->schema([
                    TextEntry::make('current Address')
                        ->label('العنوان الحالى للسائق')
                        ->visible(fn($record) => $record->driver->location)
                        ->columnSpanFull()
                        ->state(fn($record) => LocationHelper::GetAddress($record->driver->location->latitude, $record->driver->location->longitude)),
                    TextEntry::make('driver.location.latitude')
                        ->visible(fn($record) => $record->driver->location)
                        ->label('الموقع الحالى خط العرض'),
                    TextEntry::make('driver.location.longitude')
                        ->visible(fn($record) => $record->driver->location)
                        ->label('الموقع الحالى خط الطول'),
                    TextEntry::make('driver.location.updated_at')
                        ->visible(fn($record) => $record->driver->location)
                        ->label('اخر تحديث للموقع'),
                ]),

                ViewEntry::make('map')
                    ->visible(fn($record) => $record->driver->location)
                    ->view('filament.components.map')
                    ->viewData(fn($record) => [
                        'lat' => $record->driver->location->latitude,
                        'lng' => $record->driver->location->longitude,
                    ]),
                RepeatableEntry::make('notes')
                    ->label('ملاحظات الطلب')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('note')
                                ->label('الملاحظة')
                                ->columnSpan(3),
                            ViewEntry::make('audio')
                                ->label('التسجيل الصوتي')
                                ->view('filament.components.audio-player')
                                ->viewData(fn($record) => [
                                    'audio' => $record->audio_path,
                                ]),
                            TextEntry::make('created_at')
                                ->label('تاريخ الإضافة')
                                ->dateTime()
                                ->columnSpan(1),
                        ])->columnSpanFull()

                    ])
                    ->columns(4)
                    ->columnSpanFull()


            ]);
    }
}
