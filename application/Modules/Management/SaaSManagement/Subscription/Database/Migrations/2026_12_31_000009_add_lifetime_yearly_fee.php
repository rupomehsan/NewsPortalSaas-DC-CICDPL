<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A lifetime plan may carry a yearly charge (hosting, support). The plan has the price for new buyers;
 * the subscription keeps what this shop agreed to. Shops that were lifetime before have none: nothing changes for them.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('plans', 'lifetime_yearly_fee')) {
            Schema::table('plans', fn (Blueprint $table) => $table->decimal('lifetime_yearly_fee', 10, 2)->nullable()->after('price_lifetime'));
        }
        if (!Schema::hasColumn('subscriptions', 'lifetime_since')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->timestamp('lifetime_since')->nullable()->after('billing_cycle');
                $table->decimal('lifetime_fee', 10, 2)->nullable()->after('lifetime_since');
            });
            DB::table('subscriptions')->where('billing_cycle', 'lifetime')->whereNull('current_period_end')
                ->update(['lifetime_since' => DB::raw('COALESCE(current_period_start, created_at, NOW())')]);
        }
    }

    public function down(): void
    {
        if (DB::table('subscriptions')->where('lifetime_fee', '>', 0)->exists()) {
            throw new RuntimeException('Some lifetime shops have a yearly charge: set it to 0 first.');
        }
        Schema::table('subscriptions', fn (Blueprint $table) => $table->dropColumn(['lifetime_since', 'lifetime_fee']));
        Schema::table('plans', fn (Blueprint $table) => $table->dropColumn('lifetime_yearly_fee'));
    }
};
