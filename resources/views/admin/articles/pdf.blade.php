<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1e3c72; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #1e3c72; font-size: 18px; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        thead { background-color: #1e3c72; color: white; }
        th { padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 7px 8px; border-bottom: 1px solid #ddd; font-size: 11px; }
        tr:nth-child(even) { background-color: #f5f7ff; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PT. Sumber Cemerlang Kencana Permai</h2>
        <p>Laporan Data Artikel — Dicetak pada: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:20%">Foto</th>
                <th style="width:30%">Judul</th>
                <th style="width:15%">Kategori</th>
                <th style="width:30%">Isi Artikel</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $index => $article)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    @if($article->image)
                        @php
                            $path = storage_path('app/public/' . $article->image);
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = base64_encode(file_get_contents($path));
                            $src  = 'data:image/' . $type . ';base64,' . $data;
                        @endphp
                        <img src="{{ $src }}" width="80" height="55" style="object-fit:cover;">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->category }}</td>
                <td>{{ Str::limit($article->content, 80) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total: {{ $articles->count() }} artikel &nbsp;|&nbsp; PT. SCKP &copy; {{ now()->year }}
    </div>
</body>
</html>