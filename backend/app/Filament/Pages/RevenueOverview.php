<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class RevenueOverview extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Revenue';
    protected static ?string $title = 'Revenue Overview';
    protected static ?int $navigationSort = 3;
    protected string $view = 'filament.pages.revenue-overview';

    protected function getViewData(): array
    {
        $year = now()->year;
        $totalReceived = (float) DB::table('booking_payments')->sum('amount');
        $yearReceived = (float) DB::table('booking_payments')
            ->whereYear('paid_at', $year)
            ->sum('amount');
        $bookings = DB::table('bookings')
            ->whereNotIn('status', ['cancelled'])
            ->leftJoin('booking_payments', 'bookings.id', '=', 'booking_payments.booking_id')
            ->select('bookings.id', 'bookings.total_amount')
            ->selectRaw('COALESCE(SUM(booking_payments.amount), 0) as amount_paid')
            ->groupBy('bookings.id', 'bookings.total_amount')
            ->get();
        $bookedValue = (float) $bookings->sum('total_amount');
        $outstanding = (float) $bookings->sum(
            fn (object $booking): float => max(0, (float) $booking->total_amount - (float) $booking->amount_paid),
        );

        $monthly = DB::table('booking_payments')
            ->select('paid_at', 'amount')
            ->whereYear('paid_at', $year)
            ->get()
            ->groupBy(fn (object $row): int => (int) \Illuminate\Support\Carbon::parse($row->paid_at)->format('n'))
            ->map(fn ($payments): float => (float) $payments->sum('amount'));

        $months = collect(range(1, 12))->map(fn (int $month): array => [
            'label' => now()->setMonth($month)->format('M'),
            'amount' => (float) ($monthly[$month] ?? 0),
        ])->all();

        $upcoming = DB::table('bookings')
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->limit(8)
            ->get();

        return compact('totalReceived', 'yearReceived', 'bookedValue', 'outstanding', 'months', 'upcoming', 'year');
    }
}
