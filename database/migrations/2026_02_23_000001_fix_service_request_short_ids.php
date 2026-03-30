<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixServiceRequestShortIds extends Migration
{
    /**
     * Run the migrations.
     *
     * This updates any rows that were inserted with the temporary
     * placeholder '000' to a zero-padded value based on the row's id.
     */
    public function up()
    {
        // Use a single SQL statement so this runs efficiently on large tables.
        DB::statement("UPDATE service_requests SET short_id = LPAD(id, 3, '0') WHERE short_id = '000'");
    }

    /**
     * Reverse the migrations.
     *
     * Reverting this change is potentially destructive; we provide a no-op
     * down migration to avoid accidentally collapsing distinct values back
     * to '000'. If you need a reversible operation, adjust this method.
     */
    public function down()
    {
        // intentionally left blank
    }
}
