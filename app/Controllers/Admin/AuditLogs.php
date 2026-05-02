<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AuditLogModel;

class AuditLogs extends BaseController
{
    protected AuditLogModel $auditModel;

    public function __construct()
    {
        $this->auditModel = new AuditLogModel();
    }

    // ----------------------------------------------------------------
    // GET /admin/audit-logs
    // ----------------------------------------------------------------
    public function index(): string
    {
        $action   = $this->request->getGet('action');
        $module   = $this->request->getGet('module');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo   = $this->request->getGet('date_to');
        $search   = $this->request->getGet('search');

        $builder = $this->auditModel
            ->select('audit_logs.*, users.name AS user_name, users.avatar AS user_avatar')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->orderBy('audit_logs.created_at', 'DESC');

        if ($action)   $builder->where('audit_logs.action', strtoupper($action));
        if ($module)   $builder->where('audit_logs.module', $module);
        if ($dateFrom) $builder->where('audit_logs.created_at >=', $dateFrom . ' 00:00:00');
        if ($dateTo)   $builder->where('audit_logs.created_at <=', $dateTo   . ' 23:59:59');
        if ($search) {
            $builder->groupStart()
                        ->like('users.name', $search)
                        ->orLike('audit_logs.description', $search)
                        ->orLike('audit_logs.ip_address', $search)
                    ->groupEnd();
        }

        $logs    = $builder->paginate(14, 'default');
        $pager   = $this->auditModel->pager;
        $actions = ['CREATE', 'UPDATE', 'DELETE', 'LOGIN', 'LOGOUT', 'LOGIN_FAIL'];
        $modules = array_column(
            $this->auditModel->select('module')->distinct()->orderBy('module','ASC')->findAll(),
            'module'
        );

        return view('admin/audit/index', [
            'title'   => 'Audit Logs',
            'logs'    => $logs,
            'pager'   => $pager,
            'actions' => $actions,
            'modules' => $modules,
            'filters' => compact('action', 'module', 'dateFrom', 'dateTo', 'search'),
        ]);
    }

    // ----------------------------------------------------------------
    // GET /admin/audit-logs/download?period=weekly|monthly&format=pdf|csv
    // ----------------------------------------------------------------
    public function download()
    {
        $period = $this->request->getGet('period') ?? 'weekly';   // weekly | monthly
        $format = $this->request->getGet('format') ?? 'pdf';      // pdf | csv

        // Date range
        if ($period === 'monthly') {
            $dateFrom = date('Y-m-01');
            $dateTo   = date('Y-m-t');
            $label    = 'Monthly Report — ' . date('F Y');
        } else {
            $dateFrom = date('Y-m-d', strtotime('monday this week'));
            $dateTo   = date('Y-m-d', strtotime('sunday this week'));
            $label    = 'Weekly Report — ' . date('M d', strtotime($dateFrom))
                      . ' to ' . date('M d, Y', strtotime($dateTo));
        }

        $logs = $this->auditModel
            ->select('audit_logs.*, users.name AS user_name, users.avatar AS user_avatar')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->where('audit_logs.created_at >=', $dateFrom . ' 00:00:00')
            ->where('audit_logs.created_at <=', $dateTo   . ' 23:59:59')
            ->orderBy('audit_logs.created_at', 'DESC')
            ->findAll();

        // ── CSV export ──
        if ($format === 'csv') {
            $filename = 'jongohub-audit-' . $period . '-' . date('Y-m-d') . '.csv';
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');

            $out = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fputs($out, "\xEF\xBB\xBF");
            fputcsv($out, ['#', 'Timestamp', 'User', 'Action', 'Module', 'Record ID', 'Description']);
            foreach ($logs as $i => $log) {
                fputcsv($out, [
                    $i + 1,
                    date('M d, Y g:i:s A', strtotime($log['created_at'])),
                    $log['user_name'] ?? 'Deleted User',
                    $log['action'],
                    $log['module'],
                    $log['record_id'] ?? '—',
                    $log['description'] ?? '—',
                ]);
            }
            fclose($out);
            exit;
        }

        // ── PDF-printable HTML export ──
        $countByAction = array_count_values(array_column($logs, 'action'));

        return view('admin/audit/report', [
            'title'         => 'Audit Report',
            'label'         => $label,
            'period'        => $period,
            'dateFrom'      => $dateFrom,
            'dateTo'        => $dateTo,
            'logs'          => $logs,
            'countByAction' => $countByAction,
            'generatedAt'   => date('F j, Y \a\t g:i A'),
            'adminName'     => session()->get('name'),
        ]);
    }
}
