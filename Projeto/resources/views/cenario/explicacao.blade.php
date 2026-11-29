@extends('layout')

@section('titulo', 'Explicação')

@section('conteudo')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <h2 class="fw-bold mb-3">O que estava acontecendo</h2>

            <x-resumo-escolha :resumo="$dados['resumo']" :mostrarEfeito="true" />

            <div class="alert alert-{{ $dados['estilo_card'] }} mb-3">
                <h3 class="h6 fw-bold mb-1">{{ $dados['titulo_analise'] }}</h3>
                <p class="mb-0 small">{{ $dados['texto_analise'] }}</p>
                @if ($dados['texto_reflexao'])
                    <p class="mb-0 small mt-2 pt-2 border-top">
                        <strong>Sua percepção registrada:</strong> "{{ $dados['texto_reflexao'] }}"
                    </p>
                @endif
            </div>

            <div class="border rounded-3 p-3 mb-3 bg-white">
                <p class="text-muted small mb-2">Representação do banner que você utilizou:</p>
                <div class="cookie-banner-botoes {{ $dados['empilhado'] ? 'banner-empilhado' : '' }}">
                    @foreach ($dados['preview'] as $botao)
                        <span class="{{ $botao['classe'] }} {{ $botao['selecionado'] ? 'preview-selecionado' : '' }}">
                            {{ $botao['label'] }}
                            @if ($botao['selecionado'])
                                <span class="escolha-tag">Sua escolha</span>
                            @endif
                        </span>
                    @endforeach
                </div>
            </div>

            @forelse ($cenario->mecanismos as $mecanismo)
                <div class="mb-3">
                    <h3 class="h5">{{ $mecanismo->nome }}</h3>
                    <p>{{ $mecanismo->pivot->explicacao }}</p>
                </div>
            @empty
                <p>Esta versão apresenta alternativas equilibradas, sem mecanismos de padrões enganosos associados.</p>
            @endforelse

            <div class="alert alert-secondary mt-4">
                Ao analisar banners de cookies, observe se as alternativas possuem condições semelhantes de destaque e acesso.
            </div>

            <a href="{{ route('cenario.comparacao') }}" class="btn btn-primary">Continuar para comparação</a>
        </div>
    </div>
@endsection
