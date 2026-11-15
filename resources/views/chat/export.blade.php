<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Transkrip — {{ $session->title }}</title>
    <style>
        @page { margin: 60px 50px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; line-height: 1.6; }
        h1 { font-size: 18px; color: #0f1f3d; margin: 0 0 4px; }
        .meta { color: #64748b; font-size: 10px; margin-bottom: 18px; }
        .meta td { padding: 1px 12px 1px 0; }
        hr { border: 0; border-top: 1px solid #dbe3ee; margin: 14px 0 18px; }
        .msg { margin-bottom: 14px; page-break-inside: avoid; }
        .who { font-weight: bold; font-size: 10px; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 3px; }
        .who.user { color: #2f4f8f; }
        .who.ai { color: #0f766e; }
        .body { padding: 8px 12px; border-radius: 6px; }
        .body.user { background: #eef2f7; }
        .body.ai { background: #f8fafc; border: 1px solid #e2e8f0; }
        .foot { position: fixed; bottom: -35px; left: 0; right: 0; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <h1>{{ $session->title }}</h1>

    <table class="meta">
        <tr><td>Persona</td><td>: {{ $personaName }}</td></tr>
        <tr><td>Topologi</td><td>: {{ strtoupper($session->topology ?? '-') }}</td></tr>
        <tr><td>Pewawancara</td><td>: {{ $user->name }}</td></tr>
        <tr><td>Diekspor</td><td>: {{ now()->format('d M Y, H:i') }}</td></tr>
    </table>
    <hr>

    @forelse ($messages as $m)
        @php
            $isUser = $m->role === 'user';
            $text = e($m->message);
            $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $text);
            $text = nl2br($text);
        @endphp
        <div class="msg">
            <div class="who {{ $isUser ? 'user' : 'ai' }}">{{ $isUser ? $user->name : $personaName }}</div>
            <div class="body {{ $isUser ? 'user' : 'ai' }}">{!! $text !!}</div>
        </div>
    @empty
        <p>Belum ada percakapan pada session ini.</p>
    @endforelse

    <div class="foot">PAIRE — Transkrip percakapan</div>
</body>
</html>