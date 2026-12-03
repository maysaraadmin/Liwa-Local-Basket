<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DiscountCodeResource\Pages;
use App\Models\DiscountCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DiscountCodeResource extends Resource
{
    protected static ?string $model = DiscountCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(32)
                    ->alpha(),
                Forms\Components\Select::make('type')
                    ->options([
                        'percent' => 'Percentage (%)',
                        'fixed' => 'Fixed amount (AED)',
                    ])
                    ->default('percent')
                    ->required(),
                Forms\Components\TextInput::make('value')
                    ->label('Value')
                    ->numeric()
                    ->prefix('AED / %')
                    ->required(),
                Forms\Components\TextInput::make('min_total_aed')
                    ->label('Minimum order total (AED)')
                    ->numeric()
                    ->prefix('AED')
                    ->default(0),
                Forms\Components\TextInput::make('max_uses')
                    ->label('Max uses (blank = unlimited)')
                    ->numeric()
                    ->minValue(1),
                Forms\Components\DateTimePicker::make('expires_at')
                    ->label('Expires at'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('type'),
                Tables\Columns\TextColumn::make('value')
                    ->label('Value'),
                Tables\Columns\TextColumn::make('min_total_aed')
                    ->label('Min total')
                    ->money('AED'),
                Tables\Columns\TextColumn::make('used_count')
                    ->label('Used'),
                Tables\Columns\TextColumn::make('expires_at')
                    ->dateTime(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDiscountCodes::route('/'),
            'create' => Pages\CreateDiscountCode::route('/create'),
            'edit' => Pages\EditDiscountCode::route('/{record}/edit'),
        ];
    }
}
