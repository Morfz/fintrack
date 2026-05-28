<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Keuangan FinTrack</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
body { font-size: 12px; color: #1f2937; padding: 30px; }
.header { border-bottom: 3px solid #6366f1; padding-bottom: 15px; margin-bottom: 20px; }
.header h1 { font-size: 22px; color: #6366f1; font-weight: bold; }
.header p { color: #6b7280; margin-top: 3px; font-size: 11px; }
.summary { display: flex; gap: 15px; margin-bottom: 20px; }
.summary-card { flex: 1; padding: 12px; border-radius: 8px; }
.summary-card.income { background: #ecfdf5; border: 1px solid #d1fae5; }
.summary-card.expense { background: #fff1f2; border: 1px solid #ffe4e6; }
.summary-card.balance { background: #f5f3ff; border: 1px solid #ede9fe; }
.summary-card .label { font-size: 10px; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
.summary-card .value { font-size: 14px; font-weight: bold; margin-top: 4px; }
.summary-card.income .value { color: #059669; }
.summary-card.expense .value { color: #e11d48; }
.summary-card.balance .value { color: #7c3aed; }
table { width: 100%; border-collapse: collapse; }
thead th { background: #6366f1; color: white; font-size: 10px; font-weight: 600; text-transform: uppercase; padding: 8px 10px; text-align: left; }
tbody tr:nth-child(even) { background: #f9fafb; }
tbody td { padding: 7px 10px; font-size: 11px; border-bottom: 1px solid #f3f4f6; }
.income-text { color: #059669; font-weight: 600; }
.expense-text { color: #e11d48; font-weight: 600; }
.footer { margin-top: 20px; text-align: center; color: #9ca3af; font-size: 10px; }
</style>
</head>
<body>
<div class="header">
    <h1>FinTrack — Laporan Keuangan</h1>
    <p>Periode: {{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }} — {{ $user->name }}</p>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
</div>

<div class="summary">
    <div class="summary-card income">
        <div class="label">Pemasukan</div>
        <div class="value">Rp {{ number_format($report['income'], 0, ',', '.') }}</div>
    </div>
    <div class="summary-card expense">
        <div class="label">Pengeluaran</div>
        <div class="value">Rp {{ number_format($report['expense'], 0, ',', '.') }}</div>
    </div>
    <div class="summary-card balance">
        <div class="label">Saldo Bersih</div>
        <div class="value">Rp {{ number_format($report['balance'], 0, ',', '.') }}</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Jenis</th>
            <th style="text-align:right">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($report['transactions'] as $tx)
        <tr>
            <td>{{ $tx->date->format('d/m/Y') }}</td>
            <td>{{ $tx->description }}</td>
            <td>{{ $tx->category->name ?? '-' }}</td>
            <td class="{{ $tx->type === 'income' ? 'income-text' : 'expense-text' }}">
                {{ $tx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
            </td>
            <td style="text-align:right" class="{{ $tx->type === 'income' ? 'income-text' : 'expense-text' }}">
                {{ $tx->type === 'income' ? '+' : '-' }} {{ number_format($tx->amount, 0, ',', '.') }}
            </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:20px;color:#9ca3af">Tidak ada transaksi</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <p>Laporan dibuat otomatis oleh FinTrack &mdash; {{ config('app.url') }}</p>
</div>
</body>
</html>
