<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

/**
 * Daftar departemen resmi: kolom pertama = nama singkat/ticketing (field `name`),
 * kolom kedua = nama lengkap resmi (field `description`).
 * Menggunakan updateOrCreate berdasarkan `name` agar aman dijalankan ulang dan
 * menyeragamkan data jika sebelumnya belum konsisten.
 */
class DepartmentSeeder extends Seeder
{
    /**
     * @return list<array{0: string, 1: string}>
     */
    public static function departmentRows(): array
    {
        return [
            ['Department Ticketing', 'Departemen (yang fixed)'],
            ['Human Capital', 'Human Capital Department'],
            ['IT', 'Information & Technology Department'],
            ['Procurement & General Affairs', 'Procurement & General Affair Department'],
            ['Advance Team', 'Advance Team Department'],
            ['Legal Corsec', 'Legal Department'],
            ['Rumah Belajar Batik', 'Rumah Belajar Batik Department'],
            ['Project Management', 'Project Management Department'],
            ['Program Operation', 'Program Operation Department'],
            ['Grantmaking', 'Grants Management Department'],
            ['Communication', 'Marketing Communications Department'],
            ['Corporate Partnership', 'Corporate Partnership Department'],
            ['Institutional Partnership', 'Institutional Partnership Department'],
            ['Individual Fundraising', 'Individual Fundraising Department'],
            ['Finance & Accounting', 'Finance & Accounting Department'],
            ['Business Process & Improvement', 'Business Process Improvement Department'],
            ['Research Monitoring & Evaluation', 'Research, Monitoring, & Evaluation Department'],
            ['CEO Office', 'CEO Office'],
            ['Internal Audit', 'Internal Audit Department'],
        ];
    }

    public function run(): void
    {
        foreach (self::departmentRows() as [$ticketingName, $officialName]) {
            $ticketingName = trim($ticketingName);
            $officialName = trim($officialName);

            if ($ticketingName === '') {
                continue;
            }

            Department::query()->updateOrCreate(
                ['name' => $ticketingName],
                ['description' => $officialName !== '' ? $officialName : null],
            );
        }
    }
}
