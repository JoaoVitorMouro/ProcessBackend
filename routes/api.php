<?php

/**
 * Rotas da API REST do sistema de Mapeamento de Processos.
 *
 * Todas as rotas possuem o prefixo /api/ (definido automaticamente pelo Laravel).
 * Formato de comunicação: JSON.
 *
 * Estrutura de endpoints:
 *
 *   ┌─ Dashboard ──────────────────────────────────────────────┐
 *   │  GET /api/dashboard/stats     → Estatísticas gerais      │
 *   │  GET /api/dashboard/overview  → Visão geral por área     │
 *   └─────────────────────────────────────────────────────────┘
 *
 *   ┌─ Áreas ─────────────────────────────────────────────────┐
 *   │  GET    /api/areas             → Listar áreas            │
 *   │  POST   /api/areas             → Criar área              │
 *   │  GET    /api/areas/{id}        → Detalhes da área        │
 *   │  PUT    /api/areas/{id}        → Atualizar área          │
 *   │  DELETE /api/areas/{id}        → Remover área            │
 *   │  GET    /api/areas/{id}/tree   → Árvore de processos     │
 *   └─────────────────────────────────────────────────────────┘
 *
 *   ┌─ Processos ─────────────────────────────────────────────┐
 *   │  GET    /api/processes                  → Listar         │
 *   │  POST   /api/processes                  → Criar          │
 *   │  GET    /api/processes/{id}             → Detalhes       │
 *   │  PUT    /api/processes/{id}             → Atualizar      │
 *   │  DELETE /api/processes/{id}             → Remover         │
 *   │  PATCH  /api/processes/{id}/move        → Mover          │
 *   │  GET    /api/processes/{id}/breadcrumb  → Breadcrumb     │
 *   └─────────────────────────────────────────────────────────┘
 *
 *   ┌─ Ferramentas ───────────────────────────────────────────┐
 *   │  CRUD: /api/tools                                       │
 *   └─────────────────────────────────────────────────────────┘
 *
 *   ┌─ Responsáveis ──────────────────────────────────────────┐
 *   │  CRUD: /api/responsibles                                │
 *   └─────────────────────────────────────────────────────────┘
 *
 *   ┌─ Documentos ────────────────────────────────────────────┐
 *   │  CRUD: /api/documents                                   │
 *   └─────────────────────────────────────────────────────────┘
 */

use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ChangelogController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\ProcessController;
use App\Http\Controllers\Api\ResponsibleController;
use App\Http\Controllers\Api\ToolController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dashboard - Estatísticas e Visão Geral
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')->group(function () {
    Route::get('stats', [DashboardController::class, 'stats']);
    Route::get('overview', [DashboardController::class, 'overview']);
});

/*
|--------------------------------------------------------------------------
| Analytics - Insights e Saúde
|--------------------------------------------------------------------------
*/
Route::prefix('analytics')->group(function () {
    Route::get('insights', [AnalyticsController::class, 'insights']);
});

/*
|--------------------------------------------------------------------------
| Áreas - CRUD + Árvore de Processos
|--------------------------------------------------------------------------
*/
Route::apiResource('areas', AreaController::class);
Route::get('areas/{area}/tree', [AreaController::class, 'tree']);

/*
|--------------------------------------------------------------------------
| Processos - CRUD + Mover + Breadcrumb + Changelog
|--------------------------------------------------------------------------
*/
Route::apiResource('processes', ProcessController::class);
Route::patch('processes/{process}/move', [ProcessController::class, 'move']);
Route::get('processes/{process}/breadcrumb', [ProcessController::class, 'breadcrumb']);
Route::get('processes/{process}/changelog', [ChangelogController::class, 'processChangelog']);
Route::post('processes/{process}/changelog/{change}/restore', [ChangelogController::class, 'restore']);

/*
|--------------------------------------------------------------------------
| Ferramentas - CRUD
|--------------------------------------------------------------------------
*/
Route::apiResource('tools', ToolController::class);

/*
|--------------------------------------------------------------------------
| Responsáveis - CRUD
|--------------------------------------------------------------------------
*/
Route::apiResource('responsibles', ResponsibleController::class);

/*
|--------------------------------------------------------------------------
| Documentos - CRUD
|--------------------------------------------------------------------------
*/
Route::apiResource('documents', DocumentController::class);

/*
|--------------------------------------------------------------------------
| Changelog - Histórico Geral
|--------------------------------------------------------------------------
*/
Route::get('changelog', [ChangelogController::class, 'allChanges']);
