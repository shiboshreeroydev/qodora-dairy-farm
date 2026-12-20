<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('staff'); // admin|manager|staff
            $t->string('phone')->nullable();
            $t->boolean('is_active')->default(true);
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->timestamps();
        });
        Schema::create('animals', function (Blueprint $t) {
            $t->id(); $t->string('tag')->unique(); $t->string('name')->nullable();
            $t->string('breed')->nullable(); $t->string('type')->default('cow'); // cow|buffalo
            $t->date('dob')->nullable(); $t->string('gender')->default('female');
            $t->string('status')->default('milking'); // milking|dry|pregnant|calf|sold|dead
            $t->string('section')->nullable(); $t->date('purchase_date')->nullable();
            $t->decimal('purchase_price',12,2)->nullable(); $t->string('photo')->nullable();
            $t->string('mother_tag')->nullable(); $t->string('father_tag')->nullable();
            $t->date('last_calving_date')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('milk_records', function (Blueprint $t) {
            $t->id(); $t->foreignId('animal_id')->constrained()->cascadeOnDelete();
            $t->date('record_date');
            $t->decimal('session1',8,2)->nullable(); $t->decimal('session2',8,2)->nullable(); $t->decimal('session3',8,2)->nullable();
            $t->decimal('total',8,2)->default(0); $t->text('notes')->nullable(); $t->timestamps();
            $t->unique(['animal_id','record_date']);
        });
        Schema::create('customers', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('phone')->nullable(); $t->text('address')->nullable();
            $t->string('type')->default('household'); // household|shop|dairy|company
            $t->string('status')->default('active'); $t->decimal('default_price',10,2)->nullable();
            $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('milk_sales', function (Blueprint $t) {
            $t->id(); $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->date('sale_date');
            $t->decimal('session1',8,2)->nullable(); $t->decimal('session2',8,2)->nullable(); $t->decimal('session3',8,2)->nullable();
            $t->decimal('total_litres',8,2)->default(0); $t->decimal('price_per_litre',10,2)->default(0);
            $t->decimal('amount',12,2)->default(0); $t->boolean('fixed_price')->default(false);
            $t->string('pickup_details')->nullable(); $t->decimal('temperature',5,2)->nullable();
            $t->string('sample_id')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('invoices', function (Blueprint $t) {
            $t->id(); $t->string('invoice_no')->unique();
            $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->date('invoice_date'); $t->date('due_date')->nullable();
            $t->string('period_label')->nullable();
            $t->decimal('total_litres',10,2)->default(0); $t->decimal('total_amount',12,2)->default(0);
            $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('invoice_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $t->foreignId('milk_sale_id')->nullable()->constrained()->nullOnDelete();
            $t->string('description'); $t->decimal('litres',10,2)->default(0);
            $t->decimal('price_per_litre',10,2)->default(0); $t->decimal('amount',12,2)->default(0); $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
            $t->date('payment_date'); $t->decimal('amount',12,2);
            $t->string('method')->default('cash'); // cash|bkash|nagad|bank
            $t->string('reference')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('production_targets', function (Blueprint $t) {
            $t->id(); $t->string('month'); // YYYY-MM
            $t->decimal('target_litres',12,2); $t->text('notes')->nullable(); $t->timestamps();
            $t->unique('month');
        });
        Schema::create('quality_records', function (Blueprint $t) {
            $t->id(); $t->date('record_date');
            $t->decimal('fat_percent',5,2)->nullable(); $t->decimal('protein_percent',5,2)->nullable();
            $t->decimal('snf_percent',5,2)->nullable(); $t->integer('scc')->nullable();
            $t->decimal('bulk_tank_temp',5,2)->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('body_scores', function (Blueprint $t) {
            $t->id(); $t->foreignId('animal_id')->constrained()->cascadeOnDelete();
            $t->date('score_date'); $t->decimal('score',3,2); $t->string('scorer')->nullable();
            $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('weight_records', function (Blueprint $t) {
            $t->id(); $t->foreignId('animal_id')->constrained()->cascadeOnDelete();
            $t->date('record_date'); $t->decimal('weight_kg',8,2); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('crops', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('plot')->nullable();
            $t->decimal('area_decimal',10,2)->nullable(); $t->date('sowing_date')->nullable();
            $t->date('expected_harvest')->nullable(); $t->date('harvest_date')->nullable();
            $t->decimal('yield_kg',12,2)->nullable(); $t->decimal('cost',12,2)->nullable();
            $t->string('status')->default('growing'); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('finances', function (Blueprint $t) {
            $t->id(); $t->date('entry_date'); $t->string('type'); // income|expense
            $t->string('category'); $t->decimal('amount',12,2);
            $t->string('description')->nullable(); $t->string('payment_method')->nullable();
            $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('feed_items', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('unit')->default('kg');
            $t->decimal('stock_qty',12,2)->default(0); $t->decimal('reorder_level',12,2)->default(0);
            $t->decimal('cost_per_unit',10,2)->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('feed_transactions', function (Blueprint $t) {
            $t->id(); $t->foreignId('feed_item_id')->constrained()->cascadeOnDelete();
            $t->date('tx_date'); $t->string('type'); // in|out
            $t->decimal('qty',12,2); $t->decimal('cost',12,2)->nullable();
            $t->string('reference')->nullable(); $t->timestamps();
        });
        Schema::create('feed_rations', function (Blueprint $t) {
            $t->id(); $t->foreignId('animal_id')->nullable()->constrained()->nullOnDelete();
            $t->string('group_name')->nullable();
            $t->foreignId('feed_item_id')->constrained()->cascadeOnDelete();
            $t->decimal('qty_per_day',10,2); $t->date('start_date')->nullable();
            $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('inventory_items', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('category')->nullable(); $t->string('unit')->default('pcs');
            $t->decimal('stock_qty',12,2)->default(0); $t->decimal('reorder_level',12,2)->default(0);
            $t->decimal('unit_cost',10,2)->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('inventory_transactions', function (Blueprint $t) {
            $t->id(); $t->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $t->date('tx_date'); $t->string('type'); $t->decimal('qty',12,2);
            $t->string('reference')->nullable(); $t->timestamps();
        });
        Schema::create('breeding_records', function (Blueprint $t) {
            $t->id(); $t->foreignId('animal_id')->constrained()->cascadeOnDelete();
            $t->string('event_type'); // heat|insemination|pregnancy_check|calving|dry_off
            $t->date('event_date'); $t->string('sire')->nullable(); $t->string('result')->nullable();
            $t->date('expected_calving_date')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('health_records', function (Blueprint $t) {
            $t->id(); $t->foreignId('animal_id')->constrained()->cascadeOnDelete();
            $t->string('record_type'); // treatment|vaccination|deworming|mastitis
            $t->date('record_date'); $t->string('title'); $t->string('medicine')->nullable();
            $t->string('dosage')->nullable(); $t->string('vet')->nullable();
            $t->integer('withdrawal_days')->default(0); $t->date('next_due_date')->nullable();
            $t->text('notes')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['health_records','breeding_records','inventory_transactions','inventory_items','feed_rations','feed_transactions','feed_items','finances','crops','weight_records','body_scores','quality_records','production_targets','payments','invoice_items','invoices','milk_sales','customers','milk_records','animals','settings'] as $t) Schema::dropIfExists($t);
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn(['role','phone','is_active']));
    }
};
