<?php

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

function glowSeed(Request $request): void
{
    $request->session()->put('glow_catalog', [
        [
            'sku' => 'SK-001', 'type' => 'skincare', 'name' => 'Facial Wash Gentle 100ml',
            'meta' => 'GlowLab • Skincare', 'price' => 65000, 'pulled' => false,
            'batches' => [
                ['id' => 11, 'code' => 'FW-2508', 'qty' => 23, 'exp' => '2027-08-15'],
                ['id' => 12, 'code' => 'FW-2601', 'qty' => 12, 'exp' => '2027-11-30'],
            ],
        ],
        [
            'sku' => 'SK-002', 'type' => 'skincare', 'name' => 'Retinol Youth Serum 30ml',
            'meta' => 'DermaGlow • Skincare', 'price' => 145000, 'pulled' => false,
            'batches' => [
                ['id' => 21, 'code' => 'RT-2510', 'qty' => 5, 'exp' => Carbon::today()->subDays(13)->toDateString()],
                ['id' => 22, 'code' => 'RT-2601', 'qty' => 6, 'exp' => Carbon::today()->addDays(20)->toDateString()],
                ['id' => 23, 'code' => 'RT-2609', 'qty' => 14, 'exp' => '2027-09-20'],
            ],
        ],
        [
            'sku' => 'SK-003', 'type' => 'skincare', 'name' => 'Centella Soothing Toner',
            'meta' => 'GlowLab • Skincare', 'price' => 95000, 'pulled' => false,
            'batches' => [
                ['id' => 31, 'code' => 'CT-2602', 'qty' => 9, 'exp' => Carbon::today()->addDays(59)->toDateString()],
            ],
        ],
        [
            'sku' => 'SK-004', 'type' => 'skincare', 'name' => 'Sunscreen SPF50+ PA++++',
            'meta' => 'PureSkin • Skincare', 'price' => 89000, 'pulled' => false,
            'batches' => [
                ['id' => 41, 'code' => 'SS-2601', 'qty' => 6, 'exp' => Carbon::today()->addDays(13)->toDateString()],
                ['id' => 42, 'code' => 'SS-2606', 'qty' => 18, 'exp' => '2027-06-30'],
            ],
        ],
        [
            'sku' => 'SK-005', 'type' => 'skincare', 'name' => 'Ceramide Barrier Cream 50ml',
            'meta' => 'DermaGlow • Skincare', 'price' => 135000, 'pulled' => false,
            'batches' => [
                ['id' => 51, 'code' => 'BC-2603', 'qty' => 4, 'exp' => '2027-03-05'],
            ],
        ],
        ['sku' => 'SRV-01', 'type' => 'layanan', 'name' => 'Facial Acne Treatment', 'meta' => 'Layanan Klinik • 60 menit', 'duration' => '60 mnt', 'price' => 185000, 'pulled' => false, 'batches' => []],
        ['sku' => 'SRV-02', 'type' => 'layanan', 'name' => 'Brightening Glow Facial', 'meta' => 'Layanan Klinik • 75 menit', 'duration' => '75 mnt', 'price' => 250000, 'pulled' => false, 'batches' => []],
        ['sku' => 'SRV-03', 'type' => 'layanan', 'name' => 'Chemical Peeling Gentle', 'meta' => 'Layanan Klinik • 45 menit', 'duration' => '45 mnt', 'price' => 220000, 'pulled' => false, 'batches' => []],
        ['sku' => 'SRV-04', 'type' => 'layanan', 'name' => 'Hydra Booster Therapy', 'meta' => 'Layanan Klinik • 60 menit', 'duration' => '60 mnt', 'price' => 275000, 'pulled' => false, 'batches' => []],
    ]);

    if (! $request->session()->has('glow_transactions')) {
        $request->session()->put('glow_transactions', [
            ['inv' => 'INV-20261222-4T6S', 'date' => '2026-12-22 20:40', 'customer' => 'Selga', 'cashier' => 'Selga', 'method' => 'QRIS', 'subtotal' => 154000, 'discount' => 0, 'paid' => 154000, 'change' => 0, 'total' => 154000, 'time' => '20:40', 'items' => [['name' => 'Facial Glow & Detox', 'batch_info' => null, 'qty' => 1, 'price' => 154000]]],
            ['inv' => 'INV-20261222-A1B2', 'date' => '2026-12-22 14:15', 'customer' => 'Nadia Putri', 'cashier' => 'Awa', 'method' => 'QRIS', 'subtotal' => 320000, 'discount' => 0, 'paid' => 320000, 'change' => 0, 'total' => 320000, 'time' => '14:15', 'items' => [['name' => 'Mikrodermabrasi + PDT', 'batch_info' => null, 'qty' => 1, 'price' => 320000]]],
            ['inv' => 'INV-20261221-K9M4', 'date' => '2026-12-21 16:40', 'customer' => 'Siti Rahma', 'cashier' => 'Selga', 'method' => 'Transfer', 'subtotal' => 250000, 'discount' => 0, 'paid' => 250000, 'change' => 0, 'total' => 250000, 'time' => '16:40', 'items' => [['name' => 'Hydra Booster Therapy', 'batch_info' => null, 'qty' => 1, 'price' => 250000]]],
        ]);
    }
}

