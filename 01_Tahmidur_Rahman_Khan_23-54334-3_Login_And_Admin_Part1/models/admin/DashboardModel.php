<?php
/**
 * Model: Admin DashboardModel — Part 1 (Operations, Approvals & Communication)
 * Owner: Md. Tahmidur Rahman Khan (ID: 23-54334-3, Group Leader)
 */

function getAdminDashboardStats(PDO $pdo): array
{
    return [
        'pendingPasses' => (int)$pdo->query("SELECT COUNT(*) FROM bus_passes WHERE status = 'Pending'")->fetchColumn(),
        'totalPasses'   => (int)$pdo->query("SELECT COUNT(*) FROM bus_passes")->fetchColumn(),
        'pendingAccs'   => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student' AND status = 'Pending Approval'")->fetchColumn(),
        'totalAccs'     => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
        'totalNotifs'   => (int)$pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn(),
        'urgentSos'     => (int)$pdo->query("SELECT COUNT(*) FROM feedback_sos WHERE category = 'SOS Emergency' AND status != 'Resolved'")->fetchColumn(),
        'openIssues'    => (int)$pdo->query("SELECT COUNT(*) FROM feedback_sos WHERE status != 'Resolved'")->fetchColumn(),
        'totalFeedback' => (int)$pdo->query("SELECT COUNT(*) FROM feedback_sos")->fetchColumn(),
    ];
}
