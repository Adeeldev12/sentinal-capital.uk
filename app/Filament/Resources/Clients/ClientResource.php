<?php

namespace App\Filament\Resources\Clients;

use BackedEnum;
use App\Models\Client;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ImportAction;
use Filament\Support\Icons\Heroicon;
// use Filament\Actions\ExportBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\Clients\Pages\EditClient;
use App\Filament\Resources\Clients\Pages\ListClients;
use App\Filament\Resources\Clients\Pages\CreateClient;
use App\Filament\Resources\Clients\Schemas\ClientForm;
use App\Filament\Resources\Clients\Tables\ClientsTable;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ClientForm::configure($schema)

         ->schema([
             // Vertical layout: Section 1 on top
            Section::make('Account Details')
                ->schema([
                    TextInput::make('client_name')->label('Client Name')->required(),
                    TextInput::make('email')->email()->required(),
                    TextInput::make('password')->password()->required(),
                    TextInput::make('mobile')->label('Mobile'),
                    TextInput::make('address')->label('Address'),
                    TextInput::make('account_name')->label('Account Name'),
                    TextInput::make('account_number')->label('Account Number'),
                    TextInput::make('sort_code')->label('Sort Code'),
                ])
                ->columns(2), // optional: 2-column grid inside this section

            // Section 2 below (vertical stack)
            Section::make('Company Details')
                ->schema([
                    TextInput::make('company_name')->label('Company Name'),
                    TextInput::make('official_website')->label('Official Website'),
                    TextInput::make('office_address')->label('Office Address'),
                    TextInput::make('company_contact_number')->label('Company Contact Number'),
                ])
                ->columns(2) // optional
                ->collapsible()
                // ->collapsed(), // Optional: keep it collapsed by default
        ]);
    }

    public static function table(Table $table): Table
    {
        return ClientsTable::configure($table)

        ->columns([
            TextColumn::make('id')
                ->label('Client ID')
                ->formatStateUsing(fn ($state) => 'SCH-' . str_pad($state, 3, '0', STR_PAD_LEFT))
                ->sortable(),

            TextColumn::make('client_name')->label('Client Name')->searchable()->sortable(),
            TextColumn::make('email')->searchable(),
            TextColumn::make('mobile'),
            TextColumn::make('account_name')->label('Account Name')->toggleable(),
            TextColumn::make('account_number')->label('Account Number')->toggleable(),
            TextColumn::make('sort_code')->label('Sort Code')->toggleable(),

            // TextColumn::make('company_name')->label('Company Name')->toggleable(),
            // TextColumn::make('official_website')->label('Website')->toggleable(),
            // TextColumn::make('office_address')->label('Office Address')->toggleable(),
            // TextColumn::make('company_contact_number')->label('Company Contact')->toggleable(),

            TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
        ])
        ->defaultSort('id', 'desc')
        ->paginationPageOptions([10, 25, 50])
        ->actions([
            ViewAction::make(),
            EditAction::make(),
            DeleteAction::make(),
        ])
//         ->bulkActions([
//                 BulkActionGroup::make([
//                     ExportBulkAction::make()
//                         ->label('Export Clients')
//                         ->fileName(fn () => 'clients-export-' . now()->format('Y-m-d') . '.csv'),
//                     // Add other bulk actions here
//                 ]),
//             ])
// ->headerActions([
//                 ImportAction::make()
//                     ->label('Import Clients')
//                     ->createUsing(function (array $data) {
//                         // Handle import creation
//                         return Client::create($data);
//                     }),
//             ])
            ;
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
            'index' => ListClients::route('/'),
            'create' => CreateClient::route('/create'),
            'edit' => EditClient::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
    // ==================== PERMISSION METHODS ====================

/**
 * Check if user can view the Client resource at all
 * Only super_admin and admin can see Clients in navigation
 */
public static function canViewAny(): bool
{
    return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
}

/**
 * Check if user can create new clients
 * Only super_admin and admin can create clients
 */
public static function canCreate(): bool
{
    return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
}

/**
 * Check if user can view a specific client
 * Only super_admin and admin can view clients
 */
public static function canView($record): bool
{
    return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
}

/**
 * Check if user can edit a client
 * Only super_admin and admin can edit clients
 */
public static function canEdit($record): bool
{
    return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
}

/**
 * Check if user can delete a client
 * Only super_admin can delete clients
 */
public static function canDelete($record): bool
{
    return auth()->check() && auth()->user()->hasRole('super_admin');
}
}