function glowInit(Request $request): array
{
    if (! $request->session()->has('glow_catalog')) {
        glowSeed($request);
    }

    return [
        $request->session()->get('glow_catalog', []),
        $request->session()->get('glow_transactions', []),
    ];
}

function glowBatchStatus(string $exp, Carbon $today): array
{
    $days = $today->diffInDays(Carbon::parse($exp)->startOfDay(), false);
    if ($days < 0) {
        return ['EXPIRED', 'Lewat ' . abs($days) . ' hari', 'expired'];
    }
    if ($days <= 30) {
        return ['KRITIS', $days . ' hari lagi', 'kritis'];
    }
    if ($days <= 90) {
        return ['WARNING', $days . ' hari lagi', 'warning'];
    }
    return ['AMAN', $days . ' hari lagi', 'aman'];
}

Route::get('/login', fn () => view('login'))->name('login');

Route::post('/login', function (Request $request) {
    $role = in_array($request->input('role'), ['admin', 'kasir'], true) ? $request->input('role') : 'admin';
    $request->session()->put([
        'demo_logged_in' => true,
        'demo_role' => $role,
        'demo_email' => $request->input('email', $role === 'kasir' ? 'kasir@skincareglow.id' : 'admin@skincareglow.id'),
    ]);

    return $role === 'kasir' ? redirect()->route('pos.index') : redirect()->route('dashboard');
})->name('login.submit');

Route::post('/logout', function (Request $request) {
    $request->session()->forget(['demo_logged_in', 'demo_role', 'demo_email']);
    return redirect()->route('login');
})->name('logout');

Route::get('/', function (Request $request) {
    [$catalog, $transactions] = glowInit($request);
    $today = Carbon::today();
    $stats = ['aman' => 0, 'warning' => 0, 'kritis' => 0, 'expired' => 0, 'total' => 0];
    $expiringList = collect();

    foreach ($catalog as $item) {
        if ($item['type'] !== 'skincare' || $item['pulled']) {
            continue;
        }
        foreach ($item['batches'] as $b) {
            [$status, $label, $key] = glowBatchStatus($b['exp'], $today);
            $stats[$key]++;
            $stats['total']++;

            if ($status !== 'AMAN') {
                $expiringList->push((object) [
                    'sku' => $item['sku'],
                    'product_name' => $item['name'],
                    'batch_code' => $b['code'],
                    'expired_label' => Carbon::parse($b['exp'])->format('d M Y'),
                    'days_label' => $label,
                    'qty' => $b['qty'],
                    'status' => $status,
                ]);
            }
        }
    }

    $skincareCount = count(array_filter($catalog, fn ($i) => $i['type'] === 'skincare'));
    $serviceCount = count(array_filter($catalog, fn ($i) => $i['type'] === 'layanan'));
    $lowStockCount = count(array_filter($catalog, fn ($i) => $i['type'] === 'skincare' && ! $i['pulled'] && array_sum(array_column($i['batches'], 'qty')) <= 10));
    $expiringBatches = $stats['expired'] + $stats['kritis'];
    $todaySales = array_sum(array_column($transactions, 'total'));
    $recentTransactions = collect(array_slice($transactions, 0, 5))->map(fn ($t) => (object) [
        'invoice_number' => $t['inv'],
        'payment_method' => $t['method'] . ' • ' . $t['customer'],
        'total' => $t['total'],
    ]);

    return view('dashboard', [
        'totalProducts' => $skincareCount,
        'serviceCount' => $serviceCount,
        'lowStockCount' => $lowStockCount,
        'expiringBatches' => $expiringBatches,
        'todaySales' => $todaySales,
        'expiringList' => $expiringList->sortBy('status')->values(),
        'batchStats' => $stats,
        'recentTransactions' => $recentTransactions,
    ]);
})->name('dashboard');

