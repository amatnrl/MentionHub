<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap MentionHub</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; color: #1f2937; font-size: 13px; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .subtitle { color: #6b7280; margin-bottom: 24px; }
        .stat { display: inline-block; margin-right: 32px; margin-bottom: 24px; }
        .stat .label { color: #6b7280; font-size: 12px; }
        .stat .value { font-size: 24px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; }
        th { color: #6b7280; font-weight: 600; text-transform: uppercase; font-size: 10px; }
        h2 { font-size: 14px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <h1>Rekap MentionHub</h1>
    <p class="subtitle">{{ $user->name }} &middot; Periode {{ $label }}</p>

    <div class="stat">
        <div class="label">TOTAL TANGKAPAN</div>
        <div class="value">{{ $summary['total'] }}</div>
    </div>

    <h2>Per Grup</h2>
    <table>
        <thead>
            <tr><th>Grup</th><th>Jumlah</th></tr>
        </thead>
        <tbody>
            @forelse ($summary['per_group'] as $group => $count)
                <tr><td>{{ $group }}</td><td>{{ $count }}</td></tr>
            @empty
                <tr><td colspan="2">Belum ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Per Kata Kunci</h2>
    <table>
        <thead>
            <tr><th>Kata Kunci</th><th>Jumlah</th></tr>
        </thead>
        <tbody>
            @forelse ($summary['per_keyword'] as $term => $count)
                <tr><td>{{ $term }}</td><td>{{ $count }}</td></tr>
            @empty
                <tr><td colspan="2">Belum ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
