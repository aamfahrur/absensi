<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $classId;

    public function __construct($classId = null)
    {
        $this->classId = $classId;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Student::with('class');
        
        if ($this->classId) {
            $query->where('class_id', $this->classId);
        }
        
        return $query->get()->map(function ($student) {
            return [
                'nisn' => $student->nisn,
                'nis' => $student->student_id,
                'nama' => $student->name,
                'kelas' => $student->class->name ?? '-',
                'jenis_kelamin' => $student->gender == 'L' ? 'Laki-laki' : 'Perempuan',
                'tanggal_lahir' => $student->birth_date->format('d/m/Y'),
                'telepon' => $student->phone ?? '-',
                'alamat' => $student->address ?? '-',
                'nama_ortu' => $student->parent_name ?? '-',
                'telepon_ortu' => $student->parent_phone ?? '-',
                'barcode' => $student->barcode,
                'status' => $student->is_active ? 'Aktif' : 'Tidak Aktif',
                'dibuat' => $student->created_at->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'NISN',
            'NIS',
            'Nama',
            'Kelas',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Telepon',
            'Alamat',
            'Nama Orang Tua',
            'Telepon Orang Tua',
            'Barcode',
            'Status',
            'Dibuat',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 15,
            'C' => 25,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 30,
            'I' => 25,
            'J' => 15,
            'K' => 20,
            'L' => 12,
            'M' => 20,
        ];
    }
}
