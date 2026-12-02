<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PickupSlotResource\Pages;
use App\Models\PickupSlot;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PickupSlotResource extends Resource
{
    protected static ?string $model = PickupSlot::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Pickup';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('pickup_location_id')
                    ->relationship('location', 'name_en')
                    ->label('Location')
                    ->searchable()
                    ->required(),
                Forms\Components\DatePicker::make('date')
                    ->required(),
                Forms\Components\TimePicker::make('start_time')
                    ->required(),
                Forms\Components\TimePicker::make('end_time')
                    ->required(),
                Forms\Components\TextInput::make('capacity')
                    ->numeric()
                    ->helperText('Leave blank for unlimited'),
                Forms\Components\Toggle::make('is_closed')
                    ->label('Closed (not selectable)')
                    ->default(false)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('location.name_en')
                    ->label('Location'),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_time'),
                Tables\Columns\TextColumn::make('end_time'),
                Tables\Columns\TextColumn::make('capacity'),
                Tables\Columns\IconColumn::make('is_closed')
                    ->label('Closed')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_closed'),
                Tables\Filters\Filter::make('open_only')
                    ->query(fn ($query) => $query->where('is_closed', false)),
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
            'index' => Pages\ListPickupSlots::route('/'),
            'create' => Pages\CreatePickupSlot::route('/create'),
            'edit' => Pages\EditPickupSlot::route('/{record}/edit'),
        ];
    }
}
