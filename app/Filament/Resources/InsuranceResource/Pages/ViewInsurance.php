<?php

namespace App\Filament\Resources\InsuranceResource\Pages;

use App\Filament\Resources\InsuranceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components;

class ViewInsurance extends ViewRecord
{
    protected static string $resource = InsuranceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('تعديل'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Components\Section::make('معلومات الباقة')
                    ->schema([
                        Components\Grid::make(3)
                            ->schema([
                                Components\TextEntry::make('id')
                                    ->label('رقم الباقة'),
                                
                                Components\TextEntry::make('insurance_type')
                                    ->label('نوع التأمين')
                                    ->badge()
                                    ->color(fn (int $state): string => match ($state) {
                                        1 => 'warning',
                                        2 => 'success',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn (int $state): string => match ($state) {
                                        1 => 'ضد الغير',
                                        2 => 'شامل',
                                        default => 'غير محدد',
                                    }),
                                
                                Components\TextEntry::make('price')
                                    ->label('السعر')
                                    ->money('SAR'),
                            ]),
                        
                        Components\ImageEntry::make('image')
                            ->label('شعار شركة التأمين')
                            ->defaultImageUrl(url('/images/default-insurance.png'))
                            ->width(200)
                            ->height(100),
                        
                        Components\Grid::make(2)
                            ->schema([
                                Components\TextEntry::make('status')
                                    ->label('الحالة')
                                    ->badge()
                                    ->color(fn (int $state): string => match ($state) {
                                        1 => 'success',
                                        2 => 'danger',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn (int $state): string => match ($state) {
                                        1 => 'نشط',
                                        2 => 'غير نشط',
                                        default => 'غير محدد',
                                    }),
                                
                                Components\TextEntry::make('insuranceBenefits_count')
                                    ->label('عدد المزايا')
                                    ->state(fn ($record) => $record->insuranceBenefits()->count())
                                    ->badge()
                                    ->color('info'),
                            ]),
                    ]),
                
                Components\Section::make('المزايا والتغطيات')
                    ->schema([
                        Components\RepeatableEntry::make('insuranceBenefits')
                            ->label('')
                            ->schema([
                                Components\TextEntry::make('benefit_title')
                                    ->label('الميزة')
                                    ->icon('heroicon-m-check-circle')
                                    ->iconColor('success'),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
                
                Components\Section::make('معلومات التسجيل')
                    ->schema([
                        Components\Grid::make(2)
                            ->schema([
                                Components\TextEntry::make('created_at')
                                    ->label('تاريخ الإنشاء')
                                    ->dateTime('d/m/Y H:i'),
                                
                                Components\TextEntry::make('updated_at')
                                    ->label('تاريخ آخر تحديث')
                                    ->dateTime('d/m/Y H:i'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}
