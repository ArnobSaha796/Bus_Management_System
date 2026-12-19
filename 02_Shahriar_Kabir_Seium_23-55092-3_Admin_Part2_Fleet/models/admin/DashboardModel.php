<?php
/**
 * Model: Admin DashboardModel — Part 2 (Fleet, Drivers, Routes & Scheduling)
 * Owner: Md. Shahriar Kabir Seium (ID: 23-55092-3)
 */

function getAdminDashboardStats(PDO $pdo): array
{
    return [
        'activeBuses'  => (int)$pdo->query("SELECT COUNT(*) FROM buses WHERE status = 'Active'")->fetchColumn(),
        'totalBuses'   => (int)$pdo->query("SELECT COUNT(*) FROM buses")->fetchColumn(),
        'totalDrivers' => (int)$pdo->query("SELECT COUNT(*) FROM drivers")->fetchColumn(),
        'totalRoutes'  => (int)$pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn(),
        'totalPickups' => (int)$pdo->query("SELECT COUNT(*) FROM pickup_points")->fetchColumn(),
        'totalScheds'  => (int)$pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn(),
    ];
}
