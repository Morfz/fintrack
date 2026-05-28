<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        private int $userId,
        private int $month,
        private int $year
    ) {}

    public function collection()
    {
        return Transaction::withoutGlobalScopes()
            ->where('user_id', $this->userId)
            ->whereMonth('date', $this->month)
            ->whereYear('date', $this->year)
            ->with(['category' => fn($q) => $q->withoutGlobalScopes()])
            ->orderBy('date')
            ->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Kategori', 'Jenis', 'Deskripsi', 'Jumlah (Rp)'];
    }

    public function map($row): array
    {
        return [
            $row->date->format('d/m/Y'),
            $row->category?->name ?? '-',
            ucfirst($row->type === 'income' ? 'Pemasukan' : 'Pengeluaran'),
            $row->description,
            number_format((float) $row->amount, 0, ',', '.'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF6366F1']]],
        ];
    }
}
