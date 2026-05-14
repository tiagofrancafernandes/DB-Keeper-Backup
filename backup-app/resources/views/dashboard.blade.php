@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-text-primary">Histórico de Backups</h1>
        <form method="POST" action="/api/backup/trigger" target="_blank">
            @csrf
            <button type="submit" class="bg-primary-main hover:bg-primary-hover text-text-inverse font-medium rounded-lg px-4 py-2 text-sm transition-colors shadow-sm">
                Disparar Novo Backup
            </button>
        </form>
    </div>

    <div class="bg-bg-primary border border-light rounded-xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="bg-bg-secondary text-text-secondary text-xs font-medium uppercase px-4 py-3 border-b border-light">ID</th>
                    <th class="bg-bg-secondary text-text-secondary text-xs font-medium uppercase px-4 py-3 border-b border-light">Status</th>
                    <th class="bg-bg-secondary text-text-secondary text-xs font-medium uppercase px-4 py-3 border-b border-light">Conexões</th>
                    <th class="bg-bg-secondary text-text-secondary text-xs font-medium uppercase px-4 py-3 border-b border-light">Data</th>
                    <th class="bg-bg-secondary text-text-secondary text-xs font-medium uppercase px-4 py-3 border-b border-light">Log / Caminho</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($backups as $backup)
                    <tr class="hover:bg-bg-secondary border-b border-light last:border-0">
                        <td class="px-4 py-3 text-sm text-text-primary">#{{ $backup->id }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-block px-2 py-1 rounded-md text-xs font-semibold
                                {{ $backup->status->value === 'success' ? 'bg-green-100 text-green-700' : 
                                  ($backup->status->value === 'failed' ? 'bg-red-100 text-red-700' : 
                                  'bg-gray-100 text-gray-700') }}">
                                {{ strtoupper($backup->status->value) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-text-secondary">
                            {{ implode(', ', $backup->connections_requested ?? []) }}
                        </td>
                        <td class="px-4 py-3 text-sm text-text-secondary">
                            {{ $backup->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-text-secondary">
                            @if($backup->file_path)
                                <div class="text-primary-main truncate max-w-xs">{{ rtrim($backup->file_path, ',') }}</div>
                            @endif
                            @if($backup->error_log)
                                <div class="text-red-500 text-xs truncate max-w-xs">{{ $backup->error_log }}</div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-sm text-text-tertiary">
                            Nenhum backup registrado até o momento.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
