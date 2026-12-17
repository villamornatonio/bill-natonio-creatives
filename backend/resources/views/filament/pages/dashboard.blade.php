@php
    $money = fn ($amount) => 'NZ$' . number_format((float) $amount, 2);
    $bookingUrl = \App\Filament\Resources\Bookings\BookingResource::getUrl('index');
    $contactUrl = \App\Filament\Resources\ContactMessages\ContactMessageResource::getUrl('index');
@endphp

<x-filament-panels::page>
    <div class="visitor-insights">
        <div class="visitor-insights-stats">
            @foreach ([
                ['label' => 'Revenue received', 'value' => $money($received), 'detail' => $money($receivedThisMonth) . ' this month', 'url' => \App\Filament\Pages\RevenueOverview::getUrl(), 'tone' => 'success'],
                ['label' => 'Outstanding', 'value' => $money($outstanding), 'detail' => 'Remaining on active bookings', 'url' => $bookingUrl, 'tone' => 'warning'],
                ['label' => 'Upcoming bookings', 'value' => $upcomingCount, 'detail' => 'Active future events', 'url' => $bookingUrl, 'tone' => 'info'],
                ['label' => 'Unread enquiries', 'value' => $unreadMessages, 'detail' => 'Contact inbox items', 'url' => $contactUrl, 'tone' => $unreadMessages ? 'danger' : 'success'],
                ['label' => 'Visitors · 30 days', 'value' => number_format($uniqueVisitors), 'detail' => number_format($pageViews) . ' page views', 'url' => \App\Filament\Pages\VisitorInsights::getUrl(), 'tone' => 'info'],
                ['label' => 'Published gallery', 'value' => number_format($galleryImages), 'detail' => $galleryCategories . ' categories', 'url' => \App\Filament\Resources\GalleryImages\GalleryImageResource::getUrl('index'), 'tone' => 'gray'],
            ] as $stat)
                <a href="{{ $stat['url'] }}" class="visitor-insights-card visitor-insights-stat" style="text-decoration:none">
                    <p class="visitor-insights-stat-label">{{ $stat['label'] }}</p>
                    <strong class="visitor-insights-stat-value">{{ $stat['value'] }}</strong>
                    <p class="visitor-insights-stat-detail">{{ $stat['detail'] }}</p>
                </a>
            @endforeach
        </div>

        <div class="visitor-insights-grid">
            <article class="visitor-insights-card visitor-insights-pages">
                <div class="visitor-insights-card-heading">
                    <div>
                        <p class="visitor-insights-eyebrow">Next on the calendar</p>
                        <h2>Upcoming bookings</h2>
                    </div>
                    <a href="{{ $bookingUrl }}" class="fi-link">View all</a>
                </div>
                <div class="visitor-insights-table-wrap">
                    <table class="visitor-insights-table">
                        <thead>
                            <tr><th>Client</th><th>Date</th><th>Location</th><th>Status</th><th>Value</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingBookings as $booking)
                                <tr>
                                    <td><a href="{{ \App\Filament\Resources\Bookings\BookingResource::getUrl('edit', ['record' => $booking]) }}">{{ $booking->couple_names }}</a></td>
                                    <td>{{ $booking->event_date->format('d M Y') }}</td>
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
            </article>

            <article class="visitor-insights-card visitor-insights-pages">
                <div class="visitor-insights-card-heading">
                    <div>
                        <p class="visitor-insights-eyebrow">Needs your attention</p>
                        <h2>Recent enquiries</h2>
                    </div>
                    <a href="{{ $contactUrl }}" class="fi-link">Open inbox</a>
                </div>
                <div class="visitor-insights-table-wrap">
                    <table class="visitor-insights-table">
                        <thead>
                            <tr><th>Sender</th><th>Subject</th><th>Received</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMessages as $message)
                                <tr>
                                    <td><a href="{{ \App\Filament\Resources\ContactMessages\ContactMessageResource::getUrl('edit', ['record' => $message]) }}">{{ $message->name }}</a></td>
                                    <td>{{ str($message->subject)->limit(35) }}</td>
                                    <td>{{ $message->created_at->diffForHumans() }}</td>
                                    <td>{{ $message->is_read ? 'Read' : 'Unread' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="visitor-insights-empty">No enquiries received yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        </div>
    </div>
</x-filament-panels::page>
