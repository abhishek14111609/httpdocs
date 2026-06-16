<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $startOfMonth = now()->startOfMonth();
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth = now()->subMonth()->endOfMonth();

        $salesThisMonth = Order::where('status', '!=', 'canceled')->where('created_at', '>=', $startOfMonth)->sum('total');
        $salesLastMonth = Order::where('status', '!=', 'canceled')->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('total');
        $salesGrowth = $salesLastMonth > 0 ? round((($salesThisMonth - $salesLastMonth) / $salesLastMonth) * 100, 1) : null;

        $ordersThisMonth = Order::where('created_at', '>=', $startOfMonth)->count();
        $ordersLastMonth = Order::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $ordersGrowth = $ordersLastMonth > 0 ? round((($ordersThisMonth - $ordersLastMonth) / $ordersLastMonth) * 100, 1) : null;

        $customersThisMonth = User::where('is_admin', false)->where('created_at', '>=', $startOfMonth)->count();
        $customersLastMonth = User::where('is_admin', false)->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $customersGrowth = $customersLastMonth > 0 ? round((($customersThisMonth - $customersLastMonth) / $customersLastMonth) * 100, 1) : null;

        $deliveredOrders = Order::where('status', 'delivered')->where('created_at', '>=', $startOfMonth)->count();
        $fulfillmentRate = $ordersThisMonth > 0 ? round(($deliveredOrders / $ordersThisMonth) * 100) : 0;

        $lowStockCount = Product::where('stock', '<=', 5)->where('stock', '>', 0)->count();
        $outOfStockCount = Product::where('stock', 0)->count();

        $metrics = [
            'total_sales'       => Order::where('status', '!=', 'canceled')->sum('total'),
            'total_orders'      => Order::count(),
            'total_products'    => Product::count(),
            'total_customers'   => User::where('is_admin', false)->count(),
            'sales_growth'      => $salesGrowth,
            'orders_growth'     => $ordersGrowth,
            'customers_growth'  => $customersGrowth,
            'fulfillment_rate'  => $fulfillmentRate,
            'low_stock_count'   => $lowStockCount,
            'out_of_stock_count'=> $outOfStockCount,
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('metrics', 'recentOrders'));
    }
}
