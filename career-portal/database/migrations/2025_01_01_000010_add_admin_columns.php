<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add counselor availability default if missing
        if (!Schema::hasColumn('counselors', 'availability')) {
            Schema::table('counselors', function (Blueprint $table) {
                $table->json('availability')->nullable()->after('session_duration');
            });
        }
    }
    public function down(): void {}
};