Route::get('/products', function (Request $request) {
    [$catalog] = glowInit($request);
    $today = Carbon::today();
    $q = strtolower(trim((string) $request->query('q', '')));
    $type = (string) $request->query('type', 'all');
    $statusFilter = (string) $request->query('status', 'all');

    $alerts = [];
    $rows = [];

    foreach ($catalog as $item) {
        $itemBatches = [];
        $worstKey = 'aman';
        $worstLabel = 'Aman';
        $totalQty = 0;

        if ($item['type'] === 'skincare') {
            $order = ['expired' => 4, 'kritis' => 3, 'warning' => 2, 'aman' => 1];
            $worstScore = 0;

            foreach ($item['batches'] as $b) {
                [$st, $lbl, $key] = glowBatchStatus($b['exp'], $today);
                $totalQty += $b['qty'];
                $itemBatches[] = $b + ['status' => $st, 'days_label' => $lbl, 'key' => $key];

                if (! $item['pulled'] && $st !== 'AMAN') {
                    $alerts[] = [
                        'sku' => $item['sku'],
                        'product' => $item['name'],
                        'batch' => $b['code'],
                        'exp' => Carbon::parse($b['exp'])->format('d M Y'),
                        'days_label' => $lbl,
                        'qty' => $b['qty'],
                        'status' => $st,
                        'key' => $key,
                    ];
                }

                if ($order[$key] > $worstScore) {
                    $worstScore = $order[$key];
                    $worstKey = $key;
                    $worstLabel = $item['pulled'] ? 'Ditarik' : ($st === 'EXPIRED' ? 'EXPIRED' : ucfirst($key));
                }
            }
        } else {
            $worstKey = 'layanan';
            $worstLabel = 'Tersedia';
        }

        if ($type !== 'all' && $item['type'] !== $type) {
            continue;
        }
        if ($statusFilter !== 'all' && $worstKey !== $statusFilter) {
            continue;
        }
        if ($q !== '') {
            $hay = strtolower($item['sku'] . ' ' . $item['name'] . ' ' . $item['meta'] . ' ' . implode(' ', array_column($item['batches'], 'code')));
            if (! str_contains($hay, $q)) {
                continue;
            }
        }

        $rows[] = $item + [
            'batch_items' => $itemBatches,
            'total_qty' => $totalQty,
            'worst_key' => $worstKey,
            'worst_label' => $worstLabel,
        ];
    }

    usort($alerts, fn ($a, $b) => ['expired' => 0, 'kritis' => 1, 'warning' => 2][$a['key']] <=> ['expired' => 0, 'kritis' => 1, 'warning' => 2][$b['key']]);

    return view('products', [
        'rows' => $rows,
        'alerts' => $alerts,
        'allSkincare' => array_values(array_filter($catalog, fn ($i) => $i['type'] === 'skincare')),
        'q' => $request->query('q', ''),
        'type' => $type,
        'statusFilter' => $statusFilter,
    ]);
})->name('products.index');

Route::post('/products/reset', function (Request $request) {
    $request->session()->forget(['glow_catalog', 'glow_cart']);
    glowSeed($request);
    return back()->with('ok', 'Data demo stok & batch berhasil direset.');
})->name('products.reset');

Route::post('/products/batch', function (Request $request) {
    [$catalog] = glowInit($request);
    $data = $request->validate([
        'sku' => 'required|string',
        'code' => 'required|string|max:40',
        'exp' => 'required|date',
        'qty' => 'required|integer|min:1',
    ]);

    foreach ($catalog as &$item) {
        if ($item['sku'] === $data['sku']) {
            $item['batches'][] = [
                'id' => (int) (microtime(true) * 1000),
                'code' => strtoupper($data['code']),
                'qty' => $data['qty'],
                'exp' => $data['exp'],
            ];
            $item['pulled'] = false;
        }
    }

    $request->session()->put('glow_catalog', $catalog);
    return back()->with('ok', 'Batch baru ditambahkan ke ' . $data['sku'] . '.');
})->name('products.store');

Route::post('/products/{sku}/pull', function (Request $request, string $sku) {
    [$catalog] = glowInit($request);
    foreach ($catalog as &$item) {
        if ($item['sku'] === $sku) {
            $item['pulled'] = true;
        }
    }
    $request->session()->put('glow_catalog', $catalog);
    return back()->with('ok', 'Stok ' . $sku . ' ditarik dari rak.');
})->name('products.pull');

