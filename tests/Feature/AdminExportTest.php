<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Export CSV/Excel (fputcsv bawaan PHP — tanpa package Composer tambahan)
 * untuk 4 halaman admin: Dashboard, Laporan Penjualan, Laporan Keuangan,
 * dan Manajemen Pengguna.
 */
class AdminExportTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): User
    {
        $admin = User::factory()->create([
            'username' => 'admin',
            'role' => User::ROLE_ADMIN,
            'password' => 'password123',
        ]);
        $this->actingAs($admin);

        return $admin;
    }

    /** Pastikan respons berupa file CSV yang benar, lalu kembalikan isinya. */
    private function assertCsv(TestResponse $response, string $mustContain): string
    {
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertHeader('content-disposition');
        $this->assertStringContainsString('.csv', (string) $response->headers->get('content-disposition'));

        $content = $response->streamedContent();
        $this->assertStringContainsString($mustContain, $content);

        return $content;
    }

    public function test_export_dashboard_memuat_ringkasan_dan_perlu_tindakan(): void
    {
        $this->loginAdmin();
        Product::factory()->count(2)->create();
        Order::create([
            'order_id' => 'BSM-EXP-1', 'customer_name' => 'Ani',
            'customer_email' => 'ani@test.com', 'customer_phone' => '0812345678',
            'items' => [['id' => 1, 'name' => 'Rose Perfection', 'price' => 200000, 'qty' => 1]],
            'gross_amount' => 200000, 'transaction_status' => 'settlement',
        ]);

        $content = $this->assertCsv($this->get(route('admin.export.dashboard')), 'Ringkasan Toko Hari Ini');

        $this->assertStringContainsString('Total pesanan', $content);
        $this->assertStringContainsString('Stok menipis', $content);
        $this->assertStringContainsString('Perlu Tindakan', $content);
        $this->assertStringContainsString('Langkah Berikutnya', $content);
        $this->assertStringContainsString('BSM-EXP-1', $content);
        $this->assertStringContainsString('Ani', $content);
        $this->assertStringContainsString('Mulai dirangkai florist', $content);
        // Angka ditulis polos agar bisa langsung dijumlahkan Excel.
        $this->assertStringContainsString('200000', $content);
    }

    public function test_export_sales_mengikuti_filter_tanggal(): void
    {
        $this->loginAdmin();
        $from = now()->startOfMonth()->toDateString();
        $to = now()->toDateString();

        Order::create([
            'order_id' => 'BSM-EXP-2', 'customer_name' => 'Budi',
            'customer_email' => 'budi@test.com', 'customer_phone' => '0812345678',
            'items' => [['id' => 1, 'name' => 'Buket Mawar', 'price' => 350000, 'qty' => 1]],
            'gross_amount' => 350000, 'transaction_status' => 'settlement',
            'paid_at' => now(),
        ]);

        $content = $this->assertCsv(
            $this->get(route('admin.export.sales', ['from' => $from, 'to' => $to])),
            'Laporan Penjualan Bersemint'
        );

        $this->assertStringContainsString('Periode', $content);
        $this->assertStringContainsString('Ringkasan', $content);
        $this->assertStringContainsString('Per Hari', $content);
        $this->assertStringContainsString('Detail Transaksi', $content);
        $this->assertStringContainsString('Nomor Order', $content);
        $this->assertStringContainsString('Nama Pelanggan', $content);
        $this->assertStringContainsString('BSM-EXP-2', $content);
        $this->assertStringContainsString('Budi', $content);

        // Filter tanggal yang tidak memuat transaksi -> ditandai kosong, bukan error.
        $empty = $this->assertCsv(
            $this->get(route('admin.export.sales', ['from' => '2000-01-01', 'to' => '2000-01-31'])),
            'Tidak ada transaksi pada periode ini.'
        );
        $this->assertStringNotContainsString('BSM-EXP-2', $empty);
    }

    public function test_export_finance_memuat_ringkasan_dan_catatan(): void
    {
        $admin = $this->loginAdmin();
        $from = now()->startOfMonth()->toDateString();
        $to = now()->toDateString();

        Order::create([
            'order_id' => 'BSM-EXP-3', 'customer_name' => 'Citra',
            'customer_email' => 'citra@test.com', 'customer_phone' => '0812345678',
            'items' => [['id' => 1, 'name' => 'Buket Tulip', 'price' => 500000, 'qty' => 1]],
            'gross_amount' => 500000, 'transaction_status' => 'settlement',
            'paid_at' => now(),
        ]);
        Expense::create([
            'title' => 'Bayar kurir', 'amount' => 50000, 'category' => 'Operasional',
            'expense_date' => now()->toDateString(), 'note' => 'Ongkos kirim',
            'user_id' => $admin->id,
        ]);

        $content = $this->assertCsv(
            $this->get(route('admin.export.finance', ['from' => $from, 'to' => $to])),
            'Laporan Keuangan Bersemint'
        );

        $this->assertStringContainsString('Pemasukan (Rp)', $content);
        $this->assertStringContainsString('Pengeluaran (Rp)', $content);
        $this->assertStringContainsString('Laba Bersih (Rp)', $content);
        $this->assertStringContainsString('Catatan Keuangan', $content);
        $this->assertStringContainsString('Bayar kurir', $content);
        $this->assertStringContainsString('Operasional', $content);
        $this->assertStringContainsString('Ongkos kirim', $content);
        // Laba bersih = 500.000 - 50.000
        $this->assertStringContainsString('450000', $content);
    }

    public function test_export_users_memuat_seluruh_pengguna(): void
    {
        $this->loginAdmin();
        User::factory()->create(['username' => 'pelanggan1', 'role' => User::ROLE_CUSTOMER]);

        $content = $this->assertCsv($this->get(route('admin.export.users')), 'Manajemen Pengguna Bersemint');

        $this->assertStringContainsString('Username', $content);
        $this->assertStringContainsString('Email', $content);
        $this->assertStringContainsString('Role', $content);
        $this->assertStringContainsString('admin', $content);
        $this->assertStringContainsString('pelanggan1', $content);
    }

    public function test_tamu_tidak_bisa_export(): void
    {
        $this->get(route('admin.export.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.export.users'))->assertRedirect(route('admin.login'));
    }

    public function test_tombol_export_excel_muncul_di_keempat_halaman(): void
    {
        $this->loginAdmin();

        // halaman => URL tujuan tombol Export Excel-nya
        $halaman = [
            'admin.dashboard'       => route('admin.export.dashboard'),
            'admin.reports.sales'   => route('admin.export.sales'),
            'admin.reports.finance' => route('admin.export.finance'),
            'admin.users'           => route('admin.export.users'),
        ];

        foreach ($halaman as $page => $exportUrl) {
            $res = $this->get(route($page));
            $res->assertStatus(200);
            $res->assertSee('Export Excel');
            $res->assertSee($exportUrl, false);
        }
    }

    public function test_tombol_export_laporan_membawa_filter_tanggal(): void
    {
        $this->loginAdmin();
        $from = '2026-01-01';
        $to = '2026-01-31';

        $sales = $this->get(route('admin.reports.sales', ['from' => $from, 'to' => $to]));
        $sales->assertStatus(200);
        $sales->assertSee('admin/reports/sales/export?from='.$from, false);

        $finance = $this->get(route('admin.reports.finance', ['from' => $from, 'to' => $to]));
        $finance->assertStatus(200);
        $finance->assertSee('admin/reports/finance/export?from='.$from, false);
    }
}
