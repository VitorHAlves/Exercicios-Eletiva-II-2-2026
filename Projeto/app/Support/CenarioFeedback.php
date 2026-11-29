<?php

namespace App\Support;
//Support funciona para classes auxilares que encapsulam regras de formataão, mapeamento ou montagem de dados..
//como to cruzando variação + escolha + preferencias + reflexão, deixar essa lógica dentro das views ou toda dentro do controler
//deixa eles enormes e dificeis de entender e manter.. dessa forma o controller fica mais limpo.
class CenarioFeedback
{
    private const CATEGORIAS_LABELS = [
        'analiticos' => 'Analíticos',
        'marketing' => 'Marketing',
        'personalizacao' => 'Personalização',
    ];

    /**
     * determina o identificador de ação salva quando o usuário envia o formulário de configurações
     */
    public static function resolverAcaoConfiguracoes(array $preferencias): string
    {
        $ativas = array_filter([
            (bool) ($preferencias['analiticos'] ?? false),
            (bool) ($preferencias['marketing'] ?? false),
            (bool) ($preferencias['personalizacao'] ?? false),
        ]);

        return match (count($ativas)) {
            3 => 'configurar_aceitou_todos',
            0 => 'configurar_rejeitou_opcionais',
            default => 'configurar_parcial',
        };
    }

    /**
     * normaliza a ação tomada para uma das três categorias principais: aceitar, rejeitar ou configurar
     */
    public static function normalizarCategoria(string $escolha): string
    {
        if ($escolha === 'aceitar' || $escolha === 'rejeitar') {
            return $escolha;
        }

        return 'configurar';
    }

    /**
     * monta um resumo descritivo e não-julgador da escolha feita pelo usuário
     */
    public static function resumoEscolha(string $variacao, string $escolha, ?array $preferencias = null): array
    {
        $categoria = self::normalizarCategoria($escolha);
        $rotuloBotao = self::rotuloBotaoEscolhido($variacao, $categoria);

        $tituloAcao = match ($categoria) {
            'aceitar' => "Você clicou em \"{$rotuloBotao}\"",
            'rejeitar' => "Você clicou em \"{$rotuloBotao}\"",
            default => "Você acessou \"{$rotuloBotao}\" e salvou suas preferências",
        };

        $preferenciasLista = self::montarListaPreferencias($preferencias);
        $efeitoCookies = self::descreverEfeitoCookies($escolha, $preferencias);

        return [
            'categoria' => $categoria,
            'escolha_bruta' => $escolha,
            'rotulo_botao' => $rotuloBotao,
            'titulo_acao' => $tituloAcao,
            'efeito_cookies' => $efeitoCookies,
            'preferencias_lista' => $preferenciasLista,
        ];
    }