Route::post('/products/pull-expired', function (Request $request) {
    [$catalog] = glowInit($request);
    $today = Carbon::today();
    foreach ($catalog as &$item) {
        if ($item['type'] !== 'skincare') {
            continue;
        }
        $hasExpired = collect($item['batches'])->contains(fn ($b) => Carbon::parse($b['exp'])->lt($today));
        if ($hasExpired) {
            $item['pulled'] = true;
        }
    }
    $request->session()->put('glow_catalog', $catalog);
    return back()->with('ok', 'Semua batch expired ditarik dari rak.');
})->name('products.pullExpired');

Route::get('/pos', function (Request $request) {
    [$catalog] = glowInit($request);
    $today = Carbon::today();
    $batches = [];
    $treatments = [];

    foreach ($catalog as $item) {
        if ($item['type'] === 'layanan') {
            $treatments[] = $item;
            continue;
        }
        if ($item['pulled']) {
            continue;
        }
        foreach ($item['batches'] as $b) {
            if ($b['qty'] > 0 && Carbon::parse($b['exp'])->gte($today)) {
                $batches[] = [
                    'id' => $b['id'],
                    'sku' => $item['sku'],
                    'product' => $item['name'],
                    'batch' => $b['code'],
                    'exp' => $b['exp'],
                    'qty' => $b['qty'],
                    'price' => $item['price'],
                ];
            }
        }
    }
    usort($batches, fn ($a, $b) => strcmp($a['exp'], $b['exp']));

    return view('pos', [
        'batches' => $batches,
        'treatments' => $treatments,
        'cart' => $request->session()->get('glow_cart', []),
    ]);
})->name('pos.index');

Route::post('/pos/cashier', function (Request $request) {
    $cashier = in_array($request->input('cashier'), ['Selga', 'Awa'], true)
        ? $request->input('cashier')
        : 'Selga';
    $request->session()->put('active_cashier', $cashier);

    return response()->json(['ok' => true, 'cashier' => $cashier]);
})->name('pos.cashier');

Route::post('/pos/add', function (Request $request) {
    $key = (string) $request->input('key');
    $name = (string) $request->input('name');
    $price = max(0, (int) $request->input('price'));
    $cart = $request->session()->get('glow_cart', []);

    if (isset($cart[$key])) {
        $cart[$key]['qty']++;
    } else {
        $cart[$key] = ['key' => $key, 'name' => $name, 'price' => $price, 'qty' => 1];
    }
    $request->session()->put('glow_cart', $cart);
    return $request->boolean('go_pos') ? redirect()->route('pos.index') : back();
})->name('pos.add');

Route::post('/pos/qty', function (Request $request) {
    $key = (string) $request->input('key');
    $delta = (int) $request->input('delta', 0);
    $cart = $request->session()->get('glow_cart', []);

    if (isset($cart[$key])) {
        $cart[$key]['qty'] += $delta;
        if ($cart[$key]['qty'] <= 0) {
            unset($cart[$key]);
        }
    }
    $request->session()->put('glow_cart', $cart);
    return back();
})->name('pos.qty');

Route::post('/pos/clear', function (Request $request) {
    $request->session()->forget('glow_cart');
    return back();
})->name('pos.clear');

Route::post('/pos/checkout', function (Request $request) {
    [$catalog, $transactions] = glowInit($request);
    $cart = $request->session()->get('glow_cart', []);
    if (empty($cart)) {
        return back()->with('ok', 'Keranjang masih kosong.');
    }

    $subtotal = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $cart));
    $discount = max(0, (int) $request->input('discount', 0));
    $total = max(0, $subtotal - $discount);
    $method = (string) $request->input('method', 'QRIS');
    $paid = $method === 'Tunai' ? max($total, (int) $request->input('paid', $total)) : $total;
    $change = max(0, $paid - $total);
    $cashier = $request->session()->get('active_cashier', 'Selga');

    $items = [];
    foreach ($cart as $item) {
        $batchInfo = null;
        if (str_starts_with($item['key'], 'batch-')) {
            $batchId = (int) str_replace('batch-', '', $item['key']);
            foreach ($catalog as &$prod) {
                foreach ($prod['batches'] as &$b) {
                    if ($b['id'] === $batchId) {
                        $b['qty'] = max(0, $b['qty'] - $item['qty']);
                        $batchInfo = 'Batch: ' . $b['code'] . ' (Exp: ' . Carbon::parse($b['exp'])->format('d M Y') . ')';
                    }
                }
            }
        }
        $items[] = [
            'name' => $item['name'],
            'batch_info' => $batchInfo,
            'qty' => $item['qty'],
            'price' => $item['price'],
        ];
    }

    $inv = 'INV-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
    array_unshift($transactions, [
        'inv' => $inv,
        'date' => now()->format('Y-m-d H:i'),
        'time' => now()->format('H:i'),
        'customer' => (string) $request->input('customer', 'Walk-in'),
        'cashier' => $cashier,
        'method' => $method,
        'subtotal' => $subtotal,
        'discount' => $discount,
        'paid' => $paid,
        'change' => $change,
        'total' => $total,
        'items' => $items,
    ]);

    $request->session()->put('glow_catalog', $catalog);
    $request->session()->put('glow_transactions', $transactions);
    $request->session()->forget('glow_cart');

    return redirect()->route('transactions.index', ['print' => $inv]);
})->name('pos.checkout');

