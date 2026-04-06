# 🗺️ Mapeamento de Processos — Backend API

> **Stack**: Laravel 13 · PHP 8.3 · SQLite · PHPUnit 12  
> **Padrões**: Repository Pattern · Service Layer · Dependency Injection  
> **Testes**: 29 testes · 78 assertions ✅  
> **Rotas**: 38 endpoints REST

API REST desenvolvida em **Laravel 13** para mapeamento de processos e subprocessos empresariais, organizados por área/departamento. Permite o cadastro de entidades com detalhamento completo incluindo ferramentas, responsáveis e documentação associada.

---

## 📐 Arquitetura

O projeto segue uma arquitetura em camadas com **Repository Pattern**, **Service Layer** e **Dependency Injection**, garantindo separação de responsabilidades e testabilidade.

```
┌─────────────────────────────────────────────────────────────────┐
│                        FRONTEND (SPA)                           │
│                    React 19 + TypeScript                        │
└──────────────────────────┬──────────────────────────────────────┘
                           │ HTTP/JSON (API REST)
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                     LARAVEL 13 BACKEND                          │
│                                                                 │
│  ┌──────────┐  ┌─────────────┐  ┌────────────┐  ┌───────────┐ │
│  │  Routes   │→│   Form       │→│ Controllers │→│  Services  │ │
│  │  (API)    │  │  Requests   │  │   (API)     │  │  (Logic)  │ │
│  └──────────┘  └─────────────┘  └─────┬──────┘  └─────┬─────┘ │
│                                       │                │       │
│                                       ▼                ▼       │
│                              ┌──────────────┐  ┌─────────────┐ │
│                              │ API Resources │  │ Repositories│ │
│                              │ (JSON Output) │  │ (Data Layer)│ │
│                              └──────────────┘  └──────┬──────┘ │
│                                                       │       │
│                                                       ▼       │
│                               ┌───────────┐   ┌────────────┐  │
│                               │  Models    │──→│  Database  │  │
│                               │ (Eloquent) │   │  (SQLite)  │  │
│                               └───────────┘   └────────────┘  │
│                                                                 │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │  Exception Handler (JSON) · CORS · Soft Deletes          │   │
│  └─────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
```

### Camadas da Aplicação

| Camada | Responsabilidade | Diretório |
|--------|-----------------|-----------|
| **Routes** | Definição dos 38 endpoints da API | `routes/api.php` |
| **Form Requests** | Validação de dados de entrada | `app/Http/Requests/` |
| **Controllers** | Orquestração HTTP, delega para Services | `app/Http/Controllers/Api/` |
| **Services** | Regras de negócio, orquestração de operações | `app/Services/` |
| **Repository Interfaces** | Contratos (abstrações) de acesso a dados | `app/Repositories/Interfaces/` |
| **Repositories** | Implementação concreta (queries Eloquent) | `app/Repositories/` |
| **Models** | Entidades, relacionamentos, scopes | `app/Models/` |
| **Resources** | Transformação de dados para JSON | `app/Http/Resources/` |
| **Providers** | Dependency Injection (bind/singleton) | `app/Providers/` |
| **Migrations** | Estrutura do banco de dados (10 migrations) | `database/migrations/` |
| **Seeders** | Dados de exemplo | `database/seeders/` |
| **Factories** | Geração de dados para testes | `database/factories/` |
| **Tests** | Testes de integração da API (29 testes) | `tests/Feature/` |

### Fluxo de uma Request

```
Request → Route → FormRequest (validação) → Controller → Service → Repository Interface
   → Repository (Eloquent) → Model → Database
   → Resource (JSON) → Response { success, message, data }
```

### Dependency Injection (AppServiceProvider)

Todas as interfaces são vinculadas às implementações concretas via `bind()` e os services são registrados como `singleton()`:

```
AreaRepositoryInterface        → AreaRepository        → AreaService
ProcessRepositoryInterface     → ProcessRepository     → ProcessService
ToolRepositoryInterface        → ToolRepository        → ToolService
ResponsibleRepositoryInterface → ResponsibleRepository → ResponsibleService
DocumentRepositoryInterface    → DocumentRepository    → DocumentService
DashboardRepositoryInterface   → DashboardRepository   → DashboardService
AnalyticsRepositoryInterface   → AnalyticsRepository   → AnalyticsService
ChangelogRepositoryInterface   → ChangelogRepository   → ChangelogService
```