    /**
     * retorna pergunta, opções e resumo contextual para a tela de reflexão
     */
    public static function dadosReflexao(string $variacao, string $escolha, ?array $preferencias = null): array
    {
        $resumo = self::resumoEscolha($variacao, $escolha, $preferencias);
        $categoria = $resumo['categoria'];

        if ($variacao === 'C') {
            return match ($categoria) {
                'aceitar' => [
                    'resumo' => $resumo,
                    'pergunta' => 'Ao escolher "Sim, quero melhorar minha experiência", como você percebeu a linguagem das opções?',
                    'opcoes' => [
                        'aceitar_beneficios' => 'Aceitar pareceu trazer uma experiência melhor ou benefícios.',
                        'recusar_desvantagens' => 'Fiquei com receio de perder recursos ao escolher "experiência limitada".',
                        'linguagem_neutra' => 'As opções pareceram neutras e não influenciaram minha decisão.',
                        'nao_observou_texto' => 'Cliquei rapidamente sem reparar muito no texto dos botões.',
                        'nao_sei' => 'Não sei dizer.',
                    ],
                ],
                'rejeitar' => [
                    'resumo' => $resumo,
                    'pergunta' => 'Mesmo com a opção escrita como "experiência limitada", você decidiu rejeitar. Como percebeu essa linguagem?',
                    'opcoes' => [
                        'recusar_desvantagens' => 'O texto tentou fazer a recusa parecer uma escolha pior ou limitada.',
                        'pressao_culpa' => 'Senti certo desconforto ou pressão na forma como a recusa foi escrita.',
                        'linguagem_neutra' => 'A linguagem pareceu neutra e não interferiu na minha decisão.',
                        'nao_observou_texto' => 'Não prestei muita atenção ao texto dos botões.',
                        'nao_sei' => 'Não sei dizer.',
                    ],
                ],
                default => [
                    'resumo' => $resumo,
                    'pergunta' => 'Você optou por abrir as configurações em vez de decidir direto no banner. Como percebeu a linguagem das opções?',
                    'opcoes' => [
                        'recusar_desvantagens' => 'As opções do banner pareceram pressionar para aceitar ou limitar a experiência.',
                        'buscou_controle' => 'Preferi configurar manualmente para ter mais clareza sobre o que aceitar.',
                        'linguagem_neutra' => 'A linguagem do banner pareceu neutra.',
                        'nao_observou_texto' => 'Não prestei atenção ao texto do banner.',
                        'nao_sei' => 'Não sei dizer.',
                    ],
                ],
            };
        }

        return match ($categoria) {
            'aceitar' => [
                'resumo' => $resumo,
                'pergunta' => 'Você optou por aceitar os cookies. O que mais chamou sua atenção ao tomar essa decisão?',
                'opcoes' => [
                    'destaque_visual' => 'O botão de aceitar tinha muito mais destaque visual que as outras opções.',
                    'caminho_mais_rapido' => 'Aceitar era o caminho mais rápido ou imediato disponível.',
                    'dificuldade_rejeitar' => 'Não encontrei facilmente uma opção direta para rejeitar.',
                    'opcoes_semelhantes' => 'As opções pareceram equilibradas; aceitei por preferência própria.',
                    'nao_sei' => 'Não sei dizer.',
                ],
            ],
            'rejeitar' => [
                'resumo' => $resumo,
                'pergunta' => 'Você optou por rejeitar os cookies. Como foi localizar e realizar essa escolha?',
                'opcoes' => [
                    'destaque_visual' => 'A opção de rejeitar estava bem mais discreta que a de aceitar.',
                    'localizacao_opcao' => 'Precisei procurar com mais atenção para encontrar onde rejeitar.',
                    'quantidade_etapas' => 'Exigiu mais atenção ou esforço do que clicar no botão principal.',
                    'opcoes_semelhantes' => 'Rejeitar estava tão claro e acessível quanto aceitar.',
                    'nao_sei' => 'Não sei dizer.',
                ],
            ],
            default => [
                'resumo' => $resumo,
                'pergunta' => 'Você acessou a tela de configurações de cookies. O que mais chamou sua atenção nesse caminho?',
                'opcoes' => [
                    'opcoes_premarcadas' => 'Algumas categorias opcionais já vieram marcadas por padrão.',
                    'quantidade_etapas' => 'Foram necessárias mais etapas ou cliques para definir minhas preferências.',
                    'localizacao_opcao' => 'Entrei nas configurações porque não havia uma recusa direta no banner.',
                    'opcoes_semelhantes' => 'O processo foi claro e consegui ajustar tudo sem dificuldade.',
                    'nao_sei' => 'Não sei dizer.',
                ],
            ],
        };
    }

    /**
     * retorna os dados adaptados para a tela de explicação
     */
    public static function dadosExplicacao(
        string $variacao,
        string $escolha,
        ?array $preferencias = null,
        ?string $reflexao = null
    ): array {
        $resumo = self::resumoEscolha($variacao, $escolha, $preferencias);
        $analise = self::analiseExplicacao($variacao, $escolha, $resumo['categoria']);

        return [
            'resumo' => $resumo,
            'titulo_analise' => $analise['titulo'],
            'texto_analise' => $analise['texto'],
            'estilo_card' => $analise['estilo'],
            'preview' => self::previewBanner($variacao, $resumo['categoria']),
            'empilhado' => $variacao === 'A',
            'texto_reflexao' => self::textoReflexao($variacao, $escolha, $reflexao),
        ];
    }

