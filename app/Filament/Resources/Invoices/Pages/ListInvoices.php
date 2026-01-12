<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInvoices extends ListRecords
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
         // Only show create action for admins and super admins
        if (auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin'])) {
            return [
                CreateAction::make()
                    ->label('New Invoice'),
            ];
        }

        return []; // Return empty array for clients (no create button)

    }
}
