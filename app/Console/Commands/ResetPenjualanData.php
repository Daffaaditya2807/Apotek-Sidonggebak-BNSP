<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;

class ResetPenjualanData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'penjualan:reset {--force : Force deletion without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset/empty penjualan and penjualan_detail tables safely';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('Are you sure you want to delete ALL sales data? This action cannot be undone.')) {
                $this->info('Operation cancelled.');
                return;
            }
        }

        try {
            DB::beginTransaction();

            $this->info('Starting to reset sales data...');

            // Count records before deletion
            $penjualanCount = Penjualan::count();
            $detailCount = PenjualanDetail::count();

            $this->info("Found {$penjualanCount} sales records and {$detailCount} detail records.");

            // Delete all penjualan detail first (due to foreign key)
            $this->info('Deleting penjualan detail records...');
            PenjualanDetail::query()->delete();

            // Delete all penjualan records
            $this->info('Deleting penjualan records...');
            Penjualan::query()->delete();

            // Reset auto increment
            $this->info('Resetting auto increment...');
            DB::statement('ALTER TABLE penjualan AUTO_INCREMENT = 1');

            DB::commit();

            $this->info('✅ Sales data has been successfully reset!');
            $this->info("Deleted {$penjualanCount} sales records and {$detailCount} detail records.");

        } catch (\Exception $e) {
            DB::rollback();
            $this->error('❌ Failed to reset sales data: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
