<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ripoti ya Matumizi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .meta { color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f3f3f3; }
        .right { text-align: right; }
        tfoot th { background: #fff; }
    </style>
</head>
<body>
    <h1>Ripoti ya Matumizi</h1>
    <div class="meta">
        @if($company)
            {{ $company->name }}<br>
        @endif
        Kuanzia {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
        mpaka {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}<br>
        Imetengenezwa: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Tarehe</th>
                <th>Kundi</th>
                <th>Maelezo</th>
                <th class="right">Kiasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->expense_date?->format('d/m/Y') }}</td>
                    <td>{{ $record->group->name ?? '—' }}</td>
                    <td>{{ $record->description ?: '—' }}</td>
                    <td class="right">{{ number_format((float) $record->amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Hakuna matumizi katika muda huu.</td>
                </tr>
            @endforelse
        </tbody>
        @if($records->isNotEmpty())
            <tfoot>
                <tr>
                    <th colspan="3" class="right">Jumla</th>
                    <th class="right">{{ number_format($jumla, 2) }}</th>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>
