<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }} Export</title>
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; color: #202124; font-size: 9px; }
        h1 { margin: 0 0 4px; font-size: 18px; }
        .meta { color: #6b7280; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th { background: #f3f4f6; text-align: left; font-weight: 700; }
        th, td { border: 1px solid #d1d5db; padding: 6px; vertical-align: top; word-wrap: break-word; }
        tr:nth-child(even) td { background: #fafafa; }
        .empty { text-align: center; padding: 20px; color: #6b7280; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <div class="meta">Generated {{ $generatedAt->format('M d, Y H:i') }} · {{ $rows->count() }} record(s)</div>

    <table>
        <thead>
            <tr>
                @foreach($columns as $heading => $resolver)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($columns as $resolver)
                        <td>{{ \App\Support\AdminTable::value($row, $resolver) }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="empty">No matching records.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
