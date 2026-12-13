<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Setting;
use App\Models\StockLog;
use App\Models\User;
use App\Support\CsvExport;
use App\Support\PhotoUpload;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /* ---------- Dashboard ---------- */
    public function index(): View
    {
        $paidStatuses = Order::PAID_STATUSES;

        $stats = $this->dashboardStats();
        $recent = Order::latest()->limit(8)->get();
        $byStatus = Order::selectRaw('transaction_status, COUNT(*) as c')
            ->groupBy('transaction_status')->pluck('c', 'transaction_status');

        // Pesanan yang menunggu tindakan admin (dipakai halaman & export CSV).
        $needsAction = $this->needsActionOrders();

        // Produk terlaris berdasarkan item pesanan lunas
        $topProducts = collect();
        foreach (Order::whereIn('transaction_status', $paidStatuses)->get() as $o) {
            foreach ($o->items ?? [] as $it) {
                $key = $it['name'] ?? '';
                $topProducts[$key] = ($topProducts[$key] ?? 0) + (int) ($it['qty'] ?? 0);
            }
        }
        $topProducts = $topProducts->sortDesc()->take(5);

        $lowStock = Product::whereColumn('stock', '<=', 'low_stock_threshold')->orderBy('stock')->limit(8)->get();

        // Data grafik penjualan 7 hari terakhir
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartData[] = (int) Order::whereIn('transaction_status', $paidStatuses)
                ->whereDate('paid_at', $d)->sum('gross_amount');
        }

        return view('admin.dashboard', compact(
            'stats', 'recent', 'byStatus', 'topProducts', 'lowStock', 'chartLabels', 'chartData', 'needsAction'
        ));
    }

    /** Ringkasan angka dashboard — dipakai halaman & export CSV. */
    private function dashboardStats(): array
    {
        $paidStatuses = Order::PAID_STATUSES;

        return [
            'total'     => Order::count(),
            'paid'      => Order::whereIn('transaction_status', $paidStatuses)->count(),
            'pending'   => Order::where('transaction_status', 'pending')->count(),
            'revenue'   => (int) Order::whereIn('transaction_status', $paidStatuses)->sum('gross_amount'),
            'products'  => Product::count(),
            'low_stock' => Product::whereColumn('stock', '<=', 'low_stock_threshold')->count(),
        ];
    }

    /** Pesanan yang menunggu tindakan admin, urut dari yang paling mendesak. */
    private function needsActionOrders(): Collection
    {
        return Order::whereIn('transaction_status', ['pending', 'settlement', 'processing', 'shipped'])
            ->orderByRaw("CASE transaction_status WHEN 'settlement' THEN 0 WHEN 'processing' THEN 1 WHEN 'shipped' THEN 2 ELSE 3 END")
            ->latest()->limit(8)->get();
    }

    /* ---------- Produk ---------- */
    public function products(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $products = Product::when($q, fn ($s) => $s->where('name', 'like', "%{$q}%"))
            ->orderBy('created_at')->paginate(12)->withQueryString();

        return view('admin.products.index', compact('products', 'q'));
    }

    public function productCreate(): View
    {
        return view('admin.products.form', ['product' => new Product(['is_active' => true])]);
    }

    public function productStore(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('ok', 'Produk ditambahkan.');
    }

    public function productEdit(Product $product): View
    {
        return view('admin.products.form', compact('product'));
    }

    public function productUpdate(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request);
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);

        return redirect()->route('admin.products')->with('ok', 'Produk diperbarui.');
    }

    public function productDestroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products')->with('ok', 'Produk dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        // HEIC (foto iPhone) & foto kebesaran dinormalisasi dulu supaya lolos
        // aturan validasi `image` dan limit upload PHP.
        PhotoUpload::normalizeField($request, 'image');

        return $request->validate([
            'name'       => 'required|string|max:120',
            'category'   => 'nullable|string|max:60',
            'price'      => 'required|integer|min:0|max:1000000000',
            'stock'      => 'nullable|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'  => 'nullable|boolean',
        ], [
            'name.required'  => 'Nama produk wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer'  => 'Harga harus berupa angka.',
            'price.min'      => 'Harga minimal Rp 0.',
            'image.image'    => 'File harus berupa gambar.',
            'image.max'      => 'Ukuran gambar maksimal 2 MB.',
        ]) + ['is_active' => $request->boolean('is_active')];
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $name = 'p-' . now()->format('ymdHis') . '-' . mb_substr((string) \Illuminate\Support\Str::uuid(), 0, 8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/products'), $name);

        return '/images/products/' . $name;
    }

    /* ---------- Pesanan ---------- */
    public function orders(Request $request): View
    {
        $status = (string) $request->get('status', '');
        $q = trim((string) $request->get('q', ''));
        $orders = Order::when($status, fn ($s) => $s->where('transaction_status', $status))
            ->when($q, fn ($s) => $s->where(fn ($w) => $w
                ->where('order_id', 'like', "%{$q}%")
                ->orWhere('customer_name', 'like', "%{$q}%")))
            ->latest()->paginate(15)->withQueryString();
        $stats = [
            'total'   => Order::count(),
            'paid'    => Order::whereIn('transaction_status', Order::PAID_STATUSES)->count(),
            'revenue' => (int) Order::whereIn('transaction_status', Order::PAID_STATUSES)->sum('gross_amount'),
        ];

        return view('admin.orders.index', compact('orders', 'stats', 'status', 'q'));
    }

    public function orderShow(Order $order): View
    {
        return view('admin.orders.show', compact('order'));
    }

    /* ---------- Kategori ---------- */
    public function categories(): View
    {
        $categories = Category::orderBy('name')->get();

        // Hitung produk per kategori lewat kolom teks `category` pada produk.
        // Sengaja TANPA relasi/FK ke tabel kategori: kategori produk dan
        // daftar kategori dikelola terpisah.
        $productCategories = Product::whereNotNull('category')->pluck('category');
        $counts = [];
        foreach ($categories as $c) {
            $counts[$c->id] = $productCategories->filter(
                fn ($cat) => trim((string) $cat) !== '' && mb_stripos((string) $cat, $c->name) !== false
            )->count();
        }

        return view('admin.categories.index', compact('categories', 'counts'));
    }
    public function categoryStore(Request $r): RedirectResponse
    {
        $data = $r->validate(['name'=>'required|string|max:80','description'=>'nullable|string']);
        $data['slug'] = Str::slug($data['name']) ?: Str::random(8);
        Category::create($data);
        return back()->with('ok','Kategori ditambahkan.');
    }
    public function categoryUpdate(Request $r, Category $category): RedirectResponse
    {
        $data = $r->validate(['name'=>'required|string|max:80','description'=>'nullable|string','is_active'=>'nullable|boolean']);
        $data['is_active'] = $r->boolean('is_active');
        $category->update($data);
        return back()->with('ok','Kategori diperbarui.');
    }
    public function categoryDestroy(Category $category): RedirectResponse
    {
        $category->delete();
        return back()->with('ok','Kategori dihapus.');
    }

    /* ---------- Stok ---------- */
    public function stock(Request $r): View
    {
        $q = trim((string)$r->get('q',''));
        $products = Product::when($q, fn($s)=>$s->where('name','like',"%{$q}%"))->orderBy('name')->paginate(20)->withQueryString();
        $logs = StockLog::with('product','user')->latest()->limit(20)->get();
        return view('admin.stock.index', compact('products','logs','q'));
    }
    public function stockAdjust(Request $r): RedirectResponse
    {
        $data = $r->validate([
            'product_id'=>'required|exists:products,id',
            'type'=>'required|in:in,out,adjustment',
            'qty'=>'required|integer|min:1',
            'note'=>'nullable|string|max:255',
        ]);
        $product = Product::findOrFail($data['product_id']);
        $before = $product->stock;
        $qty = $data['qty'];
        if ($data['type']==='out') $qty = -$qty;
        if ($data['type']==='adjustment') {
            $after = $qty;
        } else {
            $after = $before + $qty;
        }
        if ($after < 0) $after = 0;
        $product->update(['stock'=>$after]);
        StockLog::create([
            'product_id'=>$product->id,
            'user_id'=>auth()->id(),
            'type'=>$data['type'],
            'qty'=>$data['qty'],
            'stock_before'=>$before,
            'stock_after'=>$after,
            'note'=>$data['note'] ?? null,
        ]);
        return back()->with('ok','Stok diperbarui.');
    }

    /* ---------- Pesanan status ---------- */
    /**
     * Update status pesanan mengikuti alur yang benar (lihat Order::STATUS_FLOW),
     * supaya admin selalu tahu langkah selanjutnya dan tidak ada lompatan acak.
     */
    public function orderUpdateStatus(Request $r, Order $order): RedirectResponse
    {
        $data = $r->validate([
            'transaction_status' => ['required', 'string', 'max:40', Rule::in(array_keys(Order::STATUS_FLOW))],
        ], [
            'transaction_status.in' => 'Status tidak dikenal.',
        ]);

        $target = $data['transaction_status'];

        if ($target === $order->transaction_status) {
            return back()->with('ok', 'Status pesanan tetap "' . $order->label() . '".');
        }

        $allowed = $order->nextStatuses();
        if (! in_array($target, $allowed, true)) {
            $labels = implode(', ', array_map(fn ($s) => Order::STATUS_LABELS[$s] ?? $s, $allowed ?: []));

            return back()->with('err', 'Dari status "' . $order->label() . '" hanya boleh ke: '
                . ($labels ?: 'tidak ada (pesanan sudah final)') . '.');
        }

        $update = ['transaction_status' => $target];

        // Pembayaran lunas (termasuk konfirmasi tunai oleh admin) → catat waktu bayar.
        if ($target === 'settlement' && ! $order->paid_at) {
            $update['paid_at'] = now();
            if (! $order->payment_type) {
                $update['payment_type'] = 'tunai';
            }
        }

        $order->update($update);

        return back()->with('ok', 'Status pesanan diperbarui ke "' . ($order->fresh()->label()) . '".');
    }

    /** Konfirmasi pembayaran tunai (COD) dari halaman detail pesanan. */
    public function orderConfirmCash(Request $r, Order $order): RedirectResponse
    {
        if (! $order->isCash() || $order->isPaid()) {
            return back()->with('err', 'Pesanan ini bukan menunggu pembayaran tunai.');
        }

        $order->update([
            'transaction_status' => 'settlement',
            'paid_at'            => $order->paid_at ?? now(),
            'payment_type'       => 'tunai',
        ]);

        return back()->with('ok', 'Pembayaran tunai untuk ' . $order->order_id . ' dikonfirmasi. Lanjutkan ke proses florist.');
    }

    /* ---------- Pembayaran ---------- */
    public function payments(Request $r): View
    {
        $status = (string)$r->get('status','');
        $payments = Order::when($status, fn($s)=>$s->where('transaction_status',$status))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.payments.index', compact('payments','status'));
    }

    /* ---------- Pengiriman ---------- */
    public function shipping(Request $r): View
    {
        $status = (string)$r->get('shipping_status','');
        $orders = Order::when($status, fn($s)=>$s->where('shipping_status',$status))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.shipping.index', compact('orders','status'));
    }
    public function shippingUpdate(Request $r, Order $order): RedirectResponse
    {
        $data = $r->validate([
            'shipping_method'=>'nullable|string|max:60',
            'shipping_cost'=>'nullable|integer|min:0',
            'shipping_status'=>'required|string|max:40',
            'shipping_address'=>'nullable|string',
            'tracking_number'=>'nullable|string|max:80',
        ]);
        $order->update($data);
        return back()->with('ok','Pengiriman diperbarui.');
    }

    /* ---------- Pelanggan ---------- */
    public function customers(Request $r): View
    {
        $q = trim((string)$r->get('q',''));
        $customers = User::where('role', User::ROLE_CUSTOMER)
            ->when($q, fn($s)=>$s->where(fn($w)=>$w->where('name','like',"%{$q}%")->orWhere('email','like',"%{$q}%")))
            ->withCount('orders')->latest()->paginate(20)->withQueryString();
        return view('admin.customers.index', compact('customers','q'));
    }
    public function customerShow(User $user): View
    {
        $orders = $user->orders()->latest()->get();
        return view('admin.customers.show', compact('user','orders'));
    }

    /* ---------- Laporan Penjualan ---------- */
    public function salesReport(Request $r): View
    {
        return view('admin.reports.sales', $this->salesData($r));
    }

    /** Data laporan penjualan (dipakai halaman & export CSV). */
    private function salesData(Request $r): array
    {
        $from = $r->get('from', now()->startOfMonth()->toDateString());
        $to = $r->get('to', now()->toDateString());
        $orders = Order::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])->latest()->get();
        $summary = [
            'count' => $orders->count(),
            'paid' => $orders->whereIn('transaction_status', Order::PAID_STATUSES)->count(),
            'revenue' => (int)$orders->whereIn('transaction_status', Order::PAID_STATUSES)->sum('gross_amount'),
        ];
        $daily = $orders->whereIn('transaction_status', Order::PAID_STATUSES)
            ->groupBy(fn($o)=>$o->created_at->format('Y-m-d'))
            ->map(fn($g)=>['count'=>$g->count(),'revenue'=>(int)$g->sum('gross_amount')]);

        return compact('orders','summary','daily','from','to');
    }

    /* ---------- Laporan Keuangan ---------- */
    public function financialReport(Request $r): View
    {
        return view('admin.reports.finance', $this->financeData($r));
    }

    /** Data laporan keuangan (dipakai halaman & export CSV). */
    private function financeData(Request $r): array
    {
        $from = $r->get('from', now()->startOfMonth()->toDateString());
        $to = $r->get('to', now()->toDateString());
        $income = (int) Order::whereIn('transaction_status', Order::PAID_STATUSES)->whereBetween('paid_at',[$from.' 00:00:00',$to.' 23:59:59'])->sum('gross_amount');
        // Rentang dibuat "00:00:00–23:59:59" agar catatan di tanggal akhir
        // rentang tetap ikut terhitung (nilai kolom tersimpan bertipe datetime).
        $expenses = Expense::whereBetween('expense_date',[$from.' 00:00:00',$to.' 23:59:59'])->get();
        $totalExpense = (int)$expenses->sum('amount');

        return compact('income','expenses','totalExpense','from','to');
    }
    public function expenseStore(Request $r): RedirectResponse
    {
        $data = $r->validate(['title'=>'required|string|max:120','amount'=>'required|integer|min:0','category'=>'nullable|string|max:60','expense_date'=>'required|date','note'=>'nullable|string']);
        $data['user_id'] = auth()->id();
        Expense::create($data);
        return back()->with('ok','Pengeluaran ditambahkan.');
    }
    public function expenseDestroy(Expense $expense): RedirectResponse
    {
        $expense->delete();
        return back()->with('ok','Pengeluaran dihapus.');
    }

    /* ---------- Pengguna ---------- */
    public function users(): View
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }
    public function userCreate(): View
    {
        return view('admin.users.form', ['user'=>new User()]);
    }
    public function userStore(Request $r): RedirectResponse
    {
        $data = $r->validate([
            'name'=>'required|string|max:120',
            'username'=>'required|string|min:3|max:80|alpha_dash|unique:users,username',
            'email'=>'required|email|max:160|unique:users,email',
            'password'=>'required|string|min:8|max:200|confirmed',
            'role'=>'required|in:admin,customer',
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('admin.users')->with('ok','Pengguna ditambahkan.');
    }
    public function userEdit(User $user): View
    {
        return view('admin.users.form', compact('user'));
    }
    public function userUpdate(Request $r, User $user): RedirectResponse
    {
        $data = $r->validate([
            'name'=>'required|string|max:120',
            'username'=>['required','string','min:3','max:80','alpha_dash', Rule::unique('users','username')->ignore($user->id)],
            'email'=>['required','email','max:160', Rule::unique('users','email')->ignore($user->id)],
            'password'=>'nullable|string|min:8|max:200|confirmed',
            'role'=>'required|in:admin,customer',
        ]);
        if (!empty($data['password'])) $data['password']=Hash::make($data['password']); else unset($data['password']);
        $user->update($data);
        return redirect()->route('admin.users')->with('ok','Pengguna diperbarui.');
    }
    public function userDestroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) return back()->with('err','Tidak bisa menghapus akun sendiri.');
        $user->delete();
        return back()->with('ok','Pengguna dihapus.');
    }

    /* ---------- Export CSV / Excel (fputcsv bawaan PHP, tanpa package) ---------- */

    /** Dashboard: ringkasan toko hari ini + daftar pesanan "Perlu Tindakan". */
    public function exportDashboard(): StreamedResponse
    {
        $stats = $this->dashboardStats();
        $needsAction = $this->needsActionOrders();

        $rows = [
            ['Export Dashboard Bersemint'],
            ['Tanggal export', now()->format('Y-m-d H:i')],
            [],
            ['Ringkasan Toko Hari Ini'],
            ['Metrik', 'Nilai'],
            ['Total pesanan', $stats['total']],
            ['Sudah dibayar', $stats['paid']],
            ['Menunggu bayar', $stats['pending']],
            ['Pendapatan (Rp)', $stats['revenue']],
            ['Produk aktif', $stats['products']],
            ['Stok menipis', $stats['low_stock']],
            [],
            ['Perlu Tindakan'],
            ['Order', 'Pelanggan', 'Total (Rp)', 'Status', 'Langkah Berikutnya'],
        ];

        foreach ($needsAction as $o) {
            $rows[] = [
                $o->order_id,
                $o->customer_name,
                (int) $o->gross_amount,
                $o->label(),
                $o->nextActionLabel(),
            ];
        }

        if ($needsAction->isEmpty()) {
            $rows[] = ['Tidak ada pesanan yang menunggu tindakan.'];
        }

        return CsvExport::download('dashboard-bersemint-'.now()->format('Y-m-d').'.csv', $rows);
    }

    /** Laporan Penjualan: ringkasan + "Per Hari" + "Detail Transaksi" sesuai filter tanggal. */
    public function exportSales(Request $r): StreamedResponse
    {
        ['orders' => $orders, 'summary' => $summary, 'daily' => $daily,
            'from' => $from, 'to' => $to] = $this->salesData($r);

        $rows = [
            ['Laporan Penjualan Bersemint'],
            ['Periode', $from, $to],
            [],
            ['Ringkasan'],
            ['Metrik', 'Nilai'],
            ['Total pesanan', $summary['count']],
            ['Lunas', $summary['paid']],
            ['Pendapatan (Rp)', $summary['revenue']],
            [],
            ['Per Hari'],
            ['Tanggal', 'Pesanan', 'Pendapatan (Rp)'],
        ];

        foreach ($daily as $d => $v) {
            $rows[] = [$d, $v['count'], $v['revenue']];
        }
        if ($daily->isEmpty()) {
            $rows[] = ['Tidak ada pesanan lunas pada periode ini.'];
        }

        $rows[] = [];
        $rows[] = ['Detail Transaksi'];
        $rows[] = ['Nomor Order', 'Nama Pelanggan', 'Total (Rp)', 'Status', 'Waktu'];

        foreach ($orders as $o) {
            $rows[] = [
                $o->order_id,
                $o->customer_name,
                (int) $o->gross_amount,
                $o->transaction_status,
                $o->created_at->format('Y-m-d H:i'),
            ];
        }
        if ($orders->isEmpty()) {
            $rows[] = ['Tidak ada transaksi pada periode ini.'];
        }

        return CsvExport::download('laporan-penjualan-'.$from.'-sampai-'.$to.'.csv', $rows);
    }

    /** Laporan Keuangan: Pemasukan, Pengeluaran, Laba Bersih + rincian catatan keuangan. */
    public function exportFinance(Request $r): StreamedResponse
    {
        ['income' => $income, 'expenses' => $expenses, 'totalExpense' => $totalExpense,
            'from' => $from, 'to' => $to] = $this->financeData($r);

        $rows = [
            ['Laporan Keuangan Bersemint'],
            ['Periode', $from, $to],
            [],
            ['Ringkasan'],
            ['Metrik', 'Nilai'],
            ['Pemasukan (Rp)', $income],
            ['Pengeluaran (Rp)', $totalExpense],
            ['Laba Bersih (Rp)', $income - $totalExpense],
            [],
            ['Catatan Keuangan'],
            ['Tanggal', 'Judul', 'Kategori', 'Jumlah (Rp)', 'Catatan'],
        ];

        foreach ($expenses as $e) {
            $rows[] = [
                $e->expense_date->format('Y-m-d'),
                $e->title,
                $e->category,
                (int) $e->amount,
                $e->note,
            ];
        }

        if ($expenses->isEmpty()) {
            $rows[] = ['Tidak ada catatan pengeluaran pada periode ini.'];
        }

        return CsvExport::download('laporan-keuangan-'.$from.'-sampai-'.$to.'.csv', $rows);
    }

    /** Manajemen Pengguna: seluruh pengguna terdaftar. */
    public function exportUsers(): StreamedResponse
    {
        $users = User::latest()->get();

        $rows = [
            ['Manajemen Pengguna Bersemint'],
            ['Tanggal export', now()->format('Y-m-d H:i')],
            [],
            ['Nama', 'Username', 'Email', 'Role'],
        ];

        foreach ($users as $u) {
            $rows[] = [$u->name, $u->username, $u->email, $u->role];
        }

        if ($users->isEmpty()) {
            $rows[] = ['Belum ada pengguna terdaftar.'];
        }

        return CsvExport::download('pengguna-bersemint-'.now()->format('Y-m-d').'.csv', $rows);
    }

    /* ---------- Promo ---------- */
    public function promos(): View
    {
        $promos = Promo::latest()->get();
        return view('admin.promos.index', compact('promos'));
    }
    public function promoStore(Request $r): RedirectResponse
    {
        $data = $r->validate([
            'code'=>'required|string|max:40|unique:promos,code',
            'name'=>'required|string|max:120',
            'type'=>'required|in:percent,fixed',
            'value'=>'required|integer|min:0',
            'min_order'=>'nullable|integer|min:0',
            'start_date'=>'nullable|date',
            'end_date'=>'nullable|date',
            'is_active'=>'nullable|boolean',
        ]);
        $data['is_active'] = $r->boolean('is_active', true);
        Promo::create($data);
        return back()->with('ok','Promo ditambahkan.');
    }
    public function promoUpdate(Request $r, Promo $promo): RedirectResponse
    {
        $data = $r->validate([
            'code'=>'required|string|max:40|unique:promos,code,'.$promo->id,
            'name'=>'required|string|max:120',
            'type'=>'required|in:percent,fixed',
            'value'=>'required|integer|min:0',
            'min_order'=>'nullable|integer|min:0',
            'start_date'=>'nullable|date',
            'end_date'=>'nullable|date',
            'is_active'=>'nullable|boolean',
        ]);
        $data['is_active'] = $r->boolean('is_active');
        $promo->update($data);
        return back()->with('ok','Promo diperbarui.');
    }
    public function promoDestroy(Promo $promo): RedirectResponse
    {
        $promo->delete();
        return back()->with('ok','Promo dihapus.');
    }

    /* ---------- Pengaturan Website ---------- */
    public function settings(): View
    {
        $settings = Setting::pluck('value','key');
        return view('admin.settings.index', compact('settings'));
    }
    public function settingsUpdate(Request $r): RedirectResponse
    {
        $data = $r->validate([
            'store_name'=>'nullable|string|max:120',
            'store_tagline'=>'nullable|string|max:255',
            'store_address'=>'nullable|string|max:255',
            'store_maps_url'=>'nullable|string|max:255',
            'store_instagram'=>'nullable|string|max:80',
            'whatsapp_number'=>'nullable|string|max:40',
        ]);
        foreach ($data as $k=>$v) {
            Setting::updateOrCreate(['key'=>$k], ['value'=>$v]);
        }
        return back()->with('ok','Pengaturan disimpan.');
    }
}

