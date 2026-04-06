# 🏗️ Arquitetura do Sistema — Mapeamento de Processos

> **Stack**: Laravel 13 (PHP 8.2) + React 19 (TypeScript 5.9)
> **Última atualização**: Abril 2025 · 29 testes · 78 assertions ✅

---

## 📦 BACK-END — Laravel 13 (API REST)

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                           🌐  HTTP REQUEST                                  │
│                        (JSON · REST · /api/*)                               │
└────────────────────────────────┬────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                        📋  FORM REQUESTS (Validation)                       │
│                                                                             │
│  ApiFormRequest (base)                                                      │
│  ├── AreaRequest          ├── ProcessRequest       ├── ToolRequest          │
│  ├── ResponsibleRequest   └── DocumentRequest                               │
│                                                                             │
│  → Valida dados antes de chegar no Controller                               │
└────────────────────────────────┬────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                      🎮  CONTROLLERS  (app/Http/Controllers/Api/)           │
│                                                                             │
│  ApiController (base)                                                       │
│  ├── AreaController           → CRUD + tree                                 │
│  ├── ProcessController        → CRUD + move + breadcrumb                    │
│  ├── ToolController           → CRUD                                        │
│  ├── ResponsibleController    → CRUD                                        │
│  ├── DocumentController       → CRUD                                        │
│  ├── DashboardController      → stats + overview                            │
│  ├── AnalyticsController      → insights                                    │
│  └── ChangelogController      → allChanges + processChangelog + restore     │
│                                                                             │
│  → Recebe request, delega para Service, retorna Resource/JSON               │
└───────────────┬──────────────────────────────────┬──────────────────────────┘
                │                                  │
                │ injeta via construtor            │ transforma resposta
                ▼                                  ▼
┌──────────────────────────────────┐  ┌───────────────────────────────────────┐
│  ⚙️  SERVICES  (app/Services/)   │  │  📤  API RESOURCES                    │
│                                  │  │     (app/Http/Resources/)             │
│  AreaService                     │  │                                       │
│  ProcessService                  │  │  AreaResource                         │
│  ToolService                     │  │  ProcessResource                      │
│  ResponsibleService              │  │  ToolResource                         │
│  DocumentService                 │  │  ResponsibleResource                  │
│  DashboardService                │  │  DocumentResource                     │
│  AnalyticsService                │  │                                       │
│  ChangelogService                │  │  → Formata Model → JSON               │
│                                  │  └───────────────────────────────────────┘
│  → Regras de negócio             │
│  → Orquestração de operações     │
│  → Recebe Interface via DI       │
└───────────────┬──────────────────┘
                │
                │ depende da Interface (contrato)
                ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│              📜  REPOSITORY INTERFACES  (app/Repositories/Interfaces/)      │
│                                                                             │
│  AreaRepositoryInterface          ProcessRepositoryInterface                │
│  ToolRepositoryInterface          ResponsibleRepositoryInterface            │
│  DocumentRepositoryInterface      DashboardRepositoryInterface              │
│  AnalyticsRepositoryInterface     ChangelogRepositoryInterface              │
│                                                                             │
│  → Contratos (abstrações) que definem os métodos disponíveis                │
│  → Services dependem APENAS destas interfaces (Dependency Inversion)        │
└───────────────┬──────────────────────────────────────────────────────────────┘
                │
                │ implementa
                ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│            🗄️  REPOSITORIES  (app/Repositories/)                            │
│                                                                             │
│  AreaRepository          implements  AreaRepositoryInterface                │
│  ProcessRepository       implements  ProcessRepositoryInterface             │
│  ToolRepository          implements  ToolRepositoryInterface                │
│  ResponsibleRepository   implements  ResponsibleRepositoryInterface         │
│  DocumentRepository      implements  DocumentRepositoryInterface            │
│  DashboardRepository     implements  DashboardRepositoryInterface           │
│  AnalyticsRepository     implements  AnalyticsRepositoryInterface           │
│  ChangelogRepository     implements  ChangelogRepositoryInterface           │
│                                                                             │
│  → Implementação concreta do acesso a dados                                 │
│  → Queries Eloquent, relacionamentos, filtros                               │
└───────────────┬──────────────────────────────────────────────────────────────┘
                │
                │ usa Eloquent
                ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│              🧩  MODELS  (app/Models/)                                      │
│                                                                             │
│  Area ──────────┐                                                           │
│  Process ───────┤ (hasMany / belongsTo / belongsToMany)                     │
│  Tool ──────────┤                                                           │
│  Responsible ───┤          Relacionamentos:                                 │
│  Document ──────┤          Area ─── 1:N ──→ Process                         │
│  ProcessChange ─┘          Process ─ 1:N ──→ Process (self)                 │
│  User                      Process ─ N:N ──→ Tool      (pivot)             │
│                            Process ─ N:N ──→ Responsible (pivot)            │
│                            Process ─ N:N ──→ Document   (pivot)             │
│                            Process ─ 1:N ──→ ProcessChange                  │
└───────────────┬──────────────────────────────────────────────────────────────┘
                │
                │ Eloquent ORM
                ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│              💾  DATABASE  (SQLite / MySQL)                                  │
│                                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  ┌───────────────┐   │
│  │    areas      │  │  processes   │  │    tools     │  │ responsibles  │   │
│  └──────────────┘  └──────────────┘  └──────────────┘  └───────────────┘   │
│  ┌──────────────┐  ┌──────────────────────────────────────────────────┐     │
│  │  documents    │  │  pivot tables (process_tool, process_responsible,│     │
│  └──────────────┘  │                process_document)                 │     │
│  ┌──────────────┐  └──────────────────────────────────────────────────┘     │
│  │process_changes│                                                          │
│  └──────────────┘  + users · cache · jobs (Laravel defaults)                │
└─────────────────────────────────────────────────────────────────────────────┘
```

### 🔗 Dependency Injection — AppServiceProvider

```
┌──────────────────────────────────────────────────────────────────────────────┐
│                   🏭  AppServiceProvider::register()                         │
│                                                                              │
│  ┌─── bind() ─── Interface → Implementação ───────────────────────────────┐  │
│  │                                                                         │  │
│  │  AreaRepositoryInterface        ──→  AreaRepository                     │  │
│  │  ProcessRepositoryInterface     ──→  ProcessRepository                  │  │
│  │  ToolRepositoryInterface        ──→  ToolRepository                     │  │
│  │  ResponsibleRepositoryInterface ──→  ResponsibleRepository              │  │
│  │  DocumentRepositoryInterface    ──→  DocumentRepository                 │  │
│  │  DashboardRepositoryInterface   ──→  DashboardRepository                │  │
│  │  AnalyticsRepositoryInterface   ──→  AnalyticsRepository                │  │
│  │  ChangelogRepositoryInterface   ──→  ChangelogRepository                │  │
│  └─────────────────────────────────────────────────────────────────────────┘  │
│                                                                              │
│  ┌─── singleton() ─── Service (injeta Interface) ─────────────────────────┐  │
│  │                                                                         │  │
│  │  AreaService          ← AreaRepositoryInterface                         │  │
│  │  ProcessService       ← ProcessRepositoryInterface                      │  │
│  │  ToolService          ← ToolRepositoryInterface                         │  │
│  │  ResponsibleService   ← ResponsibleRepositoryInterface                  │  │
│  │  DocumentService      ← DocumentRepositoryInterface                     │  │
│  │  DashboardService     ← DashboardRepositoryInterface                    │  │
│  │  AnalyticsService     ← AnalyticsRepositoryInterface                    │  │
│  │  ChangelogService     ← ChangelogRepositoryInterface                    │  │
│  └─────────────────────────────────────────────────────────────────────────┘  │
└──────────────────────────────────────────────────────────────────────────────┘
```

### 🛣️ Rotas da API (38 rotas)

```
┌──────────────────────────────────────────────────────────────────────────┐
│                         routes/api.php                                    │
│                                                                          │
│  Dashboard                                                               │
│  ├── GET    /api/dashboard/stats          → DashboardController@stats    │
│  └── GET    /api/dashboard/overview       → DashboardController@overview │
│                                                                          │
│  Analytics                                                               │
│  └── GET    /api/analytics/insights       → AnalyticsController@insights │
│                                                                          │
│  Areas (apiResource + custom)                                            │
│  ├── GET    /api/areas                    → AreaController@index         │
│  ├── POST   /api/areas                    → AreaController@store         │
│  ├── GET    /api/areas/{area}             → AreaController@show          │
│  ├── PUT    /api/areas/{area}             → AreaController@update        │
│  ├── DELETE /api/areas/{area}             → AreaController@destroy       │
│  └── GET    /api/areas/{area}/tree        → AreaController@tree          │
│                                                                          │
│  Processes (apiResource + custom)                                        │
│  ├── GET    /api/processes                → ProcessController@index      │
│  ├── POST   /api/processes                → ProcessController@store      │
│  ├── GET    /api/processes/{id}           → ProcessController@show       │
│  ├── PUT    /api/processes/{id}           → ProcessController@update     │
│  ├── DELETE /api/processes/{id}           → ProcessController@destroy    │
│  ├── PATCH  /api/processes/{id}/move      → ProcessController@move       │
│  ├── GET    /api/processes/{id}/breadcrumb→ ProcessController@breadcrumb │
│  ├── GET    /api/processes/{id}/changelog → ChangelogController@process  │
│  └── POST   /api/processes/{id}/changelog/{change}/restore → restore     │
│                                                                          │
│  Tools (apiResource)                                                     │
│  ├── GET    /api/tools                    → ToolController@index         │
│  ├── POST   /api/tools                    → ToolController@store         │
│  ├── GET    /api/tools/{tool}             → ToolController@show          │
│  ├── PUT    /api/tools/{tool}             → ToolController@update        │
│  └── DELETE /api/tools/{tool}             → ToolController@destroy       │
│                                                                          │
│  Responsibles (apiResource)                                              │
│  ├── GET    /api/responsibles             → ResponsibleController@index  │
│  ├── POST   /api/responsibles             → ResponsibleController@store  │
│  ├── GET    /api/responsibles/{id}        → ResponsibleController@show   │
│  ├── PUT    /api/responsibles/{id}        → ResponsibleController@update │
│  └── DELETE /api/responsibles/{id}        → ResponsibleController@destroy│
│                                                                          │
│  Documents (apiResource)                                                 │
│  ├── GET    /api/documents                → DocumentController@index     │
│  ├── POST   /api/documents                → DocumentController@store     │
│  ├── GET    /api/documents/{id}           → DocumentController@show      │
│  ├── PUT    /api/documents/{id}           → DocumentController@update    │
│  └── DELETE /api/documents/{id}           → DocumentController@destroy   │
│                                                                          │
│  Changelog                                                               │
│  └── GET    /api/changelog                → ChangelogController@all      │
└──────────────────────────────────────────────────────────────────────────┘
```

### 📂 Estrutura de Pastas — Backend

```
app/
├── Exceptions/
│   └── ApiExceptionHandler.php           ← tratamento global de erros
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── ApiController.php         ← base controller
│   │       ├── AreaController.php
│   │       ├── ProcessController.php
│   │       ├── ToolController.php
│   │       ├── ResponsibleController.php
│   │       ├── DocumentController.php
│   │       ├── DashboardController.php
│   │       ├── AnalyticsController.php
│   │       └── ChangelogController.php
│   ├── Requests/
│   │   ├── ApiFormRequest.php            ← base request
│   │   ├── AreaRequest.php
│   │   ├── ProcessRequest.php
│   │   ├── ToolRequest.php
│   │   ├── ResponsibleRequest.php
│   │   └── DocumentRequest.php
│   └── Resources/
│       ├── AreaResource.php
│       ├── ProcessResource.php
│       ├── ToolResource.php
│       ├── ResponsibleResource.php
│       └── DocumentResource.php
├── Models/
│   ├── Area.php
│   ├── Process.php
│   ├── Tool.php
│   ├── Responsible.php
│   ├── Document.php
│   ├── ProcessChange.php
│   └── User.php
├── Providers/
│   └── AppServiceProvider.php            ← DI container bindings
├── Repositories/
│   ├── Interfaces/                       ← contratos
│   │   ├── AreaRepositoryInterface.php
│   │   ├── ProcessRepositoryInterface.php
│   │   ├── ToolRepositoryInterface.php
│   │   ├── ResponsibleRepositoryInterface.php
│   │   ├── DocumentRepositoryInterface.php
│   │   ├── DashboardRepositoryInterface.php
│   │   ├── AnalyticsRepositoryInterface.php
│   │   └── ChangelogRepositoryInterface.php
│   ├── AreaRepository.php                ← implementações
│   ├── ProcessRepository.php
│   ├── ToolRepository.php
│   ├── ResponsibleRepository.php
│   ├── DocumentRepository.php
│   ├── DashboardRepository.php
│   ├── AnalyticsRepository.php
│   └── ChangelogRepository.php
└── Services/
    ├── AreaService.php
    ├── ProcessService.php
    ├── ToolService.php
    ├── ResponsibleService.php
    ├── DocumentService.php
    ├── DashboardService.php
    ├── AnalyticsService.php
    └── ChangelogService.php

database/migrations/
├── create_areas_table.php
├── create_processes_table.php
├── create_tools_table.php
├── create_responsibles_table.php
├── create_documents_table.php
├── create_pivot_tables.php               ← process_tool, process_responsible, process_document
├── create_process_changes_table.php
├── create_users_table.php                ← Laravel default
├── create_cache_table.php                ← Laravel default
└── create_jobs_table.php                 ← Laravel default


```

### 🔄 Fluxo Completo de uma Request

```
  Cliente (React)                    Laravel API
  ─────────────                      ──────────
       │
       │  POST /api/processes  { name: "...", area_id: 1 }
       │
       ▼
  ┌─────────────┐
  │   Routing    │  routes/api.php → ProcessController@store
  └──────┬──────┘
         ▼
  ┌─────────────┐
  │  Middleware  │  api middleware group (throttle, etc.)
  └──────┬──────┘
         ▼
  ┌─────────────────┐
  │ ProcessRequest   │  Validação (name required, area_id exists:areas)
  │ (FormRequest)    │  → 422 se inválido
  └──────┬──────────┘
         ▼
  ┌──────────────────┐
  │ProcessController  │  $this->processService->create($data)
  │  (Controller)     │
  └──────┬───────────┘
         ▼
  ┌──────────────────┐
  │ ProcessService    │  Regras de negócio, validações extras
  │  (Service)        │  $this->repository->create($data)
  └──────┬───────────┘
         ▼
  ┌──────────────────────────────┐
  │ ProcessRepositoryInterface    │  ← Contrato (DI resolve para...)
  │           ↓                   │
  │ ProcessRepository             │  Process::create($data)
  │  (Repository)                 │  Queries Eloquent
  └──────┬───────────────────────┘
         ▼
  ┌──────────────────┐
  │  Process Model    │  Eloquent ORM → Database
  └──────┬───────────┘
         ▼
  ┌──────────────────┐
  │   Database        │  INSERT INTO processes ...
  └──────┬───────────┘
         │
         │  (resposta volta)
         ▼
  ┌──────────────────┐
  │ ProcessResource   │  Formata → JSON padronizado
  └──────┬───────────┘
         ▼
  ┌──────────────────┐
  │ ApiExceptionHandler│  (se erro) → JSON com status/message
  └──────┬───────────┘
         │
         ▼
    { "success": true, "message": "...", "data": { ... } }
```

---

## 🖥️ FRONT-END — React 19 + TypeScript + Vite

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                           👤  USUÁRIO (Browser)                             │
└────────────────────────────────┬────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                     🧭  ROUTER  (react-router-dom v7)                       │
│                                                                             │
│  createBrowserRouter([                                                      │
│    path: "/"  →  AppLayout                                                  │
│      ├── index           →  DashboardPage                                   │
│      ├── /areas          →  AreasPage                                       │
│      ├── /areas/:id      →  AreaTreePage                                    │
│      ├── /processes      →  ProcessesPage                                   │
│      ├── /processes/:id  →  ProcessDetailPage                               │
│      ├── /tools          →  ToolsPage                                       │
│      ├── /responsibles   →  ResponsiblesPage                                │
│      ├── /documents      →  DocumentsPage                                   │
│      ├── /analytics      →  AnalyticsPage                                   │
│      ├── /changelog      →  ChangelogPage                                   │
│      └── *               →  NotFoundPage                                    │
│  ])                                                                         │
└────────────────────────────────┬────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                     🏗️  LAYOUT  (components/layout/)                        │
│                                                                             │
│  ┌─────────────────────────────────────────────────────────────┐            │
│  │ AppLayout                                                    │            │
│  │  ┌──────────┐  ┌────────────────────────────────────────┐   │            │
│  │  │ Sidebar  │  │  <main>                                │   │            │
│  │  │          │  │    <Outlet />  ← renderiza a Page ativa│   │            │
│  │  │ ●Dashb.  │  │                                        │   │            │
│  │  │ ●Áreas   │  │                                        │   │            │
│  │  │ ●Process.│  │                                        │   │            │
│  │  │ ●Ferram. │  │                                        │   │            │
│  │  │ ●Respons.│  │                                        │   │            │
│  │  │ ●Docum.  │  │                                        │   │            │
│  │  │ ●Analyt. │  │                                        │   │            │
│  │  │ ●Histór. │  │                                        │   │            │
│  │  └──────────┘  └────────────────────────────────────────┘   │            │
│  │  ToastContainer (notificações globais)                       │            │
│  └─────────────────────────────────────────────────────────────┘            │
└────────────────────────────────┬────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                      📄  PAGES  (src/pages/)                                │
│                                                                             │
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐             │
│  │  DashboardPage   │  │  AreasPage       │  │  AreaTreePage   │             │
│  │  (stats/overview)│  │  (CRUD table)    │  │  (hierarquia)   │             │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘             │
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐             │
│  │  ProcessesPage   │  │ProcessDetailPage│  │  ToolsPage       │             │
│  │  (CRUD + filtros)│  │  (detalhe+bread)│  │  (CRUD table)    │             │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘             │
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐             │
│  │ResponsiblesPage  │  │  DocumentsPage   │  │  AnalyticsPage  │             │
│  │  (CRUD table)    │  │  (CRUD table)    │  │  (insights)     │             │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘             │
│  ┌─────────────────┐  ┌─────────────────┐                                  │
│  │  ChangelogPage   │  │  NotFoundPage    │                                  │
│  │  (histórico)     │  │  (404)           │                                  │
│  └─────────────────┘  └─────────────────┘                                  │
│                                                                             │
│  → Cada Page usa Services para buscar dados + UI Components para renderizar │
└───────────────┬──────────────────────────────────┬──────────────────────────┘
                │                                  │
        usa services                         usa componentes
                │                                  │
                ▼                                  ▼
┌──────────────────────────────────┐  ┌───────────────────────────────────────┐
│  🔌  SERVICES  (src/services/)   │  │  🎨  UI COMPONENTS (components/ui/)   │
│                                  │  │                                       │
│  api.ts (Axios instance)         │  │  Badge.tsx      Button.tsx            │
│  ├── baseURL: /api               │  │  ConfirmDialog.tsx                    │
│  └── interceptors (erro)         │  │  EmptyState.tsx  Input.tsx            │
│                                  │  │  Modal.tsx       Select.tsx           │
│  areaService.ts                  │  │  Spinner.tsx     Textarea.tsx         │
│  processService.ts               │  │  Toast.tsx                            │
│  toolService.ts                  │  │                                       │
│  responsibleService.ts           │  │  → Componentes reutilizáveis          │
│  documentService.ts              │  │  → Estilizados com Tailwind CSS 4     │
│  dashboardService.ts             │  │  → Agnósticos de domínio              │
│  analyticsService.ts             │  └───────────────────────────────────────┘
│  changelogService.ts             │
│  index.ts (barrel export)        │
│                                  │
│  → Encapsulam chamadas HTTP      │
│  → Tipagem forte (TypeScript)    │
│  → Retornam AxiosResponse<T>     │
└───────────────┬──────────────────┘
                │
                │ usa custom hook
                ▼
┌──────────────────────────────────┐
│  🪝  HOOKS  (src/hooks/)         │
│                                  │
│  useApi<T>()                     │
│  ├── data: T | null              │
│  ├── loading: boolean            │
│  ├── error: string | null        │
│  ├── execute(promise)            │
│  └── reset()                     │
│                                  │
│  → Gerencia estado de requests   │
│  → Loading/Error automáticos     │
└───────────────┬──────────────────┘
                │
                │ HTTP (Axios)
                ▼
┌──────────────────────────────────┐
│  📡  TYPES  (src/types/)         │
│                                  │
│  ApiResponse<T>                  │
│  PaginatedResponse<T>            │
│  Area / AreaFormData             │
│  Process / ProcessFormData       │
│  ProcessFilters                  │
│  Tool / ToolFormData             │
│  Responsible / ResponsibleFormData│
│  Document / DocumentFormData     │
│  DashboardStats                  │
│  DashboardOverviewArea           │
│  AnalyticsInsight                │
│  ProcessChange                   │
│  BreadcrumbData                  │
│                                  │
│  → Tipagem TypeScript completa   │
│  → Espelha contratos da API      │
└──────────────────────────────────┘
```

### 📂 Estrutura de Pastas — Frontend

```
src/
├── main.tsx                        ← entry point + router config
├── index.css                       ← Tailwind CSS imports
├── components/
│   ├── layout/
│   │   ├── AppLayout.tsx           ← layout principal (Sidebar + Outlet)
│   │   ├── PageHeader.tsx          ← header reutilizável das pages
│   │   └── Sidebar.tsx             ← navegação lateral (lucide-react icons)
│   └── ui/
│       ├── Badge.tsx               ← status badges
│       ├── Button.tsx              ← botão estilizado
│       ├── ConfirmDialog.tsx       ← modal de confirmação
│       ├── EmptyState.tsx          ← estado vazio
│       ├── Input.tsx               ← input de texto
│       ├── Modal.tsx               ← modal genérico
│       ├── Select.tsx              ← dropdown select
│       ├── Spinner.tsx             ← loading spinner
│       ├── Textarea.tsx            ← textarea
│       └── Toast.tsx               ← notificações toast
├── hooks/
│   └── useApi.ts                   ← hook genérico de requisições
├── pages/
│   ├── DashboardPage.tsx
│   ├── AreasPage.tsx
│   ├── AreaTreePage.tsx
│   ├── ProcessesPage.tsx
│   ├── ProcessDetailPage.tsx
│   ├── ToolsPage.tsx
│   ├── ResponsiblesPage.tsx
│   ├── DocumentsPage.tsx
│   ├── AnalyticsPage.tsx
│   ├── ChangelogPage.tsx
│   └── NotFoundPage.tsx
├── services/
│   ├── api.ts                      ← Axios instance + interceptors
│   ├── index.ts                    ← barrel exports
│   ├── areaService.ts
│   ├── processService.ts
│   ├── toolService.ts
│   ├── responsibleService.ts
│   ├── documentService.ts
│   ├── dashboardService.ts
│   ├── analyticsService.ts
│   └── changelogService.ts
└── types/
    └── index.ts                    ← todas as interfaces/types
```

### 🔄 Fluxo Completo — Front-end

```
  Usuário clica em "Criar Processo"
       │
       ▼
  ┌─────────────────────────┐
  │   ProcessesPage.tsx      │  Form no Modal → ProcessFormData
  └──────────┬──────────────┘
             │
             ▼
  ┌─────────────────────────┐
  │   processService.ts      │  processService.create(formData)
  │                          │  → api.post<ApiResponse<Process>>('/processes', data)
  └──────────┬──────────────┘
             │
             ▼
  ┌─────────────────────────┐
  │   api.ts (Axios)         │  POST /api/processes
  │   interceptors           │  Content-Type: application/json
  └──────────┬──────────────┘
             │
             │  HTTP Request
             ▼
  ┌──────────────────────────────────────────────────┐
  │              LARAVEL API (Back-end)                │
  │                                                    │
  │  Route → ProcessRequest → Controller → Service     │
  │  → Repository → Model → DB                        │
  │  → Resource → JSON Response                        │
  └──────────┬───────────────────────────────────────┘
             │
             │  HTTP Response
             ▼
  ┌─────────────────────────┐
  │   useApi<Process>()      │  execute(promise)
  │   hook                   │  → data = response.data.data
  │                          │  → loading = false
  └──────────┬──────────────┘
             │
             ▼
  ┌─────────────────────────┐
  │   ProcessesPage.tsx      │  Re-render com dados novos
  │   + Toast notification   │  "Processo criado com sucesso!"
  └─────────────────────────┘
```

---

## 🔧 Stack Tecnológica

```
┌──────────────────────────────────────────────────────────────────────────────┐
│                                                                              │
│  BACK-END                           FRONT-END                                │
│  ─────────                          ──────────                               │
│  Laravel 13                         React 19.2                               │
│  PHP 8.2                            TypeScript 5.9                           │
│  Eloquent ORM                       Vite 8                                   │
│  SQLite / MySQL                     Tailwind CSS 4                           │
│  PHPUnit (29 testes)                React Router DOM 7                       │
│  Composer                           Axios 1.14                               │
│                                     Lucide React (ícones)                    │
│                                     ESLint 9                                 │
│                                                                              │
│  PADRÕES                            PADRÕES                                  │
│  ─────────                          ──────────                               │
│  Repository Pattern                 Service Layer (API)                      │
│  Service Layer                      Custom Hooks (useApi)                    │
│  Dependency Injection               Component-based UI                       │
│  Interface Segregation              Type-safe (TypeScript)                   │
│  Form Request Validation            Barrel Exports                           │
│  API Resources                      Client-side Routing                      │
│  Exception Handler                  Interceptors (Axios)                     │
│                                                                              │
└──────────────────────────────────────────────────────────────────────────────┘
```

---
