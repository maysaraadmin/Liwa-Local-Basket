<?php

namespace App\Filament\Resources;

use App\Actions\AnonymizeOrder;
use App\Filament\Exports\OrderExporter;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Jobs\NotifyProducer;
use App\Models\AuditLog;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Orders';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Order')
                    ->schema([
                        Forms\Components\TextInput::make('reference')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'ready' => 'Ready',
                                'fulfilled' => 'Fulfilled',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('total_aed')
                            ->disabled()
                            ->dehydrated(false)
                            ->prefix('AED'),
                        Forms\Components\TextInput::make('locale')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\TextInput::make('source_qr_slug')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Customer')
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\TextInput::make('customer_phone')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\Toggle::make('consent_given')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\TextInput::make('consent_version')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\DateTimePicker::make('consent_at')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\DateTimePicker::make('anonymized_at')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Pickup')
                    ->schema([
                        Forms\Components\Select::make('pickup_slot_id')
                            ->relationship('slot', 'id')
                            ->label('Pickup slot')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\Textarea::make('notes')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('customer_phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'confirmed',
                        'success' => 'ready',
                        'success' => 'fulfilled',
                        'danger' => 'cancelled',
                    ]),
                Tables\Columns\TextColumn::make('slot.date')
                    ->label('Pickup date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_aed')
                    ->money('AED')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Payment method')
                    ->badge(),
                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->colors([
                        'warning' => 'unpaid',
                        'info' => 'awaiting',
                        'success' => 'paid',
                        'danger' => 'failed',
                        'gray' => 'refunded',
                    ]),
                Tables\Columns\IconColumn::make('anonymized_at')
                    ->label('Anonymized')
                    ->boolean()
                    ->getStateUsing(fn (Order $record) => filled($record->anonymized_at)),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'ready' => 'Ready',
                        'fulfilled' => 'Fulfilled',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\SelectFilter::make('pickup_slot_id')
                    ->relationship('slot', 'id')
                    ->label('Pickup slot')
                    ->multiple(),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'unpaid' => 'Unpaid',
                        'awaiting' => 'Awaiting',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
                Tables\Filters\Filter::make('created_from')
                    ->form([
                        Forms\Components\DatePicker::make('created_from'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when(
                            $data['created_from'],
                            fn ($query, $date) => $query->whereDate('created_at', '>=', $date),
                        );
                    }),
                Tables\Filters\Filter::make('created_until')
                    ->form([
                        Forms\Components\DatePicker::make('created_until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when(
                            $data['created_until'],
                            fn ($query, $date) => $query->whereDate('created_at', '<=', $date),
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('mark_status')
                    ->label('Update status')
                    ->icon('heroicon-m-arrow-path')
                    ->form([
                        Forms\Components\Select::make('new_status')
                            ->label('New status')
                            ->options(fn (Order $record) => collect(Order::STATUSES)
                                ->only($record->getValidTransitions())
                                ->toArray())
                            ->default(fn (Order $record) => $record->status)
                            ->required(),
                    ])
                    ->action(function (array $data, Order $record) {
                        $oldStatus = $record->status;
                        $newStatus = $data['new_status'];

                        if (! $record->canTransitionTo($newStatus)) {
                            Notification::make()
                                ->title('Invalid status transition')
                                ->body("Cannot transition from {$oldStatus} to {$newStatus}")
                                ->danger()
                                ->send();

                            return;
                        }

                        $record->transitionTo($newStatus);

                        AuditLog::create([
                            'user_id' => Auth::id(),
                            'model_type' => Order::class,
                            'model_id' => $record->id,
                            'action' => 'status_changed',
                            'changes' => ['from' => $oldStatus, 'to' => $newStatus],
                        ]);
                        Notification::make()
                            ->title('Order status updated')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('resend_notification')
                    ->label('Resend notification')
                    ->icon('heroicon-m-paper-airplane')
                    ->requiresConfirmation()
                    ->action(function (Order $record) {
                        dispatch(new NotifyProducer($record));
                        Notification::make()
                            ->title('Notification queued')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('anonymize')
                    ->label('Anonymize')
                    ->icon('heroicon-m-user-minus')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record) => blank($record->anonymized_at))
                    ->action(function (Order $record) {
                        app(AnonymizeOrder::class)->execute($record);
                        Notification::make()
                            ->title('Order anonymized')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->headerActions([
                Tables\Actions\ExportAction::make()
                    ->exporter(OrderExporter::class),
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
            RelationManagers\ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