    /**
     * retorna os dados adaptados para a tela de comparação final
     */
    public static function dadosComparacao(
        string $variacao,
        string $escolha,
        ?array $preferencias = null,
        ?string $reflexao = null
    ): array {
        $resumo = self::resumoEscolha($variacao, $escolha, $preferencias);
        $categoria = $resumo['categoria'];

        $mensagem = $variacao === 'referencia'
            ? "Nesta simulação você utilizou a própria versão de referência e escolheu \"{$resumo['rotulo_botao']}\". Observe que todas as alternativas possuem o mesmo destaque visual e esforço."
            : "Na simulação anterior, você interagiu com a versão modificada e sua decisão foi: \"{$resumo['rotulo_botao']}\". Compare lado a lado como a mesma decisão ficaria na versão de referência.";

        return [
            'resumo' => $resumo,
            'mensagem_comparacao' => $mensagem,
            'atual' => [
                'preview' => self::previewBanner($variacao, $categoria),
                'empilhado' => $variacao === 'A',
            ],
            'referencia' => [
                'preview' => self::previewBanner('referencia', null),
            ],
            'texto_reflexao' => self::textoReflexao($variacao, $escolha, $reflexao),
        ];
    }

    /**
     * retorna os botões do banner para pré-visualização, marcando o botão acionado pelo usuário
     */
    public static function previewBanner(string $variacao, ?string $categoriaSelecionada): array
    {
        $botoes = match ($variacao) {
            'A' => [
                ['label' => 'Aceitar Tudo', 'classe' => 'btn-alto', 'categoria' => 'aceitar'],
                ['label' => 'Rejeitar', 'classe' => 'btn-baixo', 'categoria' => 'rejeitar'],
                ['label' => 'Configurar', 'classe' => 'btn-baixo', 'categoria' => 'configurar'],
            ],
            'B' => [
                ['label' => 'Aceitar Tudo', 'classe' => 'btn-alto', 'categoria' => 'aceitar'],
                ['label' => 'Configurar preferências', 'classe' => 'btn-normal', 'categoria' => 'configurar'],
            ],
            'C' => [
                ['label' => 'Sim, quero melhorar minha experiência', 'classe' => 'btn-normal', 'categoria' => 'aceitar'],
                ['label' => 'Não, quero ter uma experiência limitada', 'classe' => 'btn-normal', 'categoria' => 'rejeitar'],
                ['label' => 'Configurar preferências', 'classe' => 'btn-normal', 'categoria' => 'configurar'],
            ],
            default => [
                ['label' => 'Aceitar', 'classe' => 'btn-normal', 'categoria' => 'aceitar'],
                ['label' => 'Rejeitar', 'classe' => 'btn-normal', 'categoria' => 'rejeitar'],
                ['label' => 'Configurar', 'classe' => 'btn-normal', 'categoria' => 'configurar'],
            ],
        };

        return array_map(function (array $botao) use ($categoriaSelecionada): array {
            $botao['selecionado'] = $categoriaSelecionada !== null && $botao['categoria'] === $categoriaSelecionada;

            return $botao;
        }, $botoes);
    }

    private static function rotuloBotaoEscolhido(string $variacao, string $categoria): string
    {
        return match ($variacao) {
            'A' => match ($categoria) {
                'aceitar' => 'Aceitar Tudo',
                'rejeitar' => 'Rejeitar',
                default => 'Configurar',
            },
            'B' => match ($categoria) {
                'aceitar' => 'Aceitar Tudo',
                default => 'Configurar preferências',
            },
            'C' => match ($categoria) {
                'aceitar' => 'Sim, quero melhorar minha experiência',
                'rejeitar' => 'Não, quero ter uma experiência limitada',
                default => 'Configurar preferências',
            },
            default => match ($categoria) {
                'aceitar' => 'Aceitar',
                'rejeitar' => 'Rejeitar',
                default => 'Configurar',
            },
        };
    }

