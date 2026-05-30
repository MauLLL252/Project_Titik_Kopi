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
        
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // 1. Summary Cards
        $totalRevenueToday = Order::where('status', 'SELESAI')->whereDate('created_at', $today)->sum('total_amount');
        $totalOrdersToday = Order::where('status', 'SELESAI')->whereDate('created_at', $today)->count();
        $avgTransactionToday = $totalOrdersToday > 0 ? $totalRevenueToday / $totalOrdersToday : 0;

        $totalRevenueYesterday = Order::where('status', 'SELESAI')->whereDate('created_at', $yesterday)->sum('total_amount');
        $totalOrdersYesterday = Order::where('status', 'SELESAI')->whereDate('created_at', $yesterday)->count();
        $avgTransactionYesterday = $totalOrdersYesterday > 0 ? $totalRevenueYesterday / $totalOrdersYesterday : 0;

        $revenueChange = $totalRevenueYesterday > 0 
            ? (($totalRevenueToday - $totalRevenueYesterday) / $totalRevenueYesterday) * 100 
            : ($totalRevenueToday > 0 ? 100 : 0);
            
        $ordersChange = $totalOrdersToday - $totalOrdersYesterday;

        // 2. Chart Data (7 Days)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('D'); // Sen, Sel, dll
            $chartData[] = Order::where('status', 'SELESAI')->whereDate('created_at', $date)->sum('total_amount');
        }

        // 3. Category Proportion (Today)
        $categorySales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->where('orders.status', 'SELESAI')
            ->whereDate('orders.created_at', $today)
            ->select('categories.name', DB::raw('SUM(order_items.subtotal) as total_sales'))
            ->groupBy('categories.id', 'categories.name')
            ->get();

        $categoryProportions = [];
        $colors = ['bg-primary', 'bg-secondary', 'bg-outline-variant', 'bg-error', 'bg-secondary-container']; // fallback colors
        $idx = 0;
        foreach ($categorySales as $cat) {
            $percentage = $totalRevenueToday > 0 ? round(($cat->total_sales / $totalRevenueToday) * 100) : 0;
            $categoryProportions[] = [
                'name' => $cat->name,
                'total_sales' => $cat->total_sales,
                'percentage' => $percentage,
                'color' => $colors[$idx % count($colors)]
            ];
            $idx++;
        }

        // 4. Top Selling Items (Today)
        $topItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->leftJoin('categories', 'menus.category_id', '=', 'categories.id')
            ->where('orders.status', 'SELESAI')
            ->whereDate('orders.created_at', $today)
            ->select(
                'menus.name',
                'menus.image_path',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('menus.id', 'menus.name', 'menus.image_path', 'categories.name')
            ->orderByDesc('total_quantity')
            ->limit(3)
            ->get();

        return view('reports.index', compact(
            'totalRevenueToday', 
            'totalOrdersToday', 
            'avgTransactionToday',
            'revenueChange',
            'ordersChange',
            'chartLabels',
            'chartData',
            'categoryProportions',
            'topItems',
            'today'
        ));
    }

    public function export(Request $request)
    {
        $date = $request->query('date', Carbon::today()->toDateString());
        $filename = 'Laporan_Penjualan_' . $date . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\DailyReportExport($date), $filename);
    }
}
