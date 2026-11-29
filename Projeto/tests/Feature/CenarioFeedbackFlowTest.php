<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CenarioFeedbackFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->criarTabelasCenario();
        $this->semearCenarios();

        $this->user = User::factory()->create();
    }

    public function test_fluxo_aceitar_na_variacao_a_adapta_reflexao_explicacao_e_comparacao(): void
    {
        $this->actingAs($this->user)
            ->post(route('cenario.store'), [
                'variacao' => 'A',
                'escolha' => 'aceitar',
            ])
            ->assertRedirect(route('cenario.reflexao'));

        $this->assertDatabaseHas('escolha_usuarios', [
            'user_id' => $this->user->id,
            'cenario_id' => 2,
            'acao_tomada' => 'aceitar',
        ]);

        $this->actingAs($this->user)
            ->get(route('cenario.reflexao'))
            ->assertOk()
            ->assertSee('Você clicou em "Aceitar Tudo"')
            ->assertSee('Você optou por aceitar os cookies. O que mais chamou sua atenção ao tomar essa decisão?');

        $this->actingAs($this->user)
            ->post(route('cenario.reflexao.salvar'), [
                'percepcao' => 'destaque_visual',
            ])
            ->assertRedirect(route('cenario.explicacao'));

        $this->actingAs($this->user)
            ->get(route('cenario.explicacao'))
            ->assertOk()
            ->assertSee('Como o destaque visual influenciou o caminho mais curto')
            ->assertSee('todos os cookies opcionais')
            ->assertSee('Sua escolha')
            ->assertSee('Sua percepção registrada:')
            ->assertSee('O botão de aceitar tinha muito mais destaque visual que as outras opções.');

        $this->actingAs($this->user)
            ->get(route('cenario.comparacao'))
            ->assertOk()
            ->assertSee('sua decisão foi: "Aceitar Tudo"')
            ->assertSee('Sua escolha');
    }

    public function test_fluxo_rejeitar_na_variacao_c_adapta_feedback_para_confirmshaming(): void
    {
        $this->actingAs($this->user)
            ->post(route('cenario.store'), [
                'variacao' => 'C',
                'escolha' => 'rejeitar',
            ])
            ->assertRedirect(route('cenario.reflexao'));

        $this->actingAs($this->user)
            ->get(route('cenario.reflexao'))
            ->assertOk()
            ->assertSee('Você clicou em "Não, quero ter uma experiência limitada"')
            ->assertSee('Mesmo com a opção escrita como "experiência limitada", você decidiu rejeitar.');

        $this->actingAs($this->user)
            ->post(route('cenario.reflexao.salvar'), [
                'percepcao' => 'pressao_culpa',
            ])
            ->assertRedirect(route('cenario.explicacao'));

        $this->actingAs($this->user)
            ->get(route('cenario.explicacao'))
            ->assertOk()
            ->assertSee('Você manteve sua escolha apesar da linguagem de culpa')
            ->assertSee('apenas os cookies necessários para o funcionamento do site permaneceram ativos.');
    }

    public function test_configuracoes_na_variacao_b_identifica_efeito_padrao_ou_recusa_total(): void
    {
        // Usuário mantém as 3 opções pré-marcadas da variação B
        $this->actingAs($this->user)
            ->post(route('cenario.store'), [
                'variacao' => 'B',
                'origem' => 'configuracoes',
                'analiticos' => '1',
                'marketing' => '1',
                'personalizacao' => '1',
            ])
            ->assertRedirect(route('cenario.reflexao'));

        $this->assertDatabaseHas('escolha_usuarios', [
            'user_id' => $this->user->id,
            'cenario_id' => 3,
            'acao_tomada' => 'configurar_aceitou_todos',
        ]);

        $this->actingAs($this->user)
            ->get(route('cenario.explicacao'))
            ->assertOk()
            ->assertSee('Atenção ao efeito padrão dentro das configurações')
            ->assertSee('Analíticos: Ativo')
            ->assertSee('Marketing: Ativo')
            ->assertSee('Personalização: Ativo');

        // Agora usuário desmarca todas as opções opcionais
        $this->actingAs($this->user)
            ->post(route('cenario.store'), [
                'variacao' => 'B',
                'origem' => 'configuracoes',
            ])
            ->assertRedirect(route('cenario.reflexao'));

        $this->assertDatabaseHas('escolha_usuarios', [
            'user_id' => $this->user->id,
            'cenario_id' => 3,
            'acao_tomada' => 'configurar_rejeitou_opcionais',
        ]);

        $this->actingAs($this->user)
            ->get(route('cenario.explicacao'))
            ->assertOk()
            ->assertSee('Você superou duas barreiras para conseguir rejeitar')
            ->assertSee('Analíticos: Desativado');
    }

    public function test_configuracoes_parciais_lista_apenas_categorias_ativadas(): void
    {
        $this->actingAs($this->user)
            ->post(route('cenario.store'), [
                'variacao' => 'referencia',
                'origem' => 'configuracoes',
                'analiticos' => '1',
            ])
            ->assertRedirect(route('cenario.reflexao'));

        $this->assertDatabaseHas('escolha_usuarios', [
            'user_id' => $this->user->id,
            'cenario_id' => 1,
            'acao_tomada' => 'configurar_parcial',
        ]);

        $this->actingAs($this->user)
            ->get(route('cenario.explicacao'))
            ->assertOk()
            ->assertSee('além dos cookies necessários, você ativou: Analíticos.');
    }

    private function criarTabelasCenario(): void
    {
        Schema::create('cenarios', function (Blueprint $table): void {
            $table->id();
            $table->string('variacao', 20)->unique();
            $table->string('nome', 100);
            $table->string('mecanismo', 50);
        });

        Schema::create('mecanismos', function (Blueprint $table): void {
            $table->id();
            $table->string('nome', 100)->unique();
            $table->text('descricao');
        });

        Schema::create('cenario_mecanismo', function (Blueprint $table): void {
            $table->unsignedBigInteger('cenario_id');
            $table->unsignedBigInteger('mecanismo_id');
            $table->text('explicacao');
            $table->primary(['cenario_id', 'mecanismo_id']);
        });

        Schema::create('escolha_usuarios', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('cenario_id');
            $table->string('acao_tomada', 255);
            $table->string('reflexao', 50)->nullable();
            $table->timestamps();
        });
    }

    private function semearCenarios(): void
    {
        DB::table('cenarios')->insert([
            ['id' => 1, 'variacao' => 'referencia', 'nome' => 'Versão de Referência', 'mecanismo' => 'nenhum'],
            ['id' => 2, 'variacao' => 'A', 'nome' => 'Destaque para aceitar', 'mecanismo' => 'interferencia_visual'],
            ['id' => 3, 'variacao' => 'B', 'nome' => 'Aceitar + configurar', 'mecanismo' => 'obstrucao_preselecao'],
            ['id' => 4, 'variacao' => 'C', 'nome' => 'Linguagem persuasiva', 'mecanismo' => 'Confirmshaming'],
        ]);

        DB::table('mecanismos')->insert([
            ['id' => 1, 'nome' => 'Interferência visual', 'descricao' => 'Usa diferenças de destaque visual para favorecer uma opção.'],
            ['id' => 2, 'nome' => 'Obstrução', 'descricao' => 'Cria dificuldades ou etapas adicionais para realizar uma escolha.'],
            ['id' => 3, 'nome' => 'Efeito padrão', 'descricao' => 'Deixa opções previamente selecionadas, favorecendo sua manutenção.'],
            ['id' => 4, 'nome' => 'Confirmshaming', 'descricao' => 'Usa linguagem que provoca culpa ou constrangimento para influenciar uma escolha.'],
        ]);

        DB::table('cenario_mecanismo')->insert([
            ['cenario_id' => 2, 'mecanismo_id' => 1, 'explicacao' => 'O botão de aceitar recebe mais destaque visual que as alternativas.'],
            ['cenario_id' => 3, 'mecanismo_id' => 2, 'explicacao' => 'A opção de rejeitar não aparece no primeiro nível: é necessário abrir as configurações.'],
            ['cenario_id' => 3, 'mecanismo_id' => 3, 'explicacao' => 'As opções de cookies opcionais aparecem previamente selecionadas nas configurações.'],
            ['cenario_id' => 4, 'mecanismo_id' => 4, 'explicacao' => 'O texto dos botões associa aceitar a uma experiência melhor e rejeitar a uma experiência limitada, pressionando a decisão.'],
        ]);
    }
}
