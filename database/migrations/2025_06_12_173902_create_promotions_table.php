<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان العرض: مثل "خصم رمضان"
            $table->enum('type', ['percentage', 'fixed', 'bogo', 'free_shipping', 'gift'])->comment('نوع العرض');
            $table->decimal('value', 10, 2)->nullable()->comment('قيمة العرض إن وجد');
            $table->integer('min_quantity')->nullable()->comment('للعروض مثل "اشتر 2 واحصل على ..."');
            $table->boolean('free_shipping')->default(false);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
