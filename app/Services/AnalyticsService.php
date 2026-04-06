<?php

namespace App\Services;

use App\Repositories\Interfaces\AnalyticsRepositoryInterface;

class AnalyticsService
{
    public function __construct(protected AnalyticsRepositoryInterface $repository)
    {
    }

    public function getInsights(): array
    {
        $insights = [];

        $deepProcesses = $this->repository->getDeepProcesses(5);
        foreach ($deepProcesses as $dp) {
            $insights[] = [
                'type'         => 'deep_nesting',
                'severity'     => 'warning',
                'process_id'   => $dp['id'],
                'process_name' => $dp['name'],
                'depth'        => $dp['depth'],
                'message'      => "Este processo tem {$dp['depth']} níveis de profundidade. Considere reorganizar.",
                'suggestion'   => 'Agrupe subprocessos correlatos ou aumente a profundidade máxima permitida.',
            ];
        }

        $orphanedTools = $this->repository->getOrphanedToolsCount();
        if ($orphanedTools > 0) {
            $insights[] = [
                'type'       => 'orphaned_tools',
                'severity'   => 'info',
                'count'      => $orphanedTools,
                'message'    => "{$orphanedTools} ferramentas não estão vinculadas a nenhum processo.",
                'suggestion' => 'Vincule essas ferramentas aos processos ou remova-as.',
            ];
        }

        $orphanedResponsibles = $this->repository->getOrphanedResponsiblesCount();
        if ($orphanedResponsibles > 0) {
            $insights[] = [
                'type'       => 'orphaned_responsibles',
                'severity'   => 'info',
                'count'      => $orphanedResponsibles,
                'message'    => "{$orphanedResponsibles} responsáveis não estão vinculados a nenhum processo.",
                'suggestion' => 'Atribua esses responsáveis aos processos ou remova-os.',
            ];
        }

        $areasCoverage = $this->repository->getAreasDocumentCoverage();
        foreach ($areasCoverage as $ac) {
            if ($ac['coverage'] < 50 && $ac['total_processes'] > 0) {
                $insights[] = [
                    'type'       => 'low_document_coverage',
                    'severity'   => 'warning',
                    'area_id'    => $ac['area_id'],
                    'area_name'  => $ac['area_name'],
                    'percentage' => $ac['coverage'],
                    'message'    => "Apenas {$ac['coverage']}% dos processos em '{$ac['area_name']}' têm documentos.",
                    'suggestion' => 'Aumente a documentação nessa área. Documente pelo menos os processos críticos.',
                ];
            }
        }

        $unassigned = $this->repository->getUnassignedProcessesCount();
        if ($unassigned > 0) {
            $insights[] = [
                'type'       => 'unassigned_processes',
                'severity'   => 'warning',
                'count'      => $unassigned,
                'message'    => "{$unassigned} processos não têm responsáveis atribuídos.",
                'suggestion' => 'Atribua responsáveis a todos os processos para melhor rastreabilidade.',
            ];
        }

        $oldDrafts = $this->repository->getOldDraftsCount(30);
        if ($oldDrafts > 0) {
            $insights[] = [
                'type'       => 'old_drafts',
                'severity'   => 'info',
                'count'      => $oldDrafts,
                'message'    => "{$oldDrafts} processos estão em rascunho há mais de 30 dias.",
                'suggestion' => 'Revise e finalize esses processos ou remova-os se não forem mais necessários.',
            ];
        }

        return [
            'insights'       => $insights,
            'total_insights' => count($insights),
            'critical_count' => count(array_filter($insights, fn ($i) => $i['severity'] === 'critical')),
            'warning_count'  => count(array_filter($insights, fn ($i) => $i['severity'] === 'warning')),
            'info_count'     => count(array_filter($insights, fn ($i) => $i['severity'] === 'info')),
        ];
    }
}
