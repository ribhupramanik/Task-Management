<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ManagersExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $managers;

    public function __construct($managers)
    {
        $this->managers = $managers;
    }
    public function collection()
    {
        return $this->managers->map(function ($manager) {
            return [
                $manager->name,
                $manager->email,
                $manager->phone,
                $manager->is_active ? 'Active' : 'Inactive',
                $manager->created_at->toDateString(),
            ];
        });
    }
    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Phone',
            'Status',
            'Created At'
        ];
    }

}
