<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Schema::hasTable('products') ? DB::table('products')->count() : 0;
        $lowStockCount = (Schema::hasTable('products') && Schema::hasColumn('products', 'stock'))
            ? DB::table('products')->where('stock', '<=', 5)->count()
            : 0;

        $today = Carbon::today();
        $expiringBatches = 0;
        $expiringList = collect();

        $batchStats = [
            'aman' => 0,
            'warning' => 0,
            'kritis' => 0,
            'expired' => 0,
            'total' => 0,
        ];

        if (Schema::hasTable('batches')) {
            $batches = DB::table('batches')
                ->leftJoin('products', 'batches.product_id', '=', 'products.id')
                ->select(
                    'batches.id',
                    'batches.batch_code',
                    'batches.expired_at',
                    'batches.qty',
                    DB::raw('COALESCE(products.name, "Produk Skincare") as product_name')
                )
                ->orderBy('batches.expired_at')
                ->get();

            foreach ($batches as $batch) {
                $exp = Carbon::parse($batch->expired_at)->startOfDay();
                $daysLeft = $today->diffInDays($exp, false);

                if ($daysLeft < 0) {
                    $status = 'EXPIRED';
                    $label = 'Lewat ' . abs($daysLeft) . ' hari';
                    $batchStats['expired']++;
                    $expiringBatches++;
                } elseif ($daysLeft <= 30) {
                    $status = 'KRITIS';
                    $label = $daysLeft . ' hari lagi';
                    $batchStats['kritis']++;
                    $expiringBatches++;
                } elseif ($daysLeft <= 90) {
                    $status = 'WARNING';
                    $label = $daysLeft . ' hari lagi';
                    $batchStats['warning']++;
                } else {
                    $status = 'AMAN';
                    $label = $daysLeft . ' hari lagi';
                    $batchStats['aman']++;
                }

                $batchStats['total']++;

                if (in_array($status, ['EXPIRED', 'KRITIS', 'WARNING'])) {
                    $expiringList->push((object) [
                        'id' => $batch->id,
                        'product_name' => $batch->product_name,
                        'batch_code' => $batch->batch_code ?? '-',
                        'expired_label' => $exp->format('d M Y'),
                        'days_label' => $label,
                        'qty' => $batch->qty ?? 0,
                        'status' => $status,
                    ]);
                }
            }
        }

        $todaySales = 0;
        $recentTransactions = collect();

        if (Schema::hasTable('transactions')) {
            $amountCol = Schema::hasColumn('transactions', 'total')
                ? 'total'
                : (Schema::hasColumn('transactions', 'total_amount') ? 'total_amount' : null);

            if ($amountCol) {
                $todaySales = (int) DB::table('transactions')
                    ->whereDate('created_at', $today)
                    ->sum($amountCol);
            }

            $recentTransactions = DB::table('transactions')
                ->orderByDesc('id')
                ->limit(5)
                ->get();
        }

        return view('dashboard', compact(
            'totalProducts',
            'lowStockCount',
            'expiringBatches',
            'todaySales',
            'expiringList',
            'batchStats',
            'recentTransactions'
        ));
    }
}