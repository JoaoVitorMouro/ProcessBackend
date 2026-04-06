<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Document;
use App\Models\Process;
use App\Models\Responsible;
use App\Models\Tool;
use Illuminate\Database\Seeder;

/**
 * Seeder principal para popular o banco com dados de exemplo.
 *
 * Cria um cenário completo baseado no case, incluindo múltiplas áreas,
 * processos hierárquicos, ferramentas, responsáveis e documentos.
 *
 * Áreas criadas:
 * 1. Área de Pessoas (cenário do case)
 * 2. Financeiro
 * 3. Tecnologia da Informação
 * 4. Operações
 *
 * Execução: php artisan db:seed
 */
class ProcessMappingSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════════════════════════════════════════════════════════════
        // FERRAMENTAS E SISTEMAS
        // ═══════════════════════════════════════════════════════════════

        $trello = Tool::create([
            'name'        => 'Trello',
            'description' => 'Ferramenta de gestão de projetos e tarefas baseada em quadros Kanban.',
            'url'         => 'https://trello.com',
            'icon'        => 'trello',
            'category'    => 'Gestão de Projetos',
        ]);

        $notion = Tool::create([
            'name'        => 'Notion',
            'description' => 'Plataforma all-in-one para documentação, wikis e bases de dados.',
            'url'         => 'https://notion.so',
            'icon'        => 'notion',
            'category'    => 'Documentação',
        ]);

        $folhaPagamento = Tool::create([
            'name'        => 'Sistema de Folha de Pagamento',
            'description' => 'Sistema interno para processamento de folha de pagamento e rescisões.',
            'url'         => null,
            'icon'        => 'calculator',
            'category'    => 'RH / Financeiro',
        ]);

        $slack = Tool::create([
            'name'        => 'Slack',
            'description' => 'Plataforma de comunicação corporativa por canais.',
            'url'         => 'https://slack.com',
            'icon'        => 'slack',
            'category'    => 'Comunicação',
        ]);

        $jira = Tool::create([
            'name'        => 'Jira',
            'description' => 'Ferramenta de gestão de projetos ágeis e rastreamento de issues.',
            'url'         => 'https://www.atlassian.com/software/jira',
            'icon'        => 'jira',
            'category'    => 'Gestão de Projetos',
        ]);

        $github = Tool::create([
            'name'        => 'GitHub',
            'description' => 'Plataforma de versionamento de código e colaboração.',
            'url'         => 'https://github.com',
            'icon'        => 'github',
            'category'    => 'Desenvolvimento',
        ]);

        $sap = Tool::create([
            'name'        => 'SAP ERP',
            'description' => 'Sistema integrado de gestão empresarial (ERP).',
            'url'         => null,
            'icon'        => 'sap',
            'category'    => 'ERP',
        ]);

        $powerBi = Tool::create([
            'name'        => 'Power BI',
            'description' => 'Ferramenta de Business Intelligence e visualização de dados.',
            'url'         => 'https://powerbi.microsoft.com',
            'icon'        => 'chart-bar',
            'category'    => 'Analytics',
        ]);

        $googleWorkspace = Tool::create([
            'name'        => 'Google Workspace',
            'description' => 'Suíte de produtividade e colaboração (Docs, Sheets, Drive).',
            'url'         => 'https://workspace.google.com',
            'icon'        => 'google',
            'category'    => 'Produtividade',
        ]);

        $docusign = Tool::create([
            'name'        => 'DocuSign',
            'description' => 'Plataforma de assinatura digital de documentos.',
            'url'         => 'https://www.docusign.com',
            'icon'        => 'file-signature',
            'category'    => 'Assinatura Digital',
        ]);

        // ═══════════════════════════════════════════════════════════════
        // RESPONSÁVEIS
        // ═══════════════════════════════════════════════════════════════

        $equipeRecrutamento = Responsible::create([
            'name'       => 'Equipe de Recrutamento',
            'email'      => 'recrutamento@empresa.com',
            'role'       => 'Recrutadores',
            'department' => 'Recursos Humanos',
        ]);

        $equipeRH = Responsible::create([
            'name'       => 'Equipe de RH',
            'email'      => 'rh@empresa.com',
            'role'       => 'Analistas de RH',
            'department' => 'Recursos Humanos',
        ]);

        $gestores = Responsible::create([
            'name'       => 'Gestores de Área',
            'email'      => 'gestores@empresa.com',
            'role'       => 'Gestores',
            'department' => 'Diversas',
        ]);

        $dptoAdministrativo = Responsible::create([
            'name'       => 'Departamento Administrativo',
            'email'      => 'administrativo@empresa.com',
            'role'       => 'Analistas Administrativos',
            'department' => 'Administrativo',
        ]);

        $equipeFinanceiro = Responsible::create([
            'name'       => 'Equipe Financeira',
            'email'      => 'financeiro@empresa.com',
            'role'       => 'Analistas Financeiros',
            'department' => 'Financeiro',
        ]);

        $equipeTI = Responsible::create([
            'name'       => 'Equipe de TI',
            'email'      => 'ti@empresa.com',
            'role'       => 'Engenheiros de Software',
            'department' => 'Tecnologia',
        ]);

        $equipeOperacoes = Responsible::create([
            'name'       => 'Equipe de Operações',
            'email'      => 'operacoes@empresa.com',
            'role'       => 'Analistas de Operações',
            'department' => 'Operações',
        ]);

        $diretoria = Responsible::create([
            'name'       => 'Diretoria Executiva',
            'email'      => 'diretoria@empresa.com',
            'role'       => 'Diretores',
            'department' => 'Diretoria',
        ]);

        // ═══════════════════════════════════════════════════════════════
        // DOCUMENTOS
        // ═══════════════════════════════════════════════════════════════

        $fluxoRecrutamento = Document::create([
            'name'        => 'Fluxo de Recrutamento',
            'description' => 'Documento detalhando todas as etapas do processo de recrutamento e seleção.',
            'type'        => 'PDF',
        ]);

        $guiaEntrevista = Document::create([
            'name'        => 'Guias de Entrevista',
            'description' => 'Templates e roteiros para condução de entrevistas de seleção.',
            'type'        => 'PDF',
        ]);

        $modeloAvaliacao = Document::create([
            'name'        => 'Modelo de Avaliação de Performance',
            'description' => 'Template padrão para avaliações trimestrais de desempenho.',
            'type'        => 'Planilha',
        ]);

        $relatorioFeedback = Document::create([
            'name'        => 'Relatórios de Feedback',
            'description' => 'Compilação de feedbacks das avaliações de desempenho.',
            'type'        => 'PDF',
        ]);

        $procDesligamento = Document::create([
            'name'        => 'Procedimentos de Desligamento',
            'description' => 'Checklist completo do processo de desligamento de colaboradores.',
            'type'        => 'PDF',
        ]);

        $formRescisao = Document::create([
            'name'        => 'Formulários de Rescisão',
            'description' => 'Formulários padrão para processamento de rescisões contratuais.',
            'type'        => 'PDF',
        ]);

        $politicaOrcamento = Document::create([
            'name'        => 'Política Orçamentária',
            'description' => 'Diretrizes para planejamento e controle orçamentário.',
            'type'        => 'PDF',
        ]);

        $docArquitetura = Document::create([
            'name'        => 'Documentação de Arquitetura',
            'description' => 'Documentação técnica da arquitetura dos sistemas.',
            'type'        => 'Link',
            'url'         => 'https://wiki.empresa.com/arquitetura',
        ]);

        $slaContratos = Document::create([
            'name'        => 'SLA e Contratos de Fornecedores',
            'description' => 'Acordos de nível de serviço com fornecedores.',
            'type'        => 'PDF',
        ]);

        $manualOnboarding = Document::create([
            'name'        => 'Manual de Onboarding',
            'description' => 'Guia completo para integração de novos colaboradores.',
            'type'        => 'PDF',
        ]);

        // ═══════════════════════════════════════════════════════════════
        // ÁREA 1: ÁREA DE PESSOAS (Cenário do Case)
        // ═══════════════════════════════════════════════════════════════

        $areaPessoas = Area::create([
            'name'        => 'Área de Pessoas',
            'description' => 'Departamento responsável pela gestão de pessoas, incluindo recrutamento, avaliação de performance, treinamento e desligamento.',
            'icon'        => 'users',
            'color'       => '#3B82F6',
        ]);

        // --- Processo: Recrutamento e Seleção ---
        $recrutamento = Process::create([
            'area_id'     => $areaPessoas->id,
            'name'        => 'Recrutamento e Seleção',
            'description' => 'Processo completo de atração, seleção e contratação de novos talentos.',
            'icon'        => 'user-plus',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 1,
        ]);
        $recrutamento->tools()->attach([
            $trello->id => ['notes' => 'Gestão de candidatos por etapa do funil'],
            $notion->id => ['notes' => 'Armazenar descrições das vagas e requisitos'],
        ]);
        $recrutamento->responsibles()->attach([
            $equipeRecrutamento->id => ['notes' => 'Responsável principal pelo processo'],
        ]);
        $recrutamento->documents()->attach([
            $fluxoRecrutamento->id => ['notes' => 'Fluxo completo do processo'],
            $guiaEntrevista->id    => ['notes' => 'Templates utilizados nas entrevistas'],
        ]);

        // Subprocessos de Recrutamento
        Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $recrutamento->id,
            'name'        => 'Definição de perfil da vaga',
            'description' => 'Levantamento dos requisitos, competências e perfil ideal para a vaga.',
            'type'        => 'manual',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 1,
        ]);

        Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $recrutamento->id,
            'name'        => 'Divulgação da vaga',
            'description' => 'Publicação da vaga em plataformas de recrutamento e redes sociais.',
            'type'        => 'systemic',
            'status'      => 'active',
            'priority'    => 'medium',
            'order'       => 2,
        ]);

        Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $recrutamento->id,
            'name'        => 'Triagem de currículos',
            'description' => 'Análise e filtragem inicial dos currículos recebidos.',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'medium',
            'order'       => 3,
        ]);

        $entrevistas = Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $recrutamento->id,
            'name'        => 'Entrevistas',
            'description' => 'Etapa de entrevistas com candidatos pré-selecionados.',
            'type'        => 'manual',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 4,
        ]);

        // Sub-subprocessos de Entrevistas (demonstrando profundidade)
        Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $entrevistas->id,
            'name'        => 'Entrevista Técnica',
            'description' => 'Avaliação de conhecimentos técnicos específicos da função.',
            'type'        => 'manual',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 1,
        ]);

        Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $entrevistas->id,
            'name'        => 'Entrevista Comportamental',
            'description' => 'Avaliação de soft skills, fit cultural e perfil comportamental.',
            'type'        => 'manual',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 2,
        ]);

        Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $recrutamento->id,
            'name'        => 'Oferta de contratação',
            'description' => 'Elaboração e envio da proposta formal de contratação ao candidato aprovado.',
            'type'        => 'manual',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 5,
        ]);

        // --- Processo: Onboarding ---
        $onboarding = Process::create([
            'area_id'     => $areaPessoas->id,
            'name'        => 'Onboarding de Novos Colaboradores',
            'description' => 'Processo de integração e acolhimento de novos funcionários.',
            'icon'        => 'handshake',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 2,
        ]);
        $onboarding->tools()->attach([
            $notion->id => ['notes' => 'Wiki com informações da empresa'],
            $slack->id  => ['notes' => 'Canal de boas-vindas para novos colaboradores'],
        ]);
        $onboarding->responsibles()->attach([
            $equipeRH->id => ['notes' => 'Coordenação do onboarding'],
            $gestores->id => ['notes' => 'Acompanhamento na área específica'],
        ]);
        $onboarding->documents()->attach([
            $manualOnboarding->id => ['notes' => 'Guia entregue ao novo colaborador'],
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $onboarding->id,
            'name'      => 'Preparação de acessos e equipamentos',
            'type'      => 'systemic',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $onboarding->id,
            'name'      => 'Apresentação institucional',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'medium',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $onboarding->id,
            'name'      => 'Acompanhamento do período de experiência',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'medium',
            'order'     => 3,
        ]);

        // --- Processo: Avaliação de Performance ---
        $avaliacao = Process::create([
            'area_id'     => $areaPessoas->id,
            'name'        => 'Avaliação de Performance',
            'description' => 'Processo cíclico de avaliação de desempenho dos colaboradores.',
            'icon'        => 'chart-line',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 3,
        ]);
        $avaliacao->tools()->attach([
            $notion->id         => ['notes' => 'Documentação dos critérios e resultados'],
            $googleWorkspace->id => ['notes' => 'Planilhas de avaliação compartilhadas'],
        ]);
        $avaliacao->responsibles()->attach([
            $equipeRH->id => ['notes' => 'Coordenação do ciclo de avaliação'],
            $gestores->id => ['notes' => 'Avaliação direta dos colaboradores'],
        ]);
        $avaliacao->documents()->attach([
            $modeloAvaliacao->id   => ['notes' => 'Template padrão de avaliação'],
            $relatorioFeedback->id => ['notes' => 'Compilação de resultados'],
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $avaliacao->id,
            'name'      => 'Definição de critérios de avaliação',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $avaliacao->id,
            'name'      => 'Aplicação de avaliações trimestrais',
            'type'      => 'hybrid',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $avaliacao->id,
            'name'      => 'Feedbacks',
            'description' => 'Sessões de feedback individuais com cada colaborador.',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 3,
        ]);

        // --- Processo: Desligamento ---
        $desligamento = Process::create([
            'area_id'     => $areaPessoas->id,
            'name'        => 'Desligamento',
            'description' => 'Processo formal de desligamento de colaboradores da empresa.',
            'icon'        => 'user-minus',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'critical',
            'order'       => 4,
        ]);
        $desligamento->tools()->attach([
            $folhaPagamento->id => ['notes' => 'Processamento de rescisão e cálculos trabalhistas'],
            $trello->id         => ['notes' => 'Acompanhamento das tarefas de desligamento'],
        ]);
        $desligamento->responsibles()->attach([
            $equipeRH->id          => ['notes' => 'Condução do processo'],
            $dptoAdministrativo->id => ['notes' => 'Apoio administrativo e logístico'],
        ]);
        $desligamento->documents()->attach([
            $procDesligamento->id => ['notes' => 'Checklist do processo'],
            $formRescisao->id     => ['notes' => 'Documentos legais de rescisão'],
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $desligamento->id,
            'name'      => 'Notificação formal de desligamento',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'critical',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $desligamento->id,
            'name'      => 'Processamento da rescisão',
            'type'      => 'systemic',
            'status'    => 'active',
            'priority'  => 'critical',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaPessoas->id,
            'parent_id' => $desligamento->id,
            'name'      => 'Devolução de equipamentos',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 3,
        ]);

        Process::create([
            'area_id'     => $areaPessoas->id,
            'parent_id'   => $desligamento->id,
            'name'        => 'Entrevista de desligamento',
            'description' => 'Entrevista para coletar feedback do colaborador que está saindo.',
            'type'        => 'manual',
            'status'      => 'active',
            'priority'    => 'medium',
            'order'       => 4,
        ]);

        // ═══════════════════════════════════════════════════════════════
        // ÁREA 2: FINANCEIRO
        // ═══════════════════════════════════════════════════════════════

        $areaFinanceiro = Area::create([
            'name'        => 'Financeiro',
            'description' => 'Departamento responsável pela gestão financeira, orçamento, contas a pagar/receber e relatórios fiscais.',
            'icon'        => 'dollar-sign',
            'color'       => '#10B981',
        ]);

        // --- Processo: Contas a Pagar ---
        $contasPagar = Process::create([
            'area_id'     => $areaFinanceiro->id,
            'name'        => 'Contas a Pagar',
            'description' => 'Gestão de todas as obrigações financeiras da empresa.',
            'icon'        => 'credit-card',
            'type'        => 'systemic',
            'status'      => 'active',
            'priority'    => 'critical',
            'order'       => 1,
        ]);
        $contasPagar->tools()->attach([
            $sap->id => ['notes' => 'Módulo financeiro para gestão de pagamentos'],
        ]);
        $contasPagar->responsibles()->attach([
            $equipeFinanceiro->id => ['notes' => 'Responsável pela execução'],
        ]);

        Process::create([
            'area_id'   => $areaFinanceiro->id,
            'parent_id' => $contasPagar->id,
            'name'      => 'Recebimento e validação de notas fiscais',
            'type'      => 'hybrid',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaFinanceiro->id,
            'parent_id' => $contasPagar->id,
            'name'      => 'Aprovação de pagamentos',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'critical',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaFinanceiro->id,
            'parent_id' => $contasPagar->id,
            'name'      => 'Execução do pagamento',
            'type'      => 'systemic',
            'status'    => 'active',
            'priority'  => 'critical',
            'order'     => 3,
        ]);

        // --- Processo: Planejamento Orçamentário ---
        $orcamento = Process::create([
            'area_id'     => $areaFinanceiro->id,
            'name'        => 'Planejamento Orçamentário',
            'description' => 'Elaboração e acompanhamento do orçamento anual da empresa.',
            'icon'        => 'file-text',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 2,
        ]);
        $orcamento->tools()->attach([
            $sap->id      => ['notes' => 'Consolidação orçamentária'],
            $powerBi->id  => ['notes' => 'Dashboards de acompanhamento'],
        ]);
        $orcamento->responsibles()->attach([
            $equipeFinanceiro->id => ['notes' => 'Elaboração e controle'],
            $diretoria->id        => ['notes' => 'Aprovação final'],
        ]);
        $orcamento->documents()->attach([
            $politicaOrcamento->id => ['notes' => 'Diretrizes do orçamento'],
        ]);

        Process::create([
            'area_id'   => $areaFinanceiro->id,
            'parent_id' => $orcamento->id,
            'name'      => 'Coleta de demandas das áreas',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaFinanceiro->id,
            'parent_id' => $orcamento->id,
            'name'      => 'Consolidação do orçamento',
            'type'      => 'systemic',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaFinanceiro->id,
            'parent_id' => $orcamento->id,
            'name'      => 'Aprovação pela diretoria',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'critical',
            'order'     => 3,
        ]);

        // ═══════════════════════════════════════════════════════════════
        // ÁREA 3: TECNOLOGIA DA INFORMAÇÃO
        // ═══════════════════════════════════════════════════════════════

        $areaTI = Area::create([
            'name'        => 'Tecnologia da Informação',
            'description' => 'Departamento responsável pela infraestrutura de TI, desenvolvimento de sistemas, segurança e suporte.',
            'icon'        => 'code',
            'color'       => '#8B5CF6',
        ]);

        // --- Processo: Desenvolvimento de Software ---
        $desenvolvimento = Process::create([
            'area_id'     => $areaTI->id,
            'name'        => 'Desenvolvimento de Software',
            'description' => 'Ciclo completo de desenvolvimento de sistemas internos.',
            'icon'        => 'laptop-code',
            'type'        => 'systemic',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 1,
        ]);
        $desenvolvimento->tools()->attach([
            $jira->id   => ['notes' => 'Gestão de sprints e backlog'],
            $github->id => ['notes' => 'Versionamento de código e code review'],
        ]);
        $desenvolvimento->responsibles()->attach([
            $equipeTI->id => ['notes' => 'Squad de desenvolvimento'],
        ]);
        $desenvolvimento->documents()->attach([
            $docArquitetura->id => ['notes' => 'Referência técnica'],
        ]);

        Process::create([
            'area_id'   => $areaTI->id,
            'parent_id' => $desenvolvimento->id,
            'name'      => 'Levantamento de requisitos',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaTI->id,
            'parent_id' => $desenvolvimento->id,
            'name'      => 'Design e prototipação',
            'type'      => 'hybrid',
            'status'    => 'active',
            'priority'  => 'medium',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaTI->id,
            'parent_id' => $desenvolvimento->id,
            'name'      => 'Codificação e testes',
            'type'      => 'systemic',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 3,
        ]);

        Process::create([
            'area_id'   => $areaTI->id,
            'parent_id' => $desenvolvimento->id,
            'name'      => 'Code review e deploy',
            'type'      => 'systemic',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 4,
        ]);

        // --- Processo: Gestão de Incidentes ---
        $incidentes = Process::create([
            'area_id'     => $areaTI->id,
            'name'        => 'Gestão de Incidentes',
            'description' => 'Tratamento de incidentes de TI, desde a detecção até a resolução.',
            'icon'        => 'exclamation-triangle',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'critical',
            'order'       => 2,
        ]);
        $incidentes->tools()->attach([
            $jira->id  => ['notes' => 'Registro e acompanhamento de incidentes'],
            $slack->id => ['notes' => 'Canal de alertas e comunicação rápida'],
        ]);
        $incidentes->responsibles()->attach([
            $equipeTI->id => ['notes' => 'Time de resposta a incidentes'],
        ]);

        Process::create([
            'area_id'   => $areaTI->id,
            'parent_id' => $incidentes->id,
            'name'      => 'Detecção e registro do incidente',
            'type'      => 'systemic',
            'status'    => 'active',
            'priority'  => 'critical',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaTI->id,
            'parent_id' => $incidentes->id,
            'name'      => 'Classificação e priorização',
            'type'      => 'hybrid',
            'status'    => 'active',
            'priority'  => 'critical',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaTI->id,
            'parent_id' => $incidentes->id,
            'name'      => 'Resolução e post-mortem',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 3,
        ]);

        // ═══════════════════════════════════════════════════════════════
        // ÁREA 4: OPERAÇÕES
        // ═══════════════════════════════════════════════════════════════

        $areaOperacoes = Area::create([
            'name'        => 'Operações',
            'description' => 'Departamento responsável pela gestão operacional, logística e cadeia de suprimentos.',
            'icon'        => 'cogs',
            'color'       => '#F59E0B',
        ]);

        // --- Processo: Gestão de Fornecedores ---
        $fornecedores = Process::create([
            'area_id'     => $areaOperacoes->id,
            'name'        => 'Gestão de Fornecedores',
            'description' => 'Seleção, avaliação e gestão de relacionamento com fornecedores.',
            'icon'        => 'truck',
            'type'        => 'hybrid',
            'status'      => 'active',
            'priority'    => 'high',
            'order'       => 1,
        ]);
        $fornecedores->tools()->attach([
            $sap->id     => ['notes' => 'Cadastro e gestão de fornecedores'],
            $docusign->id => ['notes' => 'Assinatura digital de contratos'],
        ]);
        $fornecedores->responsibles()->attach([
            $equipeOperacoes->id => ['notes' => 'Gestão do relacionamento'],
        ]);
        $fornecedores->documents()->attach([
            $slaContratos->id => ['notes' => 'Contratos vigentes com fornecedores'],
        ]);

        Process::create([
            'area_id'   => $areaOperacoes->id,
            'parent_id' => $fornecedores->id,
            'name'      => 'Prospecção e qualificação',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'medium',
            'order'     => 1,
        ]);

        Process::create([
            'area_id'   => $areaOperacoes->id,
            'parent_id' => $fornecedores->id,
            'name'      => 'Negociação e contratação',
            'type'      => 'manual',
            'status'    => 'active',
            'priority'  => 'high',
            'order'     => 2,
        ]);

        Process::create([
            'area_id'   => $areaOperacoes->id,
            'parent_id' => $fornecedores->id,
            'name'      => 'Avaliação periódica de desempenho',
            'type'      => 'hybrid',
            'status'    => 'active',
            'priority'  => 'medium',
            'order'     => 3,
        ]);
    }
}
