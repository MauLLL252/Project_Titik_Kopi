<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Set locale for date translation if needed
        Carbon::setLocale('id');

        $selectedMonth = $request->query('month', Carbon::today()->format('Y-m'));
        $selectedDate = Carbon::parse($selectedMonth . '-01');
        $startOfMonth = $selectedDate->copy()->startOfMonth();
        $endOfMonth = $selectedDate->copy()->endOfMonth();

        $startOfLastMonth = $selectedDate->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $selectedDate->copy()->subMonth()->endOfMonth();

        // 1. Summary Cards
        $totalRevenueThisMonth = Order::where('status', 'SELESAI')->whereBetween('created_at', [$startOfMonth->startOfDay(), $endOfMonth->endOfDay()])->sum('total_amount');
        $totalOrdersThisMonth = Order::where('status', 'SELESAI')->whereBetween('created_at', [$startOfMonth->startOfDay(), $endOfMonth->endOfDay()])->count();
        $avgTransactionThisMonth = $totalOrdersThisMonth > 0 ? $totalRevenueThisMonth / $totalOrdersThisMonth : 0;

        $totalRevenueLastMonth = Order::where('status', 'SELESAI')->whereBetween('created_at', [$startOfLastMonth->startOfDay(), $endOfLastMonth->endOfDay()])->sum('total_amount');
        $totalOrdersLastMonth = Order::where('status', 'SELESAI')->whereBetween('created_at', [$startOfLastMonth->startOfDay(), $endOfLastMonth->endOfDay()])->count();

        $revenueChange = $totalRevenueLastMonth > 0 
            ? (($totalRevenueThisMonth - $totalRevenueLastMonth) / $totalRevenueLastMonth) * 100 
            : ($totalRevenueThisMonth > 0 ? 100 : 0);
            
        $ordersChange = $totalOrdersThisMonth - $totalOrdersLastMonth;

        // 2. Chart Data (Monthly)
        $chartLabels = [];
        $chartData = [];
        $daysInMonth = $selectedDate->daysInMonth;
        
        $monthlySales = Order::where('status', 'SELESAI')
            ->whereBetween('created_at', [$startOfMonth->startOfDay(), $endOfMonth->endOfDay()])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('date')
            ->pluck('total', 'date');

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dateStr = $startOfMonth->copy()->addDays($i - 1)->toDateString();
            $chartLabels[] = $i;
            $chartData[] = $monthlySales->get($dateStr, 0);
        }

        $prevMonth = $selectedDate->copy()->subMonth()->format('Y-m');
        $nextMonth = $selectedDate->copy()->addMonth()->format('Y-m');
        $currentMonthName = $selectedDate->translatedFormat('F Y');

        // 3. Category Proportion (Monthly)
        $categorySales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->where('orders.status', 'SELESAI')
            ->whereBetween('orders.created_at', [$startOfMonth->startOfDay(), $endOfMonth->endOfDay()])
            ->select('categories.name', DB::raw('SUM(order_items.subtotal) as total_sales'))
            ->groupBy('categories.id', 'categories.name')
            ->get();

        $categoryProportions = [];
        $colors = ['bg-primary', 'bg-secondary', 'bg-outline-variant', 'bg-error', 'bg-secondary-container']; // fallback colors
        $idx = 0;
        foreach ($categorySales as $cat) {
            $percentage = $totalRevenueThisMonth > 0 ? round(($cat->total_sales / $totalRevenueThisMonth) * 100) : 0;
            $categoryProportions[] = [
                'name' => $cat->name,
                'total_sales' => $cat->total_sales,
                'percentage' => $percentage,
                'color' => $colors[$idx % count($colors)]
            ];
            $idx++;
        }

        // 4. Top Selling Items (Monthly)
        $topItemsAll = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->leftJoin('categories', 'menus.category_id', '=', 'categories.id')
            ->where('orders.status', 'SELESAI')
            ->whereBetween('orders.created_at', [$startOfMonth->startOfDay(), $endOfMonth->endOfDay()])
            ->select(
                'menus.name',
                'menus.image_path',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('menus.id', 'menus.name', 'menus.image_path', 'categories.name')
            ->orderByDesc('total_quantity')
            ->get();

        $topItems = $topItemsAll->take(3);

        return view('reports.index', compact(
            'totalRevenueThisMonth', 
            'totalOrdersThisMonth', 
            'avgTransactionThisMonth',
            'revenueChange',
            'ordersChange',
            'chartLabels',
            'chartData',
            'categoryProportions',
            'topItems',
            'topItemsAll',
            'selectedMonth',
            'prevMonth',
            'nextMonth',
            'currentMonthName'
        ));
    }

    public function export(Request $request)
    {
        $month = $request->query('month', Carbon::today()->format('Y-m'));
        $filename = 'Laporan_Penjualan_' . $month . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MonthlyReportExport($month), $filename);
    }
}