---

## 🗃️ Modelo de Dados

```
┌──────────────┐       ┌──────────────────────────────────────────┐
│    areas     │       │              processes                    │
├──────────────┤       ├──────────────────────────────────────────┤
│ id           │◄──┐   │ id                                       │
│ name         │   │   │ area_id (FK → areas)                     │
│ description  │   ├───│ parent_id (FK → processes, SELF-REF)     │
│ icon         │   │   │ name                                      │
│ color        │   │   │ description                               │
│ created_at   │   │   │ icon                                      │
│ updated_at   │   │   │ color                                     │
│ deleted_at   │   │   │ type (manual|systemic|hybrid)             │
└──────────────┘   │   │ status (active|inactive|draft|deprecated) │
                   │   │ priority (low|medium|high|critical)       │
                   │   │ order                                     │
                   │   │ created_at / updated_at / deleted_at      │
                   │   └────────┬───────┬───────┬─────────────────┘
                   │            │       │       │
                   │   ┌────────┘       │       └────────┐
                   │   ▼               ▼               ▼
              ┌─────────────┐  ┌──────────────┐  ┌─────────────┐
              │ process_tool│  │process_resp. │  │ doc_process │
              ├─────────────┤  ├──────────────┤  ├─────────────┤
              │ process_id  │  │ process_id   │  │ process_id  │
              │ tool_id     │  │ responsible_id│  │ document_id │
              │ notes       │  │ notes        │  │ notes       │
              └──────┬──────┘  └──────┬───────┘  └──────┬──────┘
                     ▼                ▼                 ▼
              ┌─────────────┐  ┌──────────────┐  ┌─────────────┐
              │    tools    │  │ responsibles │  │  documents  │
              ├─────────────┤  ├──────────────┤  ├─────────────┤
              │ id          │  │ id           │  │ id          │
              │ name        │  │ name         │  │ name        │
              │ description │  │ email        │  │ description │
              │ url         │  │ role         │  │ file_path   │
              │ icon        │  │ department   │  │ url         │
              │ category    │  │ phone        │  │ type        │
              └─────────────┘  └──────────────┘  └─────────────┘
```

### Hierarquia de Processos (Auto-referência)

A tabela `processes` possui uma chave estrangeira `parent_id` que referencia a si mesma, permitindo **subprocessos ilimitados**:

```
Recrutamento e Seleção (parent_id = null)
├── Definição de perfil da vaga
├── Divulgação da vaga
├── Triagem de currículos
├── Entrevistas
│   ├── Entrevista Técnica        ← 3 níveis de profundidade
│   └── Entrevista Comportamental
└── Oferta de contratação
```

---

## 🚀 Instalação e Configuração

### Pré-requisitos
- PHP >= 8.3
- Composer
- SQLite (ou outro banco configurável)
- Node.js + NPM (opcional, para assets)

### Setup Rápido

```bash
# 1. Clone o repositório
git clone https://github.com/JoaoVitorMouro/ProcessBackend.git
cd ProcessBackend

# 2. Setup automático (instala dependências, gera key, migra banco)
composer setup
```

### Setup Manual

```bash
# 1. Clone o repositório
git clone https://github.com/JoaoVitorMouro/ProcessBackend.git
cd ProcessBackend

# 2. Instale as dependências
composer install

# 3. Configure o ambiente
cp .env.example .env
php artisan key:generate

# 4. Execute as migrations e seed
php artisan migrate --seed

# 5. Inicie o servidor
php artisan serve
```

### Modo Dev (com Vite, Queue e Logs)

```bash
composer dev
```

> Inicia simultaneamente: servidor PHP, queue worker, Pail (logs) e Vite.

A API estará disponível em `http://localhost:8000/api/`.

### Executar Testes

```bash
# Todos os testes
composer test

# Filtrar por classe
php artisan test --filter=ProcessMappingApiTest
```

---

## 📡 Endpoints da API (38 rotas)