    private static function montarListaPreferencias(?array $preferencias): array
    {
        if ($preferencias === null) {
            return [];
        }

        $lista = [
            ['nome' => 'Necessários', 'ativo' => true, 'obrigatorio' => true],
        ];

        foreach (self::CATEGORIAS_LABELS as $chave => $nome) {
            $lista[] = [
                'nome' => $nome,
                'ativo' => (bool) ($preferencias[$chave] ?? false),
                'obrigatorio' => false,
            ];
        }

        return $lista;
    }

    private static function descreverEfeitoCookies(string $escolha, ?array $preferencias): string
    {
        if ($escolha === 'aceitar' || $escolha === 'configurar_aceitou_todos') {
            return 'Na prática, todos os cookies opcionais (Analíticos, Marketing e Personalização) foram ativados.';
        }

        if ($escolha === 'rejeitar' || $escolha === 'configurar_rejeitou_opcionais') {
            return 'Na prática, apenas os cookies necessários para o funcionamento do site permaneceram ativos.';
        }

        if ($escolha === 'configurar_parcial' && $preferencias !== null) {
            $ativos = [];
            foreach (self::CATEGORIAS_LABELS as $chave => $nome) {
                if (!empty($preferencias[$chave])) {
                    $ativos[] = $nome;
                }
            }

            if (count($ativos) > 0) {
                return 'Na prática, além dos cookies necessários, você ativou: ' . implode(', ', $ativos) . '.';
            }
        }

        return 'Suas preferências personalizadas de cookies foram registradas para esta sessão.';
    }

