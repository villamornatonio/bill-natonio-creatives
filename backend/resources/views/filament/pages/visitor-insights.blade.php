@php
    $maxTrend = max(1, collect($trend)->max('views'));
@endphp

<x-filament-panels::page>
    <div class="visitor-insights">
        <div class="visitor-insights-stats">
            @foreach ([
                ['label' => 'Page views', 'value' => number_format($pageViews), 'detail' => 'Total visits to tracked pages'],
                ['label' => 'Unique visitors', 'value' => number_format($uniqueVisitors), 'detail' => 'Anonymous daily visitors'],
                ['label' => 'Pages visited', 'value' => number_format($pagesVisited), 'detail' => 'Distinct page paths'],
            ] as $stat)
                <article class="visitor-insights-card visitor-insights-stat">
                    <p class="visitor-insights-stat-label">{{ $stat['label'] }}</p>
                    <strong class="visitor-insights-stat-value">{{ $stat['value'] }}</strong>
                    <p class="visitor-insights-stat-detail">{{ $stat['detail'] }} · Last 30 days</p>
                </article>
            @endforeach
        </div>

        <article class="visitor-insights-card visitor-insights-chart-card">
            <div class="visitor-insights-card-heading">
                <div>
                    <p class="visitor-insights-eyebrow">Traffic overview</p>
                    <h2>Daily page views</h2>
                </div>
                <span class="visitor-insights-period">30 days</span>
            </div>

            <div class="visitor-insights-chart" aria-label="Daily page views for the last 30 days">
                @foreach ($trend as $day)
                    <div class="visitor-insights-chart-column" title="{{ $day['date'] }}: {{ $day['views'] }} views">
                        <span
                            class="visitor-insights-chart-bar"
                            style="height: {{ max(3, ($day['views'] / $maxTrend) * 100) }}%"
                        ></span>
                    </div>
                @endforeach
            </div>
            <div class="visitor-insights-chart-labels">
                <span>{{ $trend[0]['date'] }}</span>
                <span>{{ $trend[array_key_last($trend)]['date'] }}</span>
            </div>
        </article>

        <div class="visitor-insights-tables">
            <article class="visitor-insights-card visitor-insights-pages">
                <div class="visitor-insights-card-heading">
                    <div>
                        <p class="visitor-insights-eyebrow">Content performance</p>
                        <h2>Top pages</h2>
                    </div>
                </div>
                <div class="visitor-insights-table-wrap">
                    <table class="visitor-insights-table">
                        <thead>
                            <tr>
                                <th>Page</th>
                                <th>Views</th>
                                <th>Visitors</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topPages as $page)
                                <tr>
                                    <td><span class="visitor-insights-path">{{ $page['path'] }}</span></td>
                                    <td>{{ number_format($page['page_views']) }}</td>
                                    <td>{{ number_format($page['visitors']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="visitor-insights-empty">No visitor data yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="visitor-insights-card visitor-insights-sources">
                <div class="visitor-insights-card-heading">
                    <div>
                        <p class="visitor-insights-eyebrow">Discovery</p>
                        <h2>Traffic sources</h2>
                    </div>
                </div>
                <div class="visitor-insights-source-list">
                    @forelse ($referrers as $referrer)
                        <div class="visitor-insights-source">
                            <span>{{ $referrer->referrer_host }}</span>
                            <strong>{{ number_format($referrer->visits) }}</strong>
                        </div>
                    @empty
                        <p class="visitor-insights-empty">No external referrers yet.</p>
                    @endforelse
                </div>
            </article>
        </div>

        <p class="visitor-insights-privacy">
            Analytics are anonymous and aggregated. Raw IP addresses and individual browsing histories are not stored.
            Data older than {{ config('analytics.retention_days') }} days is removed automatically.
        </p>
    </div>
</x-filament-panels::page>