Base URL: `http://localhost:8000/api`

### Dashboard & Analytics

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/dashboard/stats` | Estatísticas gerais do sistema |
| `GET` | `/dashboard/overview` | Visão geral agrupada por área |
| `GET` | `/analytics/insights` | Insights e saúde dos processos |

### Áreas

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/areas` | Listar áreas (com busca e paginação) |
| `POST` | `/areas` | Criar nova área |
| `GET` | `/areas/{id}` | Detalhes de uma área |
| `PUT` | `/areas/{id}` | Atualizar área |
| `DELETE` | `/areas/{id}` | Remover área (soft delete) |
| `GET` | `/areas/{id}/tree` | Árvore completa de processos da área |

**Query Parameters (GET /areas):**
- `search` — Busca por nome
- `per_page` — Itens por página (padrão: 15, máx: 100)

### Processos

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/processes` | Listar processos (com filtros) |
| `POST` | `/processes` | Criar processo/subprocesso |
| `GET` | `/processes/{id}` | Detalhes com sub-árvore recursiva |
| `PUT` | `/processes/{id}` | Atualizar processo |
| `DELETE` | `/processes/{id}` | Remover processo (soft delete) |
| `PATCH` | `/processes/{id}/move` | Mover para outro pai/área |
| `GET` | `/processes/{id}/breadcrumb` | Caminho hierárquico |
| `GET` | `/processes/{id}/changelog` | Histórico de alterações do processo |
| `POST` | `/processes/{id}/changelog/{change}/restore` | Restaurar versão anterior |

**Query Parameters (GET /processes):**
- `area_id` — Filtrar por área
- `parent_id` — Filtrar por processo pai (`null` = raiz)
- `root_only` — Apenas processos raiz (`true/false`)
- `status` — `active`, `inactive`, `draft`, `deprecated`
- `type` — `manual`, `systemic`, `hybrid`
- `priority` — `low`, `medium`, `high`, `critical`
- `search` — Busca por nome
- `per_page` — Itens por página

### Ferramentas

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/tools` | Listar ferramentas |
| `POST` | `/tools` | Criar ferramenta |
| `GET` | `/tools/{id}` | Detalhes da ferramenta |
| `PUT` | `/tools/{id}` | Atualizar ferramenta |
| `DELETE` | `/tools/{id}` | Remover ferramenta |

### Responsáveis

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/responsibles` | Listar responsáveis |
| `POST` | `/responsibles` | Criar responsável |
| `GET` | `/responsibles/{id}` | Detalhes do responsável |
| `PUT` | `/responsibles/{id}` | Atualizar responsável |
| `DELETE` | `/responsibles/{id}` | Remover responsável |

### Documentos

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/documents` | Listar documentos |
| `POST` | `/documents` | Criar documento |
| `GET` | `/documents/{id}` | Detalhes do documento |
| `PUT` | `/documents/{id}` | Atualizar documento |
| `DELETE` | `/documents/{id}` | Remover documento |

### Changelog

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| `GET` | `/changelog` | Histórico geral de todas as alterações |

---

## 📝 Exemplos de Requisições

### Criar uma Área

```json
POST /api/areas
{
  "name": "Área de Pessoas",
  "description": "Departamento de gestão de pessoas e RH",
  "icon": "users",
  "color": "#3B82F6"
}
```

### Criar um Processo com Relacionamentos

```json
POST /api/processes
{
  "area_id": 1,
  "name": "Recrutamento e Seleção",
  "description": "Processo completo de atração e contratação de talentos",
  "type": "hybrid",
  "status": "active",
  "priority": "high",
  "tools": [
    { "id": 1, "notes": "Gestão de candidatos por etapa" },
    { "id": 2, "notes": "Armazenar descrições das vagas" }
  ],
  "responsibles": [
    { "id": 1, "notes": "Responsável principal" }
  ],
  "documents": [
    { "id": 1, "notes": "Fluxo completo do processo" }
  ]
}
```

### Criar um Subprocesso

```json
POST /api/processes
{
  "area_id": 1,
  "parent_id": 1,
  "name": "Triagem de currículos",
  "type": "hybrid",
  "status": "active",
  "priority": "medium"
}
```