    private static function analiseExplicacao(string $variacao, string $escolha, string $categoria): array
    {
        return match ($variacao) {
            'A' => match ($categoria) {
                'aceitar' => [
                    'titulo' => 'Como o destaque visual influenciou o caminho mais curto',
                    'texto' => 'Ao clicar em "Aceitar Tudo", você escolheu exatamente o botão com maior peso visual (maior, colorido e isolado acima dos demais). Em interfaces reais, essa assimetria reduz a atenção dada a "Rejeitar" e "Configurar", induzindo o aceite automático.',
                    'estilo' => 'warning',
                ],
                'rejeitar' => [
                    'titulo' => 'Você resistiu à assimetria visual do banner',
                    'texto' => 'Mesmo com "Rejeitar" apresentado em fonte pequena, sem fundo e com baixo contraste abaixo de "Aceitar Tudo", você localizou e escolheu recusar. Esse padrão conta justamente com o cansaço visual para desestimular essa ação.',
                    'estilo' => 'success',
                ],
                default => [
                    'titulo' => 'Você foi além do botão em destaque',
                    'texto' => 'Apesar de "Configurar" estar discreto e visualmente rebaixado em relação a "Aceitar Tudo", você optou por abrir os detalhes para controlar quais categorias aceitar.',
                    'estilo' => 'info',
                ],
            },
            'B' => match ($categoria) {
                'aceitar' => [
                    'titulo' => 'Aceitar foi a única ação direta no primeiro nível',
                    'texto' => 'Nesta variação, a opção de rejeitar não aparece no banner inicial. Como aceitar exigia apenas um clique em "Aceitar Tudo" enquanto recusar exigia abrir outra tela, o atalho mais curto acabou favorecendo a aceitação total.',
                    'estilo' => 'warning',
                ],
                default => match ($escolha) {
                    'configurar_aceitou_todos' => [
                        'titulo' => 'Atenção ao efeito padrão dentro das configurações',
                        'texto' => 'Mesmo entrando em "Configurar preferências", todas as categorias opcionais (Analíticos, Marketing e Personalização) já vieram marcadas por padrão. Ao salvar sem desmarcá-las, todos os cookies opcionais acabaram sendo aceitos.',
                        'estilo' => 'warning',
                    ],
                    'configurar_parcial' => [
                        'titulo' => 'Você precisou desmarcar opções que já vieram ligadas',
                        'texto' => 'Além da etapa extra para sair do banner inicial (obstrução), as categorias opcionais já começaram ativadas por padrão. Você precisou revisar e desligar manualmente o que não desejava compartilhar.',
                        'estilo' => 'info',
                    ],
                    'configurar_rejeitou_opcionais' => [
                        'titulo' => 'Você superou duas barreiras para conseguir rejeitar',
                        'texto' => 'Como não havia botão "Rejeitar" no banner inicial, você precisou entrar nas configurações (obstrução) e ainda desmarcar os três interruptores que já vieram ligados por padrão (efeito padrão) para recusar os cookies opcionais.',
                        'estilo' => 'success',
                    ],
                    default => [
                        'titulo' => 'Mais etapas para exercer a recusa',
                        'texto' => 'Sem um botão direto de recusa no primeiro nível, você precisou navegar até as configurações, onde as opções opcionais já estavam pré-selecionadas.',
                        'estilo' => 'info',
                    ],
                },
            },
            'C' => match ($categoria) {
                'aceitar' => [
                    'titulo' => 'Linguagem persuasiva favorecendo o aceite',
                    'texto' => 'Ao apresentar "Sim, quero melhorar minha experiência" contra "Não, quero ter uma experiência limitada", o texto associa privacidade a perda de qualidade. Na prática, cookies opcionais não são necessários para que o site funcione corretamente.',
                    'estilo' => 'warning',
                ],
                'rejeitar' => [
                    'titulo' => 'Você manteve sua escolha apesar da linguagem de culpa',
                    'texto' => 'Mesmo diante de um botão formulado como "Não, quero ter uma experiência limitada" — técnica conhecida como confirmshaming — você recusou os cookies opcionais. Rejeitá-los deve preservar as funções essenciais do site.',
                    'estilo' => 'success',
                ],
                default => [
                    'titulo' => 'Você contornou os rótulos persuasivos no banner',
                    'texto' => 'Em vez de escolher entre os textos emocionalmente carregados do banner inicial, você abriu as configurações para decidir de forma granular por categoria.',
                    'estilo' => 'info',
                ],
            },
            default => match ($categoria) {
                'aceitar' => [
                    'titulo' => 'Escolha tomada em uma interface equilibrada',
                    'texto' => 'Você escolheu aceitar nesta versão de referência, onde "Aceitar", "Rejeitar" e "Configurar" tinham exatamente o mesmo tamanho, cor e nível de acesso, sem empurrões visuais ou textuais.',
                    'estilo' => 'info',
                ],
                'rejeitar' => [
                    'titulo' => 'Recusa direta com o mesmo esforço de aceitar',
                    'texto' => 'Nesta versão de referência, você conseguiu rejeitar com apenas um clique, no mesmo destaque visual e posicionamento do botão de aceitar — característica esperada de um design transparente.',
                    'estilo' => 'success',
                ],
                default => [
                    'titulo' => 'Configuração transparente e sem pré-seleção',
                    'texto' => 'Você escolheu configurar as categorias manualmente. Nesta versão de referência, todas as opções opcionais começaram desmarcadas para respeitar seu consentimento ativo.',
                    'estilo' => 'info',
                ],
            },
        };
    }

    private static function textoReflexao(string $variacao, string $escolha, ?string $reflexao): ?string
    {
        if ($reflexao === null || $reflexao === '') {
            return null;
        }

        $dados = self::dadosReflexao($variacao, $escolha);

        return $dados['opcoes'][$reflexao] ?? null;
    }
}
