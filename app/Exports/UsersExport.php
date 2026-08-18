<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class UsersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::select('id', 'name', 'phone', 'type', 'created_at')->get();
    }
    public function headings(): array
    {
        return [
            '#',
            'الاسم',
            'رقم الهاتف',
            'نوع الحساب',
            'تاريخ الإنشاء',
        ];
    }
    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->phone,
            $user->type === 'owner' ? 'مالك' : 'مستخدم',
            $user->created_at ? $user->created_at->format('Y-m-d H:i') : '-',
        ];
    }
    public function styles(Worksheet $sheet)
    {
        // تنسيق سطر العناوين (الصف الأول)
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => '1F4E78'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // توسيط جميع البيانات عمودياً وأفقياً لجميع الصفوف
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle("A2:E{$highestRow}")->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // تحديد ارتفاع صف الهيدر
        $sheet->getRowDimension(1)->setRowHeight(30);

        return [];
    }
}
