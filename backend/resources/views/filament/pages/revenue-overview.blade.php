@php
    $money = fn ($amount) => 'NZ$' . number_format((float) $amount, 2);
@endphp

<x-filament-panels::page>
    <div class="visitor-insights">
        <div class="visitor-insights-stats">
            @foreach ([
                ['label' => 'Revenue received', 'value' => $money($totalReceived), 'detail' => 'All recorded payments'],
                ['label' => "{$year} revenue", 'value' => $money($yearReceived), 'detail' => 'Payments received this year'],
                ['label' => 'Outstanding', 'value' => $money($outstanding), 'detail' => 'Booked value less payments'],
            ] as $stat)
                <article class="visitor-insights-card visitor-insights-stat">
                    <p class="visitor-insights-stat-label">{{ $stat['label'] }}</p>
                    <strong class="visitor-insights-stat-value">{{ $stat['value'] }}</strong>
                    <p class="visitor-insights-stat-detail">{{ $stat['detail'] }}</p>
                </article>
            @endforeach
        </div>

        <article class="visitor-insights-card visitor-insights-chart-card">
            <div class="visitor-insights-card-heading">
                <div>
                    <p class="visitor-insights-eyebrow">Payments by month</p>
                    <h2>{{ $year }} revenue</h2>
                </div>
                <span class="visitor-insights-period">{{ $money($yearReceived) }}</span>
            </div>
            @php $maxMonth = max(1, collect($months)->max('amount')); @endphp
            <div class="revenue-months">
                @foreach ($months as $month)
                    <div class="revenue-month">
                        <span class="revenue-month-value">{{ $money($month['amount']) }}</span>
                        <div class="revenue-month-bar-ctn">
                            <span class="revenue-month-bar" style="height: {{ max(3, ($month['amount'] / $maxMonth) * 100) }}%"></span>
                        </div>
                        <span>{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <div class="visitor-insights-card visitor-insights-pages">
            <div class="visitor-insights-card-heading">
                <div>
                    <p class="visitor-insights-eyebrow">Schedule</p>
                    <h2>Upcoming bookings</h2>
                </div>
            </div>
            <div class="visitor-insights-table-wrap">
                <table class="visitor-insights-table">
                    <thead>
                        <tr><th>Couple</th><th>Date</th><th>Location</th><th>Status</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($upcoming as $booking)
                            <tr>
                                <td>{{ $booking->couple_names }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($booking->event_date)->format('d M Y') }}</td>
                                <td>{{ $booking->location }}</td>
                                <td>{{ str($booking->status)->headline() }}</td>
                                <td>{{ $money($booking->total_amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="visitor-insights-empty">No upcoming bookings.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
