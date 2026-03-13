<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixOrdersTable extends Command
{
    protected $signature = 'orders:fix-schema';
    protected $description = 'Add missing columns to orders and order_items tables';

    public function handle(): void
    {
        // ── Fix: orders ────────────────────────────────────
        $existing = array_column(DB::select('SHOW COLUMNS FROM orders'), 'Field');
        $this->info('[orders] current: ' . implode(', ', $existing));

        if (!in_array('order_number', $existing)) {
            DB::statement('ALTER TABLE orders ADD COLUMN order_number VARCHAR(255) NULL AFTER user_id');
            DB::statement('ALTER TABLE orders ADD UNIQUE INDEX orders_order_number_unique (order_number)');
            $this->info('✓ orders: Added order_number');
        } else {
            $this->line('– orders: order_number already exists');
        }

        if (!in_array('payment_method', $existing)) {
            DB::statement("ALTER TABLE orders ADD COLUMN payment_method ENUM('credit_card','paypal','cash_on_delivery') NOT NULL DEFAULT 'cash_on_delivery' AFTER status");
            $this->info('✓ orders: Added payment_method');
        } else {
            $this->line('– orders: payment_method already exists');
        }

        if (!in_array('shipping_address', $existing)) {
            DB::statement('ALTER TABLE orders ADD COLUMN shipping_address TEXT NULL AFTER payment_method');
            $this->info('✓ orders: Added shipping_address');
        } else {
            $this->line('– orders: shipping_address already exists');
        }

        if (!in_array('notes', $existing)) {
            DB::statement('ALTER TABLE orders ADD COLUMN notes TEXT NULL AFTER shipping_address');
            $this->info('✓ orders: Added notes');
        } else {
            $this->line('– orders: notes already exists');
        }

        // ── Fix: order_items ───────────────────────────────
        $existingItems = array_column(DB::select('SHOW COLUMNS FROM order_items'), 'Field');
        $this->info('[order_items] current: ' . implode(', ', $existingItems));

        if (!in_array('price', $existingItems)) {
            DB::statement('ALTER TABLE order_items ADD COLUMN price DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER quantity');
            $this->info('✓ order_items: Added price');
        } else {
            $this->line('– order_items: price already exists');
        }

        if (!in_array('subtotal', $existingItems)) {
            DB::statement('ALTER TABLE order_items ADD COLUMN subtotal DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER price');
            $this->info('✓ order_items: Added subtotal');
        } else {
            $this->line('– order_items: subtotal already exists');
        }

        // ── Fix legacy NOT NULL columns that block inserts ──
        // unit_price and line_total exist from an old migration but are
        // not used by the app — make them nullable so they don't block inserts.
        if (in_array('unit_price', $existingItems)) {
            DB::statement('ALTER TABLE order_items MODIFY COLUMN unit_price DECIMAL(10,2) NULL DEFAULT NULL');
            $this->info('✓ order_items: Made unit_price nullable');
        }

        if (in_array('line_total', $existingItems)) {
            DB::statement('ALTER TABLE order_items MODIFY COLUMN line_total DECIMAL(10,2) NULL DEFAULT NULL');
            $this->info('✓ order_items: Made line_total nullable');
        }

        // Mark pending migrations as done
        $pending = [
            '2026_03_12_023937_add_order_number_to_orders_table',
        ];
        $maxBatch = DB::table('migrations')->max('batch') ?? 1;
        foreach ($pending as $m) {
            DB::table('migrations')->insertOrIgnore(['migration' => $m, 'batch' => $maxBatch]);
        }

        $this->info('');
        $this->info('Final order_items columns:');
        foreach (DB::select('SHOW COLUMNS FROM order_items') as $col) {
            $this->line("  - {$col->Field} ({$col->Type}) default={$col->Default} null={$col->Null}");
        }
    }
}
