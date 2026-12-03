<?php

namespace App\Exports\Inquiry;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Facades\Excel;

class FormExport implements 
    FromView,
    WithEvents,
    ShouldQueue
{
    use Exportable;

    protected $inquiry, $field, $data;

    public function __construct($inquiry, $field, $data)
    {
        $this->inquiry = $inquiry;
        $this->field = $field;
        $this->data = $data;
    }

    public function store($fileName, $disk = null, $writerType = null, $diskOptions = [])
    {
        $filePath = 'export/inquiry/' . $fileName;
        Excel::store($this, $filePath, $disk, $writerType, $diskOptions);
        return $filePath;
    }

    public function view(): View
    {
        $inquiry = $this->inquiry;

        return view('apps.inquiries.form.includes.export', [
            'inquiry' => $inquiry,
            'fields' => $this->field,
            'data' => $this->data
        ]);
    }

    /**
     * menambahkan style untuk excel
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $styleHeader = [
                    'font' => [
                        'bold' => true,
                        'size' => 12
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                ];
                $styleContent = [
                    'borders' => [
                        'font' => [
                            'size' => 12
                        ],
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                ];
                $styleTotalSistem = [
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                    ],
                ];
            },
        ];
    }
}
