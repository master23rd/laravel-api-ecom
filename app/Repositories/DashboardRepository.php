<?php

namespace App\Repositories;

use App\Interfaces\DashboardRepositoryInterface;
use App\Models\Buyer;
use App\Models\Product;
use App\Models\Store;
use App\Models\Transaction;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function getDashboardData()
    {
        if (auth()->user()->hasRole('buyer')) {
            return $this->buyerDashboard();
        }

        if (auth()->user()->hasRole('admin')) {
            return $this->adminDashboard();
        }

        if (auth()->user()->hasRole('store')) {
            return $this->storeDashboard();
        }
    }

    private function buyerDashboard()
    {
        $totalExpenses = Transaction::where('buyer_id', auth()->user()->buyer->id)->sum('grand_total');
        $totalProducts = Transaction::where('buyer_id', auth()->user()->buyer->id)
            ->with('transactionDetails')
            ->get()
            ->pluck('transactionDetails')
            ->flatten()
            ->count();

        $totalTransactions = Transaction::where('buyer_id', auth()->user()->buyer->id)->count();

        return [
            'total_expenses' => (float) (string) $totalExpenses,
            'total_products' => $totalProducts,
            'total_transactions' => $totalTransactions,
        ];
    }

    private function adminDashboard()
    {
        $totalRevenue = Transaction::sum('grand_total');
        $totalStores = Store::count();
        $totalBuyers = Buyer::count();
        $totalProducts = Product::count();
        $totalTransactions = Transaction::count();

        return [
            'total_revenue' => (float) (string) $totalRevenue,
            'total_stores' => $totalStores,
            'total_buyers' => $totalBuyers,
            'total_products' => $totalProducts,
            'total_transactions' => $totalTransactions,
        ];
    }

    private function storeDashboard()
    {
        $totalRevenue = Transaction::where('store_id', auth()->user()->store->id)->sum('grand_total');
        $totalProducts = Product::where('store_id', auth()->user()->store->id)->count();
        $totalBuyers = Transaction::where('store_id', auth()->user()->store->id)
            ->with('buyer')
            ->get()
            ->pluck('buyer')
            ->unique()
            ->count();
        $totalTransactions = Transaction::where('store_id', auth()->user()->store->id)->count();

        return [
            'total_revenue' => (float) (string) $totalRevenue,
            'total_products' => $totalProducts,
            'total_buyers' => $totalBuyers,
            'total_transactions' => $totalTransactions,
        ];
    }
}
