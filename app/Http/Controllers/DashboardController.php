<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventProposal;
use App\Models\Organization;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $organizationsCount = Organization::count();
        $eventsCount = Event::count();
        $attendanceCount = Attendance::count();

        $pendingProposalCount = EventProposal::where(
            'status',
            'pending'
        )->count();

        $chartLabels = [];
        $chartData = [];

        $firstMonth = now()->startOfMonth()->subMonths(5);

        for ($i = 0; $i < 6; $i++) {
            $month = $firstMonth->copy()->addMonths($i);
            $nextMonth = $month->copy()->addMonth();

            $chartLabels[] = $month->format('M Y');

            $chartData[] = Event::where('start_at', '>=', $month)
                ->where('start_at', '<', $nextMonth)
                ->count();
        }

        $upcomingEvents = Event::where('start_at', '>=', now())
            ->orderBy('start_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'organizationsCount',
            'eventsCount',
            'attendanceCount',
            'pendingProposalCount',
            'chartLabels',
            'chartData',
            'upcomingEvents'
        ));
    }
}