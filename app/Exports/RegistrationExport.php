<?php

namespace App\Exports;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Spatie\SimpleExcel\SimpleExcelWriter;

class RegistrationExport
{
    protected Builder $query;

    public function __construct(Builder $query = null)
    {
        $this->query = $query ?? Registration::query();
    }

    public function export(string $filePath): void
    {
        $writer = SimpleExcelWriter::create($filePath);

        // Write headers
        $writer->addHeader($this->headings());

        // Get registrations with relationships eager loaded
        $this->query
            ->with([
                'village.township.district',
                'ethnic',
                'religion',
                'education',
                'position'
            ])
            ->chunk(1000, function ($registrations) use ($writer) {
                foreach ($registrations as $registration) {
                    $writer->addRow($this->map($registration));
                }
            });

        $writer->close();
    }

    protected function headings(): array
    {
        return [
            'ID',
            'Name',
            'Age',
            'Registration Date',
            'Father Name',
            'Village',
            'Township',
            'District',
            'Ethnic',
            'Religion',
            'Education',
            'Position',
            'Previous Occupation',
            'Height (Feet)',
            'Height (Inches)',
            'Tawai Number',
            'Birthmark',
        ];
    }

    protected function map(Registration $registration): array
    {
        return [
            'ID' => $registration->id,
            'Name' => $registration->name,
            'Age' => $registration->age,
            'Registration Date' => $registration->registration_date?->format('Y-m-d'),
            'Father Name' => $registration->father_name,
            'Village' => $registration->village?->name,
            'Township' => $registration->village?->township?->name,
            'District' => $registration->village?->township?->district?->name,
            'Ethnic' => $registration->ethnic?->name,
            'Religion' => $registration->religion?->name,
            'Education' => $registration->education?->name,
            'Position' => $registration->position?->name,
            'Previous Occupation' => $registration->previous_occupation,
            'Height (Feet)' => $registration->height_feet,
            'Height (Inches)' => $registration->height_inches,
            'Tawai Number' => $registration->tawai_number,
            'Birthmark' => $registration->birthmark,
        ];
    }

    public function getCount(): int
    {
        return $this->query->count();
    }
}
