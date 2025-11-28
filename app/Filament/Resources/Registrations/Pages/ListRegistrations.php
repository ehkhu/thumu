<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Exports\RegistrationExport;
use App\Filament\Resources\Registrations\RegistrationResource;
use App\Imports\RegistrationImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListRegistrations extends ListRecords
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('import')
                ->label('Import')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('file')
                        ->label('Excel File')
                        ->acceptedFileTypes([
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'text/csv',
                        ])
                        ->required()
                        ->maxSize(10240), // 10MB max
                ])
                ->action(function (array $data) {
                    $filePath = storage_path('app/public/' . $data['file']);
                    
                    $import = new RegistrationImport();
                    $result = $import->import($filePath);
                    
                    // Display summary notification
                    if ($result['failed'] > 0) {
                        $errorMessages = collect($result['errors'])
                            ->take(5) // Show first 5 errors
                            ->map(fn($error) => "Row {$error['row']}: " . implode(', ', $error['errors']))
                            ->join("\n");
                        
                        if ($result['success'] > 0) {
                            Notification::make()
                                ->title('Import Completed with Errors')
                                ->body("Successfully imported {$result['success']} records. Failed: {$result['failed']} records.\n\n{$errorMessages}")
                                ->warning()
                                ->duration(10000)
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Import Failed')
                                ->body("All {$result['failed']} records failed to import.\n\n{$errorMessages}")
                                ->danger()
                                ->duration(10000)
                                ->send();
                        }
                    } else {
                        Notification::make()
                            ->title('Import Successful')
                            ->body("Successfully imported {$result['success']} records.")
                            ->success()
                            ->send();
                    }
                }),
            Action::make('export')
                ->label('Export')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function () {
                    // Get the current table query (includes filters and search)
                    $query = $this->getFilteredTableQuery();
                    
                    // Generate unique filename
                    $filename = 'registrations_' . now()->format('Y-m-d_His') . '.xlsx';
                    $filePath = storage_path('app/public/' . $filename);
                    
                    // Create export instance with filtered query
                    $export = new RegistrationExport($query);
                    $recordCount = $export->getCount();
                    
                    // Perform export
                    $export->export($filePath);
                    
                    // Notify user and trigger download
                    Notification::make()
                        ->title('Export Successful')
                        ->body("Successfully exported {$recordCount} records.")
                        ->success()
                        ->send();
                    
                    return response()->download($filePath, $filename)->deleteFileAfterSend(true);
                }),
        ];
    }
}
