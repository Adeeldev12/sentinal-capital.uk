<?php

namespace App\Filament\Resources\Invoices;

use BackedEnum;
use App\Models\Invoice;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Invoices\Pages\EditInvoice;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Resources\Invoices\Pages\CreateInvoice;
use App\Filament\Resources\Invoices\Schemas\InvoiceForm;
use App\Filament\Resources\Invoices\Tables\InvoicesTable;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {

        // Check user role to determine client selection
        $clientField = Select::make('client_id')
            ->relationship('client', 'client_name')
            ->searchable()
            ->preload()
            ->required()
            ->label('Client');
                     // If user is client, auto-assign their client_id and disable field
        if (auth()->check() && auth()->user()->hasRole('client')) {
            $clientField->default(auth()->user()->client_id ?? null)->disabled();
        }
        return InvoiceForm::configure($schema)

        ->schema([
        Select::make('client_id')
                    ->relationship('client', 'client_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Client'),



                TextInput::make('invoice_number')
                    ->default(fn () => Invoice::generateInvoiceNumber())
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('Invoice Number'),

                DatePicker::make('issue_date')
                    ->default(now())
                    ->required(),

                DatePicker::make('due_date')
                    ->default(now()->addDays(15))
                    ->required(),

                TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->prefix('₤')
                    ->label('Amount'),

                TextInput::make('tax')
                    ->numeric()
                    ->default(0)
                    ->prefix('₤')
                    ->label('Tax'),

                TextInput::make('total_amount')
                    ->numeric()
                    ->required()
                    ->prefix('₤')
                    ->label('Total Amount')
                    ->helperText('Amount + Tax'),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'sent' => 'Sent',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('draft')
                    ->required(),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(3),

                Textarea::make('notes')
                    ->label('Notes')
                    ->rows(2),
                    ]);
    }

    public static function table(Table $table): Table
    {
        return InvoicesTable::configure($table)

        ->columns([
                TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->label('Invoice #'),

                TextColumn::make('client.client_name')
                    ->searchable()
                    ->sortable()
                    ->label('Client'),

                TextColumn::make('issue_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('due_date')
                    ->date()
                    ->sortable()
                    ->color(fn (Invoice $record) => $record->isOverdue() ? 'danger' : 'gray'),

                TextColumn::make('total_amount')
                    ->money('GBP')
                    ->sortable()
                    ->label('Amount'),

                BadgeColumn::make('status')
                    ->colors([
                        'secondary' => 'draft',
                        'warning' => 'sent',
                        'success' => 'paid',
                        'danger' => 'overdue',
                        'gray' => 'cancelled',
                    ])
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('issue_date', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'sent' => 'Sent',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('client')
                    ->relationship('client', 'client_name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'admin'])),
            ])
        //     ->headerActions([
        //     // This controls the "New Invoice" button in the header
        //     CreateAction::make()
        //         ->visible(fn () => auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin'])),
        // ])
            ->actions([
                ViewAction::make()
                    ->visible(fn (Invoice $record) => static::canView($record)),

                EditAction::make()
                    ->visible(fn (Invoice $record) => static::canEdit($record)),

                DeleteAction::make()
                    ->visible(fn (Invoice $record) => static::canDelete($record)),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'admin'])),
                ]),
            ]);
    }

    protected function getHeaderActions(): array
    {
         // Only show create action for admins and super admins
        if (auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin'])) {
            return [
                CreateAction::make()
                    ->label('New Invoice button'),
            ];
        }

        return []; // Return empty array for clients (no create button)

    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInvoices::route('/'),
            'create' => CreateInvoice::route('/create'),
            'edit' => EditInvoice::route('/{record}/edit'),
        ];
    }
   // ==================== STRICT PERMISSION METHODS ====================

    /**
     * Check if user can view the Invoice resource at all
     */
    public static function canViewAny(): bool
    {
        return auth()->check();
    }

    /**
     * Check if user can create new invoices
     */
    public static function canCreate(): bool
    {
        // ONLY super_admin and admin can create invoices
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }


    /**
     * Check if user can view a specific invoice
     */
    public static function canView($record): bool
    {
        if (!auth()->check()) return false;

        $user = auth()->user();

        // Super admin and admin can view all invoices
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            return true;
        }

        // Client can ONLY view their own invoices
        if ($user->hasRole('client')) {
            return $record->client_id == $user->client_id;
        }

        return false;
    }

    /**
     * Check if user can edit an invoice
     */
    public static function canEdit($record): bool
    {
        // ONLY super_admin and admin can edit invoices
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    /**
     * Check if user can delete an invoice
     */
    public static function canDelete($record): bool
    {
        // ONLY super_admin and admin can delete invoices
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    /**
     * Filter invoices - clients only see their own invoices
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // If user is a client, ONLY show their invoices
        if (auth()->check() && auth()->user()->hasRole('client')) {
            return $query->where('client_id', auth()->user()->client_id);
        }

        return $query;
    }
     /**
     * HIDE "NEW INVOICE" BUTTON FROM CLIENTS
     * This prevents clients from seeing the create button
     */

}
