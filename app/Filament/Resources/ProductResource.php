<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers\VariantsRelationManager;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('producer_id')
                    ->relationship('producer', 'name_en')
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name_en')
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('name_en')
                    ->label('Name (English)')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name_ar')
                    ->label('Name (Arabic)')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description_en')
                    ->label('Description (English)')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description_ar')
                    ->label('Description (Arabic)')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('price_aed')
                    ->label('Price (AED)')
                    ->numeric()
                    ->prefix('AED')
                    ->required(),
                Forms\Components\TextInput::make('unit')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('stock_status')
                    ->options([
                        'available' => 'Available',
                        'limited' => 'Limited',
                        'sold_out' => 'Sold out',
                    ])
                    ->default('available')
                    ->required(),
                Forms\Components\FileUpload::make('image_path')
                    ->image()
                    ->directory('products'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active (visible in catalog)')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('producer.name_en')
                    ->label('Producer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name_en')
                    ->label('Category'),
                Tables\Columns\TextColumn::make('price_aed')
                    ->label('Price')
                    ->money('AED'),
                Tables\Columns\BadgeColumn::make('stock_status')
                    ->colors([
                        'success' => 'available',
                        'warning' => 'limited',
                        'danger' => 'sold_out',
                    ]),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('producer_id')
                    ->relationship('producer', 'name_en'),
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name_en'),
                Tables\Filters\TernaryFilter::make('is_active'),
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

    public static function getRelations(): array
    {
        return [
            VariantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
