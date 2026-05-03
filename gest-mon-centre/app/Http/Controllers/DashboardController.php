<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Subscription;
use App\Models\Session;
use App\Models\Invoice;
use Carbon\Carbon;

/**
 * Contrôleur du tableau de bord
 */
class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord principal
     */
    public function index()
    {
        // Statistiques générales
        $activeMembers = Member::where('status', 'active')->count();
        
        $monthlyRevenue = Invoice::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->where('status', 'paid')
            ->sum('total');
        
        $upcomingSessions = Session::where('start_time', '>', now())
            ->orderBy('start_time')
            ->limit(5)
            ->get();
        
        // Calcul du taux d'occupation moyen des séances
        $totalCapacity = Session::sum('capacity');
        $totalRegistered = Session::withCount('members')->get()->sum('members_count');
        $occupancyRate = $totalCapacity > 0 ? round(($totalRegistered / $totalCapacity) * 100) : 0;
        
        // Derniers membres inscrits
        $recentMembers = Member::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Prochaines séances (déjà calculé plus haut)
        $nextSessions = $upcomingSessions;
        
        return view('dashboard', compact(
            'activeMembers',
            'monthlyRevenue',
            'upcomingSessions',
            'occupancyRate',
            'recentMembers',
            'nextSessions'
        ));
    }
}
