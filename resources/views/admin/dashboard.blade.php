@extends('layouts.admin')

@section('title', 'Dashboard')
@section('kicker', 'Overview')
@section('heading', 'Admin dashboard')

@section('content')
    <div class="admin-stats">
        <article><strong>{{ $stats['new_applications'] }}</strong><span>New auditions</span></article>
        <article><strong>{{ $stats['new_inquiries'] }}</strong><span>New inquiries</span></article>
        <article><strong>{{ $stats['groups'] }}</strong><span>Groups</span></article>
        <article><strong>{{ $stats['members'] }}</strong><span>Members</span></article>
        <article><strong>{{ $stats['songs'] }}</strong><span>Songs</span></article>
        <article><strong>{{ $stats['news'] }}</strong><span>News posts</span></article>
    </div>

    <div class="admin-charts" data-admin-charts='@json($charts)'>
        <section class="admin-panel admin-chart-card">
            <div class="admin-panel-head">
                <h2>Catalog overview</h2>
                <span class="admin-muted">Live roster totals</span>
            </div>
            <div class="admin-chart-frame">
                <canvas id="admin-chart-catalog" aria-label="Catalog overview chart"></canvas>
            </div>
        </section>

        <section class="admin-panel admin-chart-card">
            <div class="admin-panel-head">
                <h2>Inbox status</h2>
                <span class="admin-muted">Auditions vs inquiries</span>
            </div>
            <div class="admin-chart-frame admin-chart-frame-doughnut">
                <canvas id="admin-chart-inbox" aria-label="Inbox status chart"></canvas>
            </div>
        </section>

        <section class="admin-panel admin-chart-card admin-chart-wide">
            <div class="admin-panel-head">
                <h2>Activity · last 6 months</h2>
                <span class="admin-muted">Auditions, inquiries, song releases</span>
            </div>
            <div class="admin-chart-frame">
                <canvas id="admin-chart-activity" aria-label="Six month activity chart"></canvas>
            </div>
        </section>
    </div>

    <div class="admin-grid-2">
        <section class="admin-panel">
            <div class="admin-panel-head">
                <h2>Recent auditions</h2>
                <a href="{{ route('admin.applications.index') }}">View all</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th>Name</th><th>City</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            <tr>
                                <td><a href="{{ route('admin.applications.show', $application) }}">{{ $application->full_name }}</a></td>
                                <td>{{ $application->city }}</td>
                                <td><span class="admin-badge">{{ $application->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No applications yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-head">
                <h2>Recent inquiries</h2>
                <a href="{{ route('admin.inquiries.index') }}">View all</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th>Name</th><th>Service</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($inquiries as $inquiry)
                            <tr>
                                <td><a href="{{ route('admin.inquiries.show', $inquiry) }}">{{ $inquiry->name }}</a></td>
                                <td>{{ config('bcrl.services')[$inquiry->service]['title'] ?? $inquiry->service }}</td>
                                <td><span class="admin-badge">{{ $inquiry->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No inquiries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="admin-grid-2" style="margin-top:16px">
        <section class="admin-panel">
            <div class="admin-panel-head">
                <h2>Latest songs</h2>
                <a href="{{ route('admin.songs.index') }}">Manage</a>
            </div>
            <ul class="admin-list">
                @foreach ($songs as $song)
                    <li>
                        <a href="{{ route('admin.songs.edit', $song) }}">{{ $song->title }}</a>
                        <span>{{ $song->group->name }} · {{ $song->released_on->format('M Y') }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="admin-panel">
            <div class="admin-panel-head">
                <h2>Latest news</h2>
                <a href="{{ route('admin.news.index') }}">Manage</a>
            </div>
            <ul class="admin-list">
                @foreach ($posts as $post)
                    <li>
                        <a href="{{ route('admin.news.edit', $post) }}">{{ $post->title }}</a>
                        <span>{{ $post->category }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js" defer></script>
    <script defer>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.Chart === 'undefined') {
                return;
            }

            const root = document.querySelector('[data-admin-charts]');
            if (!root) {
                return;
            }

            let data = {};
            try {
                data = JSON.parse(root.getAttribute('data-admin-charts') || '{}');
            } catch (e) {
                return;
            }

            const gold = '#e2a322';
            const foam = 'rgba(244, 240, 239, 0.78)';
            const muted = 'rgba(244, 240, 239, 0.45)';
            const grid = 'rgba(244, 240, 239, 0.08)';

            Chart.defaults.color = muted;
            Chart.defaults.borderColor = grid;
            Chart.defaults.font.family = "'Manrope', system-ui, sans-serif";

            const catalog = document.getElementById('admin-chart-catalog');
            if (catalog && data.catalog) {
                new Chart(catalog, {
                    type: 'bar',
                    data: {
                        labels: data.catalog.labels,
                        datasets: [{
                            label: 'Total',
                            data: data.catalog.values,
                            backgroundColor: [
                                'rgba(226, 163, 34, 0.85)',
                                'rgba(226, 163, 34, 0.7)',
                                'rgba(226, 163, 34, 0.55)',
                                'rgba(244, 240, 239, 0.35)',
                                'rgba(244, 240, 239, 0.22)',
                                'rgba(255, 180, 162, 0.55)',
                            ],
                            borderRadius: 10,
                            borderSkipped: false,
                            maxBarThickness: 42,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#12100f',
                                titleColor: foam,
                                bodyColor: foam,
                                borderColor: 'rgba(226, 163, 34, 0.35)',
                                borderWidth: 1,
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: muted },
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: muted },
                                grid: { color: grid },
                            },
                        },
                    },
                });
            }

            const inbox = document.getElementById('admin-chart-inbox');
            if (inbox && data.inbox) {
                new Chart(inbox, {
                    type: 'doughnut',
                    data: {
                        labels: data.inbox.labels,
                        datasets: [
                            {
                                label: 'Auditions',
                                data: data.inbox.auditions,
                                backgroundColor: ['#e2a322', 'rgba(226, 163, 34, 0.45)', 'rgba(244, 240, 239, 0.22)'],
                                borderWidth: 0,
                                hoverOffset: 6,
                            },
                            {
                                label: 'Inquiries',
                                data: data.inbox.inquiries,
                                backgroundColor: ['#ffb4a2', 'rgba(255, 180, 162, 0.45)', 'rgba(244, 240, 239, 0.14)'],
                                borderWidth: 0,
                                hoverOffset: 6,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '58%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    color: foam,
                                },
                            },
                            tooltip: {
                                backgroundColor: '#12100f',
                                titleColor: foam,
                                bodyColor: foam,
                                borderColor: 'rgba(226, 163, 34, 0.35)',
                                borderWidth: 1,
                            },
                        },
                    },
                });
            }

            const activity = document.getElementById('admin-chart-activity');
            if (activity && data.activity) {
                new Chart(activity, {
                    type: 'line',
                    data: {
                        labels: data.activity.labels,
                        datasets: [
                            {
                                label: 'Auditions',
                                data: data.activity.auditions,
                                borderColor: gold,
                                backgroundColor: 'rgba(226, 163, 34, 0.18)',
                                fill: true,
                                tension: 0.35,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                            },
                            {
                                label: 'Inquiries',
                                data: data.activity.inquiries,
                                borderColor: '#ffb4a2',
                                backgroundColor: 'rgba(255, 180, 162, 0.12)',
                                fill: true,
                                tension: 0.35,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                            },
                            {
                                label: 'Songs',
                                data: data.activity.songs,
                                borderColor: 'rgba(244, 240, 239, 0.75)',
                                backgroundColor: 'transparent',
                                tension: 0.35,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                                borderDash: [5, 4],
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 12,
                                    usePointStyle: true,
                                    pointStyle: 'line',
                                    color: foam,
                                },
                            },
                            tooltip: {
                                backgroundColor: '#12100f',
                                titleColor: foam,
                                bodyColor: foam,
                                borderColor: 'rgba(226, 163, 34, 0.35)',
                                borderWidth: 1,
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: muted },
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: muted },
                                grid: { color: grid },
                            },
                        },
                    },
                });
            }
        });
    </script>
@endpush
