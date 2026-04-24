<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Database;
use App\Request;

final class DashboardController extends Controller
{
    public function index(Request $req): void
    {
        $this->ensureAuthenticated();

        $db = Database::instance();
        $stats = [
            'projects'  => (int)($db->fetch('SELECT COUNT(*) AS c FROM projects')['c'] ?? 0),
            'skills'    => (int)($db->fetch('SELECT COUNT(*) AS c FROM skills')['c'] ?? 0),
            'education' => (int)($db->fetch('SELECT COUNT(*) AS c FROM education')['c'] ?? 0),
            'social'    => (int)($db->fetch('SELECT COUNT(*) AS c FROM social_links')['c'] ?? 0),
        ];
        $latestProjects = $db->fetchAll('SELECT id, title, category, updated_at FROM projects ORDER BY updated_at DESC LIMIT 5');

        $this->view->send('admin/dashboard', [
            'title'           => 'Dashboard',
            'active'          => 'dashboard',
            'stats'           => $stats,
            'latestProjects'  => $latestProjects,
            'admin'           => Auth::user(),
        ]);
    }
}
