<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update users table - simplify roles
        // First drop the column, then re-add with new enum
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'address']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pengguna'])->default('pengguna')->after('email');
        });

        // 2. Update orders table - remove user_id, add customer fields
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->string('customer_name')->after('order_number');
            $table->string('bank_destination')->nullable()->after('payment_method');
        });

        // 3. Update order_items - drop FK first, then drop column, add new column
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'customization_id')) {
                // Drop foreign key constraint first
                $table->dropForeign(['customization_id']);
                $table->dropColumn('customization_id');
            }
        });
        
        Schema::table('order_items', function (Blueprint $table) {
            $table->json('customization_data')->nullable()->after('customization_price');
        });

        // 4. Update payments table
        Schema::table('payments', function (Blueprint $table) {
            $table->string('bank_destination')->nullable()->after('method');
            if (Schema::hasColumn('payments', 'transaction_id')) {
                $table->dropColumn('transaction_id');
            }
            if (Schema::hasColumn('payments', 'payment_details')) {
                $table->dropColumn('payment_details');
            }
        });

        // 5. Drop tables no longer needed
        // Cart and CartItem tables are no longer needed (session-based cart)
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        
        // Productions table is no longer needed (simplified to admin only)
        Schema::dropIfExists('productions');
        
        // Customizations table is no longer needed (stored in session/order items)
        Schema::dropIfExists('customizations');
        
        // Showcases table can be dropped if not needed
        // Schema::dropIfExists('showcases'); // Keep for now
    }

    public function down(): void
    {
        // Reverse in opposite order
        
        // Recreate dropped tables
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
        
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $table->string('product_type');
            $table->unsignedBigInteger('product_id');
            $table->foreignId('customization_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->timestamps();
        });

        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('product_type');
            $table->unsignedBigInteger('product_id');
            $table->string('color')->nullable();
            $table->string('uploaded_image')->nullable();
            $table->json('image_settings')->nullable();
            $table->string('text_content')->nullable();
            $table->integer('font_size')->nullable();
            $table->string('text_color')->nullable();
            $table->string('effect')->default('matte');
            $table->decimal('effect_price', 12, 2)->default(0);
            $table->string('preview_image')->nullable();
            $table->timestamps();
        });

        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // Reverse payments
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('bank_destination');
            $table->string('transaction_id')->nullable();
            $table->json('payment_details')->nullable();
        });

        // Reverse order_items
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('customization_data');
            $table->foreignId('customization_id')->nullable()->constrained()->nullOnDelete();
        });

        // Reverse orders
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'bank_destination']);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        });

        // Reverse users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'customer', 'production'])->default('customer')->after('email');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
        });
    }
};
