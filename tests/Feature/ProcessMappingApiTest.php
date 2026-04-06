<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Document;
use App\Models\Process;
use App\Models\Responsible;
use App\Models\Tool;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProcessMappingApiTest extends TestCase
{
    use RefreshDatabase;

    // ─── Testes de Áreas ──────────────────────────────────────────────

    #[Test]
    public function pode_listar_areas(): void
    {
        Area::factory()->count(3)->create();

        $response = $this->getJson('/api/areas');

        $response->assertOk()
                 ->assertJsonPath('success', true)
                 ->assertJsonStructure([
                     'success', 'message', 'data' => ['data'],
                 ]);
    }

    #[Test]
    public function pode_criar_area(): void
    {
        $response = $this->postJson('/api/areas', [
            'name'        => 'Área de Pessoas',
            'description' => 'Gestão de pessoas e RH',
            'icon'        => 'users',
            'color'       => '#3B82F6',
        ]);

        $response->assertCreated()
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('data.name', 'Área de Pessoas');

        $this->assertDatabaseHas('areas', ['name' => 'Área de Pessoas']);
    }

    #[Test]
    public function validacao_impede_area_sem_nome(): void
    {
        $response = $this->postJson('/api/areas', [
            'description' => 'Sem nome',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors('name');
    }

    #[Test]
    public function validacao_impede_cor_invalida(): void
    {
        $response = $this->postJson('/api/areas', [
            'name'  => 'Teste',
            'color' => 'invalid',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors('color');
    }

    #[Test]
    public function pode_visualizar_area(): void
    {
        $area = Area::factory()->create();

        $response = $this->getJson("/api/areas/{$area->id}");

        $response->assertOk()
                 ->assertJsonPath('data.id', $area->id);
    }

    #[Test]
    public function pode_atualizar_area(): void
    {
        $area = Area::factory()->create();

        $response = $this->putJson("/api/areas/{$area->id}", [
            'name' => 'Nome Atualizado',
        ]);

        $response->assertOk()
                 ->assertJsonPath('data.name', 'Nome Atualizado');
    }

    #[Test]
    public function pode_remover_area(): void
    {
        $area = Area::factory()->create();

        $response = $this->deleteJson("/api/areas/{$area->id}");

        $response->assertOk();
        $this->assertSoftDeleted('areas', ['id' => $area->id]);
    }

    #[Test]
    public function pode_buscar_areas_por_nome(): void
    {
        Area::factory()->create(['name' => 'Financeiro']);
        Area::factory()->create(['name' => 'Tecnologia']);

        $response = $this->getJson('/api/areas?search=Finan');

        $response->assertOk();
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals('Financeiro', $data[0]['name']);
    }

    // ─── Testes de Processos ──────────────────────────────────────────

    #[Test]
    public function pode_criar_processo_raiz(): void
    {
        $area = Area::factory()->create();

        $response = $this->postJson('/api/processes', [
            'area_id'  => $area->id,
            'name'     => 'Recrutamento e Seleção',
            'type'     => 'hybrid',
            'status'   => 'active',
            'priority' => 'high',
        ]);

        $response->assertCreated()
                 ->assertJsonPath('data.name', 'Recrutamento e Seleção')
                 ->assertJsonPath('data.is_root', true);
    }

    #[Test]
    public function pode_criar_subprocess(): void
    {
        $area = Area::factory()->create();
        $parent = Process::factory()->create(['area_id' => $area->id]);

        $response = $this->postJson('/api/processes', [
            'area_id'   => $area->id,
            'parent_id' => $parent->id,
            'name'      => 'Subprocesso Filho',
            'type'      => 'manual',
        ]);

        $response->assertCreated()
                 ->assertJsonPath('data.parent_id', $parent->id)
                 ->assertJsonPath('data.is_root', false);
    }

    #[Test]
    public function pode_criar_subprocess_com_ferramentas_e_responsaveis(): void
    {
        $area = Area::factory()->create();
        $tool = Tool::factory()->create();
        $responsible = Responsible::factory()->create();
        $document = Document::factory()->create();

        $response = $this->postJson('/api/processes', [
            'area_id' => $area->id,
            'name'    => 'Processo Completo',
            'tools'   => [
                ['id' => $tool->id, 'notes' => 'Gestão de tarefas'],
            ],
            'responsibles' => [
                ['id' => $responsible->id, 'notes' => 'Líder do processo'],
            ],
            'documents' => [
                ['id' => $document->id, 'notes' => 'Manual de referência'],
            ],
        ]);

        $response->assertCreated();

        $process = Process::find($response->json('data.id'));
        $this->assertCount(1, $process->tools);
        $this->assertCount(1, $process->responsibles);
        $this->assertCount(1, $process->documents);
        $this->assertEquals('Gestão de tarefas', $process->tools->first()->pivot->notes);
    }

    #[Test]
    public function pode_visualizar_processo_com_subarvore(): void
    {
        $area = Area::factory()->create();
        $parent = Process::factory()->create(['area_id' => $area->id]);
        $child = Process::factory()->create(['area_id' => $area->id, 'parent_id' => $parent->id]);
        Process::factory()->create(['area_id' => $area->id, 'parent_id' => $child->id]);

        $response = $this->getJson("/api/processes/{$parent->id}");

        $response->assertOk()
                 ->assertJsonPath('data.id', $parent->id);

        // Verifica que a sub-árvore recursiva está presente
        $children = $response->json('data.children');
        $this->assertNotEmpty($children);
    }

    #[Test]
    public function pode_filtrar_processos_por_status(): void
    {
        $area = Area::factory()->create();
        Process::factory()->create(['area_id' => $area->id, 'status' => 'active']);
        Process::factory()->create(['area_id' => $area->id, 'status' => 'draft']);

        $response = $this->getJson('/api/processes?status=active');

        $response->assertOk();
        $data = $response->json('data.data');
        foreach ($data as $process) {
            $this->assertEquals('active', $process['status']);
        }
    }

    #[Test]
    public function pode_filtrar_processos_por_tipo(): void
    {
        $area = Area::factory()->create();
        Process::factory()->create(['area_id' => $area->id, 'type' => 'manual']);
        Process::factory()->create(['area_id' => $area->id, 'type' => 'systemic']);

        $response = $this->getJson('/api/processes?type=systemic');

        $response->assertOk();
        $data = $response->json('data.data');
        foreach ($data as $process) {
            $this->assertEquals('systemic', $process['type']);
        }
    }

    #[Test]
    public function pode_mover_processo(): void
    {
        $area = Area::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);
        $newParent = Process::factory()->create(['area_id' => $area->id]);

        $response = $this->patchJson("/api/processes/{$process->id}/move", [
            'parent_id' => $newParent->id,
        ]);

        $response->assertOk();
        $this->assertEquals($newParent->id, $process->fresh()->parent_id);
    }

    #[Test]
    public function nao_pode_mover_processo_para_si_mesmo(): void
    {
        $area = Area::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);

        $response = $this->patchJson("/api/processes/{$process->id}/move", [
            'parent_id' => $process->id,
        ]);

        $response->assertStatus(422);
    }

    #[Test]
    public function pode_obter_breadcrumb(): void
    {
        $area = Area::factory()->create();
        $root = Process::factory()->create(['area_id' => $area->id, 'name' => 'Raiz']);
        $child = Process::factory()->create(['area_id' => $area->id, 'parent_id' => $root->id, 'name' => 'Filho']);
        $grandchild = Process::factory()->create(['area_id' => $area->id, 'parent_id' => $child->id, 'name' => 'Neto']);

        $response = $this->getJson("/api/processes/{$grandchild->id}/breadcrumb");

        $response->assertOk()
                 ->assertJsonPath('data.breadcrumb', ['Raiz', 'Filho', 'Neto'])
                 ->assertJsonPath('data.depth', 2);
    }

    #[Test]
    public function pode_remover_processo(): void
    {
        $area = Area::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);

        $response = $this->deleteJson("/api/processes/{$process->id}");

        $response->assertOk();
        $this->assertSoftDeleted('processes', ['id' => $process->id]);
    }

    // ─── Testes de Árvore ─────────────────────────────────────────────

    #[Test]
    public function pode_carregar_arvore_completa_de_area(): void
    {
        $area = Area::factory()->create();
        $root = Process::factory()->create(['area_id' => $area->id]);
        $child = Process::factory()->create(['area_id' => $area->id, 'parent_id' => $root->id]);
        Process::factory()->create(['area_id' => $area->id, 'parent_id' => $child->id]);

        $response = $this->getJson("/api/areas/{$area->id}/tree");

        $response->assertOk()
                 ->assertJsonStructure([
                     'data' => [
                         'id', 'name', 'processes',
                     ],
                 ]);
    }

    // ─── Testes de Ferramentas ────────────────────────────────────────

    #[Test]
    public function pode_criar_ferramenta(): void
    {
        $response = $this->postJson('/api/tools', [
            'name'     => 'Trello',
            'url'      => 'https://trello.com',
            'category' => 'Gestão de Projetos',
        ]);

        $response->assertCreated()
                 ->assertJsonPath('data.name', 'Trello');
    }

    #[Test]
    public function pode_listar_ferramentas(): void
    {
        Tool::factory()->count(3)->create();

        $response = $this->getJson('/api/tools');

        $response->assertOk();
    }

    // ─── Testes de Responsáveis ───────────────────────────────────────

    #[Test]
    public function pode_criar_responsavel(): void
    {
        $response = $this->postJson('/api/responsibles', [
            'name'       => 'Equipe de RH',
            'email'      => 'rh@empresa.com',
            'department' => 'Recursos Humanos',
        ]);

        $response->assertCreated()
                 ->assertJsonPath('data.name', 'Equipe de RH');
    }

    // ─── Testes de Documentos ─────────────────────────────────────────

    #[Test]
    public function pode_criar_documento(): void
    {
        $response = $this->postJson('/api/documents', [
            'name' => 'Manual de Processos',
            'type' => 'PDF',
        ]);

        $response->assertCreated()
                 ->assertJsonPath('data.name', 'Manual de Processos');
    }

    // ─── Testes de Dashboard ──────────────────────────────────────────

    #[Test]
    public function pode_obter_estatisticas(): void
    {
        $area = Area::factory()->create();
        Process::factory()->count(5)->create(['area_id' => $area->id]);

        $response = $this->getJson('/api/dashboard/stats');

        $response->assertOk()
                 ->assertJsonStructure([
                     'data' => [
                         'totals' => ['areas', 'processes', 'root_processes'],
                         'processes_by_type',
                         'processes_by_status',
                         'processes_by_priority',
                     ],
                 ]);
    }

    #[Test]
    public function pode_obter_visao_geral(): void
    {
        $area = Area::factory()->create();
        Process::factory()->count(3)->create(['area_id' => $area->id]);

        $response = $this->getJson('/api/dashboard/overview');

        $response->assertOk()
                 ->assertJsonPath('success', true);
    }

    // ─── Testes de Erros ──────────────────────────────────────────────

    #[Test]
    public function retorna_404_para_recurso_inexistente(): void
    {
        $response = $this->getJson('/api/areas/99999');

        $response->assertNotFound();
    }

    #[Test]
    public function retorna_404_para_endpoint_inexistente(): void
    {
        $response = $this->getJson('/api/nao-existe');

        $response->assertNotFound();
    }

    // ─── Testes de Changelog de Relações ──────────────────────────────

    #[Test]
    public function registra_changelog_ao_atualizar_ferramentas_do_processo(): void
    {
        $area = Area::factory()->create();
        $tool1 = Tool::factory()->create();
        $tool2 = Tool::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);
        $process->tools()->attach($tool1->id, ['notes' => 'Original']);

        $response = $this->putJson("/api/processes/{$process->id}", [
            'area_id' => $area->id,
            'name'    => $process->name,
            'tools'   => [
                ['id' => $tool2->id, 'notes' => 'Nova ferramenta'],
            ],
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('process_changes', [
            'process_id' => $process->id,
            'action'     => 'relations_updated',
        ]);

        $change = $process->changes()->where('action', 'relations_updated')->latest()->first();
        $this->assertNotNull($change);
        $this->assertStringContainsString('ferramentas', $change->description);
    }

    #[Test]
    public function registra_changelog_ao_atualizar_responsaveis_do_processo(): void
    {
        $area = Area::factory()->create();
        $responsible = Responsible::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);

        $response = $this->putJson("/api/processes/{$process->id}", [
            'area_id'      => $area->id,
            'name'         => $process->name,
            'responsibles' => [
                ['id' => $responsible->id, 'notes' => 'Novo responsável'],
            ],
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('process_changes', [
            'process_id' => $process->id,
            'action'     => 'relations_updated',
        ]);

        $change = $process->changes()->where('action', 'relations_updated')->latest()->first();
        $this->assertStringContainsString('responsáveis', $change->description);
    }

    #[Test]
    public function registra_changelog_ao_atualizar_documentos_do_processo(): void
    {
        $area = Area::factory()->create();
        $document = Document::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);

        $response = $this->putJson("/api/processes/{$process->id}", [
            'area_id'   => $area->id,
            'name'      => $process->name,
            'documents' => [
                ['id' => $document->id, 'notes' => 'Novo documento'],
            ],
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('process_changes', [
            'process_id' => $process->id,
            'action'     => 'relations_updated',
        ]);

        $change = $process->changes()->where('action', 'relations_updated')->latest()->first();
        $this->assertStringContainsString('documentos', $change->description);
    }

    #[Test]
    public function nao_registra_changelog_de_relacoes_quando_nao_ha_mudanca(): void
    {
        $area = Area::factory()->create();
        $tool = Tool::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);
        $process->tools()->attach($tool->id, ['notes' => 'Mesma nota']);

        $response = $this->putJson("/api/processes/{$process->id}", [
            'area_id' => $area->id,
            'name'    => $process->name,
            'tools'   => [
                ['id' => $tool->id, 'notes' => 'Mesma nota'],
            ],
        ]);

        $response->assertOk();

        $this->assertDatabaseMissing('process_changes', [
            'process_id' => $process->id,
            'action'     => 'relations_updated',
        ]);
    }

    #[Test]
    public function changelog_de_relacoes_mostra_from_to_detalhado(): void
    {
        $area = Area::factory()->create();
        $tool1 = Tool::factory()->create();
        $tool2 = Tool::factory()->create();
        $process = Process::factory()->create(['area_id' => $area->id]);
        $process->tools()->attach($tool1->id, ['notes' => 'Ferramenta original']);

        $this->putJson("/api/processes/{$process->id}", [
            'area_id' => $area->id,
            'name'    => $process->name,
            'tools'   => [
                ['id' => $tool2->id, 'notes' => 'Nova ferramenta'],
            ],
        ])->assertOk();

        $response = $this->getJson("/api/processes/{$process->id}/changelog");

        $response->assertOk();

        $changelog = $response->json('data.changelog');
        $relationChange = collect($changelog)->firstWhere('action', 'relations_updated');

        $this->assertNotNull($relationChange);
        $this->assertArrayHasKey('ferramentas', $relationChange['changes']);
        $this->assertArrayHasKey('from', $relationChange['changes']['ferramentas']);
        $this->assertArrayHasKey('to', $relationChange['changes']['ferramentas']);
        $this->assertArrayHasKey('added', $relationChange['changes']['ferramentas']);
        $this->assertArrayHasKey('removed', $relationChange['changes']['ferramentas']);
        $this->assertContains($tool2->id, $relationChange['changes']['ferramentas']['added']);
        $this->assertContains($tool1->id, $relationChange['changes']['ferramentas']['removed']);
    }
}
