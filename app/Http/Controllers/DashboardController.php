<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventProposal;
use App\Models\Member;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** One dashboard for everyone; every query is limited by visibleTo(). */
    public function index(Request $request): View
    {
        $user = $request->user();

        if (!$user->isAdmin() && $user->org_id === null) {
            return view('dashboard-unassigned');
        }

        $proposals = fn () => EventProposal::visibleTo($user);
        $events = fn () => Event::visibleTo($user);
        $attendances = fn () => Attendance::visibleTo($user);

        $chartLabels = [];
        $chartData = [];
        $firstMonth = now()->startOfMonth()->subMonths(5);

        for ($i = 0; $i < 6; $i++) {
            $month = $firstMonth->copy()->addMonths($i);

            $chartLabels[] = $month->format('M Y');
            $chartData[] = $events()
                ->where('status', '!=', 'cancelled')
                ->where('start_at', '>=', $month)
                ->where('start_at', '<', $month->copy()->addMonth())
                ->count();
        }

        $proposalStats = $proposals()->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');
        $attendanceStats = $attendances()->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('dashboard', [
            'isAdmin' => $user->isAdmin(),
            'organization' => $user->isAdmin() ? null : $user->organization,
            'organizationsCount' => $user->isAdmin() ? Organization::count() : null,
            'membersCount' => Member::visibleTo($user)->count(),
            'eventsCount' => $events()->count(),
            'attendanceCount' => $attendances()->count(),
            'pendingProposalCount' => (int) ($proposalStats[EventProposal::PENDING] ?? 0),
            'proposalStats' => $proposalStats,
            'attendanceStats' => $attendanceStats,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'upcomingEvents' => $events()->with('organization')
                ->where('status', 'scheduled')
                ->where('start_at', '>=', now())
                ->orderBy('start_at')->take(5)->get(),
            // Admins get the review queue, oldest first; officers their latest submissions.
            'proposalList' => $user->isAdmin()
                ? $proposals()->with('organization')->where('status', EventProposal::PENDING)
                    ->orderBy('proposal_id')->take(5)->get()
                : $proposals()->orderByDesc('proposal_id')->take(5)->get(),
            'recentAttendance' => $attendances()->with('event')
                ->orderByDesc('attendance_id')->take(5)->get(),
            'organizationSummaries' => $user->isAdmin()
                ? Organization::withCount([
                    'members',
                    'events',
                    'eventProposals as pending_count' => fn ($query) => $query->where('status', EventProposal::PENDING),
                ])->orderBy('org_name')->get()
                : collect(),
        ]);
    }
}