### Mover um Processo

```json
PATCH /api/processes/5/move
{
  "parent_id": 3,
  "order": 2
}
```

### Resposta do Breadcrumb

```json
GET /api/processes/6/breadcrumb

{
  "success": true,
  "message": "Breadcrumb gerado.",
  "data": {
    "breadcrumb": ["Recrutamento e Seleção", "Entrevistas", "Entrevista Técnica"],
    "depth": 2
  }
}
```

### Resposta da Árvore de Processos

```json
GET /api/areas/1/tree

{
  "success": true,
  "data": {
    "id": 1,
    "name": "Área de Pessoas",
    "processes": [
      {
        "id": 1,
        "name": "Recrutamento e Seleção",
        "type": "hybrid",
        "children": [
          { "id": 2, "name": "Definição de perfil da vaga", "children": [] },
          {
            "id": 5,
            "name": "Entrevistas",
            "children": [
              { "id": 6, "name": "Entrevista Técnica", "children": [] },
              { "id": 7, "name": "Entrevista Comportamental", "children": [] }
            ]
          }
        ],
        "tools": [ ... ],
        "responsibles": [ ... ],
        "documents": [ ... ]
      }
    ]
  }
}
```

---

## 🏗️ Decisões Técnicas

| Decisão | Justificativa |
|---------|---------------|
| **Repository Pattern** | Abstrai acesso a dados atrás de interfaces, facilita troca de implementação e testes |
| **Service Layer** | Isola regras de negócio dos controllers, mantendo controllers finos |
| **Dependency Injection** | Inversão de dependência via `AppServiceProvider` (bind + singleton) |
| **SQLite** | Zero configuração para dev local; substituível por MySQL/PostgreSQL em produção |
| **Soft Deletes** | Mantém histórico, permite restauração e auditoria |
| **Auto-referência** | `parent_id` em `processes` permite subprocessos ilimitados sem limite de profundidade |
| **ProcessChange (Changelog)** | Rastreia todas as alterações em processos com snapshots para restore |
| **API Resources** | Camada de transformação Model → JSON garante formato consistente |
| **Form Requests** | Validação desacoplada dos controllers, retorno JSON automático |
| **CORS** | Habilitado para permitir frontend separado em outro domínio/porta |
| **Exception Handler** | Todas as exceções retornam JSON padronizado (nunca HTML) |
| **Respostas Padronizadas** | `{ success, message, data }` em todos os endpoints |

---

## 📂 Estrutura de Arquivos