Route::get('/transactions', function (Request $request) {
    [, $transactions] = glowInit($request);

    $q = trim((string) $request->query('q', ''));
    $method = (string) $request->query('method', 'Semua Metode');
    $printInv = (string) $request->query('print', '');

    $filtered = array_values(array_filter($transactions, function ($t) use ($q, $method) {
        $okMethod = ($method === '' || $method === 'Semua Metode') || (($t['method'] ?? '') === $method);
        $hay = strtolower(($t['inv'] ?? '') . ' ' . ($t['customer'] ?? '') . ' ' . ($t['cashier'] ?? ''));
        $okQ = ($q === '') || str_contains($hay, strtolower($q));
        return $okMethod && $okQ;
    }));

    $receipt = collect($transactions)->firstWhere('inv', $printInv);
    $totalOmzet = array_sum(array_map(fn ($t) => (int) ($t['total'] ?? 0), $filtered));

    return view('transactions', [
        'transactions' => $filtered,
        'receipt' => $receipt,
        'totalOmzet' => $totalOmzet,
        'q' => $q,
        'method' => $method,
    ]);
})->name('transactions.index');

Route::get('/settings', function (Request $request) {
    $settings = $request->session()->get('glow_settings', [
        'clinic_name' => 'SKINCARE GLOW',
        'clinic_sub' => 'Klinik Kecantikan & Skincare POS',
        'phone' => '0812-3456-7890',
        'address' => 'Jl. Majapahit No. 605, Semarang',
        'footer' => 'Terima kasih sudah glowing bareng Skincare Glow.',
        'tax_pct' => 0,
        'max_discount' => 25000,
        'warn_days' => 90,
        'crit_days' => 30,
        'block_expired' => true,
        'methods' => ['QRIS', 'Tunai', 'Transfer'],
    ]);

    return view('settings', ['settings' => $settings]);
})->name('settings.index');

Route::post('/settings', function (Request $request) {
    $data = $request->validate([
        'clinic_name' => 'required|string|max:80',
        'clinic_sub' => 'required|string|max:120',
        'phone' => 'required|string|max:40',
        'address' => 'required|string|max:160',
        'footer' => 'required|string|max:200',
        'tax_pct' => 'required|integer|min:0|max:50',
        'max_discount' => 'required|integer|min:0|max:10000000',
        'warn_days' => 'required|integer|min:1|max:365',
        'crit_days' => 'required|integer|min:1|max:180',
    ]);

    $methods = array_values(array_intersect(
        (array) $request->input('methods', ['QRIS', 'Tunai', 'Transfer']),
        ['QRIS', 'Tunai', 'Transfer']
    ));
    if (empty($methods)) {
        $methods = ['QRIS'];
    }

    $request->session()->put('glow_settings', [
        'clinic_name' => $data['clinic_name'],
        'clinic_sub' => $data['clinic_sub'],
        'phone' => $data['phone'],
        'address' => $data['address'],
        'footer' => $data['footer'],
        'tax_pct' => $data['tax_pct'],
        'max_discount' => $data['max_discount'],
        'warn_days' => $data['warn_days'],
        'crit_days' => $data['crit_days'],
        'block_expired' => $request->boolean('block_expired'),
        'methods' => $methods,
    ]);

    return back()->with('ok', 'Pengaturan klinik tersimpan.');
})->name('settings.save');

Route::post('/transactions/reset', function (Request $request) {
    $request->session()->put('glow_transactions', []);
    return back()->with('ok', 'Riwayat transaksi berhasil dikosongkan.');
})->name('transactions.reset');
Route::view('/movements', 'movements.index')->name('movements.index');