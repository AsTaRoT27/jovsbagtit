<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Fix existing invalid status values
        DB::table('orders')->whereNotIn('status', [
            'Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'
        ])->update(['status' => 'Pending']);

        // Fix existing invalid payment_status values
        DB::table('orders')->whereNotIn('payment_status', [
            'Unpaid', 'Paid', 'Refunded'
        ])->update(['payment_status' => 'Unpaid']);

        // Now safely modify the enum columns
        DB::statement("ALTER TABLE `orders` MODIFY `status` ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending'");
        DB::statement("ALTER TABLE `orders` MODIFY `payment_status` ENUM('Unpaid', 'Paid', 'Refunded') NOT NULL DEFAULT 'Unpaid'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE `orders` MODIFY `status` ENUM('Pending', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending'");
        DB::statement("ALTER TABLE `orders` MODIFY `payment_status` ENUM('Pending', 'Paid') NOT NULL DEFAULT 'Pending'");
    }
};
