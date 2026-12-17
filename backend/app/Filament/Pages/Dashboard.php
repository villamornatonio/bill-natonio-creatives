<?php

namespace App\Filament\Pages;

use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\ContactMessage;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\DB;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Dashboard';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.dashboard';

    protected function getViewData(): array
    {
        $today = now()->toDateString();
        $thirtyDaysAgo = now()->subDays(29)->startOfDay()->toDateString();

        $bookings = Booking::query()
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->whereDate('event_date', '>=', $today)
            ->orderBy('event_date')
            ->get(['id', 'couple_names', 'event_date', 'location', 'status', 'total_amount']);

        $bookingIds = Booking::query()
            ->whereNotIn('status', ['cancelled'])
            ->pluck('id');

        $bookedValue = (float) Booking::query()
            ->whereKey($bookingIds)
            ->sum('total_amount');
        $received = (float) BookingPayment::query()->sum('amount');
        $activeReceived = (float) BookingPayment::query()
            ->whereIn('booking_id', $bookingIds)
            ->sum('amount');
        $receivedThisMonth = (float) BookingPayment::query()
            ->whereBetween('paid_at', [now()->startOfMonth()->toDateString(), $today])
            ->sum('amount');

        $pageViews = (int) DB::table('analytics_page_daily')
            ->whereBetween('date', [$thirtyDaysAgo, $today])
            ->sum('page_views');
        $uniqueVisitors = (int) DB::table('analytics_visitor_daily')
            ->whereBetween('date', [$thirtyDaysAgo, $today])
            ->distinct()
            ->count('visitor_hash');

        return [
            'upcomingCount' => $bookings->count(),
            'upcomingBookings' => $bookings->take(5),
            'unreadMessages' => ContactMessage::query()->where('is_read', false)->count(),
            'recentMessages' => ContactMessage::query()->latest()->limit(5)->get(),
            'received' => $received,
            'receivedThisMonth' => $receivedThisMonth,
            'outstanding' => max(0, $bookedValue - $activeReceived),
            'pageViews' => $pageViews,
            'uniqueVisitors' => $uniqueVisitors,
            'galleryCategories' => GalleryCategory::query()->count(),
            'galleryImages' => GalleryImage::query()->count(),
        ];
    }
}
