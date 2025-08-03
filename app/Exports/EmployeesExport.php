<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */

    protected $employees;
    public function collection()
    {
        return $this->employees->map(function ($emp) {
            return [
                'Name' => $emp->name,
                'Email' => $emp->email,
                'Phone' => $emp->phone,
                'Active' => $emp->is_active ? 'Yes' : 'No',
                'Created At' => $emp->created_at->toDateString()
            ];
        });
    }
    public function headings(): array
    {
        return ['Name', 'Email', 'Phone', 'Active', 'Created At'];
    }
}
