<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventProposal;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $events = Event::visibleTo($user);
        $proposals = EventProposal::visibleTo($user);
        $organizationsCount = Organization::query()
            ->when(!$user->isAdmin(), fn ($query) => $query->where('org_id', $user->org_id))
            ->count();
        $eventsCount = (clone $events)->count();
        $attendanceCount = Attendance::whereIn('event_id', (clone $events)->select('event_id'))->count();

        $pendingProposalCount = (clone $proposals)->where(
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

            $chartData[] = (clone $events)->where('start_at', '>=', $month)
                ->where('start_at', '<', $nextMonth)
                ->count();
        }

        $upcomingEvents = (clone $events)->where('start_at', '>=', now())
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