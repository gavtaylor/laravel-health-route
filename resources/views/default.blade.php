<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Inline, because a health page that needs another host breaks under a Content-Security-Policy. --}}<style{!! ($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) ? ' nonce="'.e($nonce).'"' : '' !!}>
        *, ::before, ::after { box-sizing: border-box; }
        body { margin: 0; background: #f3f4f6; color: #111827; font: 14px/1.6 ui-sans-serif, system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
        main { display: flex; flex-direction: column; justify-content: center; gap: 24px; width: 100%; max-width: 768px; min-height: 100vh; margin: 0 auto; padding: 24px; }
        h1 { margin: 0; font-size: 20px; font-weight: 600; line-height: 1.4; }
        p { margin: 8px 0 0; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 24px; vertical-align: top; }
        th { background: #f9fafb; color: #6b7280; font-weight: 500; }
        td { border-top: 1px solid #f3f4f6; color: #6b7280; }
        td:first-child { color: #111827; }
        td:last-child { overflow-wrap: anywhere; }
        .card { overflow: hidden; border-radius: 8px; background: #fff; box-shadow: 0 10px 30px rgb(107 114 128 / .2); }
        .summary { display: flex; align-items: center; gap: 24px; padding: 16px 24px; }
        .maintenance { color: #b45309; font-weight: 500; }
        .status { white-space: nowrap; color: #374151; }
        .dot { display: inline-block; flex: none; width: 8px; height: 8px; margin-right: 8px; border-radius: 50%; }
        .summary .dot { width: 12px; height: 12px; margin: 0; }
        .up { background: #4ade80; }
        .degraded { background: #fbbf24; }
        .down { background: #dc2626; }
        @media (max-width: 480px) { th, td { padding: 12px; } }
    </style>
</head>
<body>
    <main>
        <div class="card summary">
            <span class="dot {{ $down ? 'down' : 'up' }}"></span>

            <div>
                <h1>Application {{ $down ? 'experiencing problems' : 'up' }}</h1>

                @if ($maintenance)
                    <p class="maintenance">In maintenance mode: visitors can't use the application.</p>
                @endif

                <p>
                    HTTP request received.

                    @if (defined('LARAVEL_START'))
                        Response rendered in {{ round((microtime(true) - LARAVEL_START) * 1000) }}ms.
                    @endif
                </p>
            </div>
        </div>

        @if ($checks !== [])
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Check</th>
                            <th>Status</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (collect($checks)->sortBy('name') as $check)
                            <tr>
                                <td>{{ $check->name }}</td>
                                <td class="status"><span class="dot {{ $check->status->value }}"></span>{{ ucfirst($check->status->value) }}</td>
                                <td>{{ $check->message ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
</body>
</html>
