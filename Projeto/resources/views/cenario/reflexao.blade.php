@extends('layout')

@section('titulo', 'Reflexão')

@section('conteudo')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <h2 class="fw-bold mb-2 text-center">O que você percebeu?</h2>

            <p class="text-muted mb-4 text-center">
                Antes de continuar, pense sobre a interface que você acabou de utilizar.
                Não há resposta certa ou errada nesta etapa.
            </p>

            <x-resumo-escolha :resumo="$dados['resumo']" />

            <form action="{{ route('cenario.reflexao.salvar') }}" method="POST">
                @csrf

                <fieldset>
                    <legend class="h5 mb-2">{{ $dados['pergunta'] }}</legend>

                    <p class="text-muted small mb-3">
                        Escolha a alternativa que melhor representa sua percepção.
                    </p>

                    <div class="list-group mb-4">
                        @foreach ($dados['opcoes'] as $valor => $texto)
                            <label class="list-group-item">
                                <input
                                    class="form-check-input me-2"
                                    type="radio"
                                    name="percepcao"
                                    value="{{ $valor }}"
                                    @checked(old('percepcao') === $valor)
                                    required
                                >
                                {{ $texto }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                @error('percepcao')
                    <p class="text-danger small">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn btn-primary w-100">
                    Continuar
                </button>
            </form>
        </div>
    </div>
@endsection
