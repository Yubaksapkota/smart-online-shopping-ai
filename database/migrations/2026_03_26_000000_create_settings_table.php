<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
        });

        // seed default values
        DB::table('settings')->insert([
            ['key' => 'store_name', 'value' => 'SmartShop'],
            ['key' => 'store_email', 'value' => 'info@smartshopping.com'],
            ['key' => 'store_phone', 'value' => '(+977) 000-0000'],
            ['key' => 'store_address', 'value' => '123 Shopping Street, Kathmandu'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
