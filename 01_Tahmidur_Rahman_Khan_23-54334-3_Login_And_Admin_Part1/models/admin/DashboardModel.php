<?php
/**
 * Model: Admin DashboardModel — Part 1 (Operations, Approvals & Communication)
 * Owner: Md. Tahmidur Rahman Khan (ID: 23-54334-3, Group Leader)
 */

function getAdminDashboardStats(PDO $pdo): array
{
    $hasFleetModule = is_file(
        dirname(__DIR__, 3) . '/02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/admin/buses.php'
    );

    $stats = [
        'pendingPasses'  => (int)$pdo->query("SELECT COUNT(*) FROM bus_passes WHERE status = 'Pending'")->fetchColumn(),
        'totalPasses'    => (int)$pdo->query("SELECT COUNT(*) FROM bus_passes")->fetchColumn(),
        'pendingAccs'    => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student' AND status = 'Pending Approval'")->fetchColumn(),
        'totalAccs'      => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
        'totalNotifs'    => (int)$pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn(),
        'urgentSos'      => (int)$pdo->query("SELECT COUNT(*) FROM feedback_sos WHERE category = 'SOS Emergency' AND status != 'Resolved'")->fetchColumn(),
        'openIssues'     => (int)$pdo->query("SELECT COUNT(*) FROM feedback_sos WHERE status != 'Resolved'")->fetchColumn(),
        'totalFeedback'  => (int)$pdo->query("SELECT COUNT(*) FROM feedback_sos")->fetchColumn(),
        'hasFleetModule' => $hasFleetModule,
    ];

    if ($hasFleetModule) {
        $stats['activeBuses']  = (int)$pdo->query("SELECT COUNT(*) FROM buses WHERE status = 'Active'")->fetchColumn();
        $stats['totalBuses']   = (int)$pdo->query("SELECT COUNT(*) FROM buses")->fetchColumn();
        $stats['totalDrivers'] = (int)$pdo->query("SELECT COUNT(*) FROM drivers")->fetchColumn();
        $stats['totalRoutes']  = (int)$pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn();
        $stats['totalPickups'] = (int)$pdo->query("SELECT COUNT(*) FROM pickup_points")->fetchColumn();
        $stats['totalScheds']  = (int)$pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();
    }

    return $stats;
}
