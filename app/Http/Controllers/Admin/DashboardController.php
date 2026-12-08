<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditionApplication;
use App\Models\Founder;
use App\Models\Group;
use App\Models\Member;
use App\Models\MemberReview;
use App\Models\NewsPost;
use App\Models\PartnershipInquiry;
use App\Models\Song;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $applicationStatuses = AuditionApplication::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $inquiryStatuses = PartnershipInquiry::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $months = collect(range(5, 0))->map(function (int $ago) {
            $month = Carbon::now()->startOfMonth()->subMonths($ago);

            return [
                'key' => $month->format('Y-m'),
                'label' => $month->format('M'),
                'start' => $month->copy(),
                'end' => $month->copy()->endOfMonth(),
            ];
        });

        $activity = [
            'labels' => $months->pluck('label')->values()->all(),
            'auditions' => $months->map(function (array $month) {
                return AuditionApplication::query()
                    ->whereBetween('created_at', [$month['start'], $month['end']])
                    ->count();
            })->values()->all(),
            'inquiries' => $months->map(function (array $month) {
                return PartnershipInquiry::query()
                    ->whereBetween('created_at', [$month['start'], $month['end']])
                    ->count();
            })->values()->all(),
            'songs' => $months->map(function (array $month) {
                return Song::query()
                    ->whereBetween('released_on', [$month['start']->toDateString(), $month['end']->toDateString()])
                    ->count();
            })->values()->all(),
        ];

        $statusKeys = ['new', 'reviewed', 'archived'];

        return view('admin.dashboard', [
            'stats' => [
                'groups' => Group::count(),
                'members' => Member::count(),
                'songs' => Song::count(),
                'news' => NewsPost::count(),
                'founders' => Founder::count(),
                'reviews' => MemberReview::count(),
                'applications' => AuditionApplication::count(),
                'new_applications' => AuditionApplication::where('status', 'new')->count(),
                'inquiries' => PartnershipInquiry::count(),
                'new_inquiries' => PartnershipInquiry::where('status', 'new')->count(),
            ],
            'charts' => [
                'catalog' => [
                    'labels' => ['Groups', 'Members', 'Songs', 'News', 'Founders', 'Reviews'],
                    'values' => [
                        Group::count(),
                        Member::count(),
                        Song::count(),
                        NewsPost::count(),
                        Founder::count(),
                        MemberReview::count(),
                    ],
                ],
                'inbox' => [
                    'labels' => ['New', 'Reviewed', 'Archived'],
                    'auditions' => collect($statusKeys)->map(fn (string $status) => (int) ($applicationStatuses[$status] ?? 0))->values()->all(),
                    'inquiries' => collect($statusKeys)->map(fn (string $status) => (int) ($inquiryStatuses[$status] ?? 0))->values()->all(),
                ],
                'activity' => $activity,
            ],
            'applications' => AuditionApplication::latest()->take(5)->get(),
            'inquiries' => PartnershipInquiry::latest()->take(5)->get(),
            'songs' => Song::with('group')->latest('released_on')->take(5)->get(),
            'posts' => NewsPost::latest('published_at')->take(5)->get(),
        ]);
    }
}
