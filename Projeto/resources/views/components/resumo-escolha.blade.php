@props(['resumo', 'mostrarEfeito' => false])

<div class="border rounded-3 p-3 mb-3 bg-white">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
        <span class="badge bg-secondary-subtle text-secondary-emphasis">Sua decisão na simulação</span>
    </div>

    <p class="fw-semibold mb-1">{{ $resumo['titulo_acao'] }}</p>

    @if ($mostrarEfeito)
        <p class="text-muted small mb-0">{{ $resumo['efeito_cookies'] }}</p>
    @endif

    @if (!empty($resumo['preferencias_lista']))
        <div class="d-flex flex-wrap gap-2 mt-2">
            @foreach ($resumo['preferencias_lista'] as $item)
                <span class="badge {{ $item['ativo'] ? 'text-bg-primary' : 'bg-light text-muted border' }}">
                    {{ $item['nome'] }}: {{ $item['ativo'] ? 'Ativo' : 'Desativado' }}
                </span>
            @endforeach
        </div>
    @endif
</div>
