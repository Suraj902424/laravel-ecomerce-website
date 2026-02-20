<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Update existing orders to valid status
        DB::table('orders')->update(['status' => 'pending']);
        
        // Change ENUM to include all values
        DB::statement("ALTER TABLE orders MODIFY COLUMN status 
            ENUM('pending', 'processing', 'on_the_way', 'delivered', 'cancelled') 
            NOT NULL DEFAULT 'pending'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN status 
            ENUM('pending', 'delivered') NOT NULL DEFAULT 'pending'");
    }
};
