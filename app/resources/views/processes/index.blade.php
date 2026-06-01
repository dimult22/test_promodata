<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контроль выполнения процессов</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        h1 { margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.6rem 0.8rem; border: 1px solid #ddd; text-align: left; }
        th { background: #f5f5f5; font-weight: 600; }
        tr.error { background-color: #fde8e8; color: #b91c1c; }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h1>Контроль выполнения процессов</h1>

<table>
    <thead>
        <tr>
            <th>Дата процесса</th>
            <th>Время выполнения (сек)</th>
            <th>PID процесса</th>
            <th>Статус</th>
            <th>Файл</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($processes as $process)
            <tr class="{{ $process->isError() ? 'error' : '' }}">
                <td>{{ $process->start_datetime->format('d.m.Y H:i:s') }}</td>
                <td>{{ $process->exec_time ?? '—' }}</td>
                <td>{{ $process->pid }}</td>
                <td>{{ $process->status->name }}</td>
                <td>
                    @if ($process->isFinished() && $process->file_save_path)
                        <a target="_blank" href="{{ route('processes.download', $process) }}">
                            {{ basename($process->file_save_path) }}
                        </a>
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#888;">Процессы не найдены</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