```
app/
├── Exceptions/
│   └── ApiExceptionHandler.php           # Handler global de exceções → JSON
├── Http/
│   ├── Controllers/Api/
│   │   ├── ApiController.php             # Controller base com helpers
│   │   ├── AreaController.php            # CRUD de áreas + árvore
│   │   ├── ProcessController.php         # CRUD de processos + move/breadcrumb
│   │   ├── ToolController.php            # CRUD de ferramentas
│   │   ├── ResponsibleController.php     # CRUD de responsáveis
│   │   ├── DocumentController.php        # CRUD de documentos
│   │   ├── DashboardController.php       # Estatísticas e visão geral
│   │   ├── AnalyticsController.php       # Insights e saúde
│   │   └── ChangelogController.php       # Histórico + restore
│   ├── Requests/
│   │   ├── ApiFormRequest.php            # Base request com resposta JSON
│   │   ├── AreaRequest.php               # Validação de áreas
│   │   ├── ProcessRequest.php            # Validação de processos
│   │   ├── ToolRequest.php               # Validação de ferramentas
│   │   ├── ResponsibleRequest.php        # Validação de responsáveis
│   │   └── DocumentRequest.php           # Validação de documentos
│   └── Resources/
│       ├── AreaResource.php              # Transformação JSON de áreas
│       ├── ProcessResource.php           # Transformação JSON de processos
│       ├── ToolResource.php              # Transformação JSON de ferramentas
│       ├── ResponsibleResource.php       # Transformação JSON de responsáveis
│       └── DocumentResource.php          # Transformação JSON de documentos
├── Models/
│   ├── Area.php                          # Model de Área
│   ├── Process.php                       # Model de Processo (auto-referência)
│   ├── Tool.php                          # Model de Ferramenta
│   ├── Responsible.php                   # Model de Responsável
│   ├── Document.php                      # Model de Documento
│   ├── ProcessChange.php                 # Model de Histórico de Alterações
│   └── User.php                          # Model de Usuário (Laravel)
├── Providers/
│   └── AppServiceProvider.php            # DI: bind interfaces + singleton services
├── Repositories/
│   ├── Interfaces/                       # Contratos (abstrações)
│   │   ├── AreaRepositoryInterface.php
│   │   ├── ProcessRepositoryInterface.php
│   │   ├── ToolRepositoryInterface.php
│   │   ├── ResponsibleRepositoryInterface.php
│   │   ├── DocumentRepositoryInterface.php
│   │   ├── DashboardRepositoryInterface.php
│   │   ├── AnalyticsRepositoryInterface.php
│   │   └── ChangelogRepositoryInterface.php
│   ├── AreaRepository.php                # Implementações concretas
│   ├── ProcessRepository.php
│   ├── ToolRepository.php
│   ├── ResponsibleRepository.php
│   ├── DocumentRepository.php
│   ├── DashboardRepository.php
│   ├── AnalyticsRepository.php
│   └── ChangelogRepository.php
└── Services/                             # Regras de negócio
    ├── AreaService.php
    ├── ProcessService.php
    ├── ToolService.php
    ├── ResponsibleService.php
    ├── DocumentService.php
    ├── DashboardService.php
    ├── AnalyticsService.php
    └── ChangelogService.php

config/
│   └── cors.php                          # Configuração de CORS
database/
├── factories/                            # 6 factories para testes
├── migrations/                           # 10 migrations
├── seeders/
│   ├── DatabaseSeeder.php
│   └── ProcessMappingSeeder.php          # Dados de exemplo (4 áreas, 40+ processos)
routes/
│   └── api.php                           # 38 rotas da API REST
tests/
│   └── Feature/
│       ├── ExampleTest.php
│       └── ProcessMappingApiTest.php     # 29 testes · 78 assertions
```

---

## 📊 Dados de Exemplo (Seed)

| Área | Processos Raiz | Total | Cor |
|------|---------------|-------|-----|
| 🔵 Área de Pessoas | 4 | ~20 | `#3B82F6` |
| 🟢 Financeiro | 2 | ~8 | `#10B981` |
| 🟣 Tecnologia da Informação | 2 | ~9 | `#8B5CF6` |
| 🟡 Operações | 1 | ~4 | `#F59E0B` |

+ **10 ferramentas**, **8 responsáveis** e **10 documentos** com vínculos realistas.

---

## 🧪 Cobertura de Testes

29 testes · 78 assertions cobrindo:
- ✅ CRUD completo de todas as entidades (Areas, Processes, Tools, Responsibles, Documents)
- ✅ Validação de dados (campos obrigatórios, formatos, enums)
- ✅ Hierarquia de processos (criação de subprocessos, sub-árvore recursiva)
- ✅ Sincronização de relacionamentos many-to-many (tools, responsibles, documents)
- ✅ Filtros e busca (status, type, priority, area_id, search)
- ✅ Mover processos (proteção contra ciclos, reordenação)
- ✅ Breadcrumb hierárquico
- ✅ Dashboard de estatísticas e overview
- ✅ Analytics (insights)
- ✅ Changelog (histórico de alterações, restore)
- ✅ Tratamento de erros (404, 422)
- ✅ Soft deletes

---

## 🔧 Tecnologias

| Tecnologia | Versão | Uso |
|-----------|--------|-----|
| **PHP** | 8.3+ | Linguagem |
| **Laravel** | 13 | Framework backend |
| **Eloquent ORM** | — | Mapeamento objeto-relacional |
| **SQLite** | — | Banco de dados (substituível) |
| **PHPUnit** | 12.5+ | Testes automatizados |
| **Faker** | 1.23+ | Geração de dados de teste |
| **Composer** | — | Gerenciador de dependências |

---

## 📄 Licença

Desenvolvido como case técnico para processo seletivo da Stage Consulting.
