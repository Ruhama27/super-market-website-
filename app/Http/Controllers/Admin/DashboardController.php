<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard overview with inventory and message metrics.
     */
    public function index(): View
    {
        $stats = [
            'total_products' => Product::query()->count(),
            'active_products' => Product::query()->active()->count(),
            'low_stock' => Product::query()->where('stock', '>', 0)->where('stock', '<=', 5)->count(),
            'out_of_stock' => Product::query()->where('stock', '<=', 0)->count(),
            'categories' => Category::query()->count(),
            'unread_messages' => ContactMessage::query()->unread()->count(),
        ];

        $recentProducts = Product::query()
            ->with('category')
            ->latest('updated_at')
            ->take(6)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->orderBy('name')
            ->take(6)
            ->get();

        $recentMessages = ContactMessage::query()
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentProducts' => $recentProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentMessages' => $recentMessages,
        ]);
    }
}
