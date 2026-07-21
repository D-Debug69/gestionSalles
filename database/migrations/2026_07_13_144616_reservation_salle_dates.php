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
Schema::create('reservation_salle_dates', function (Blueprint $table) {
    $table->id();
    $table->foreignId('reservation_salle_id')
          ->constrained('reservation_salles')
          ->onDelete('cascade');
    $table->date('reservation_date');
    $table->time('start_time');
    $table->time('end_time');
    $table->decimal('prix', 10, 2)->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservation_salle_dates', function (Blueprint $table) {
            $table->dropForeign(['reservation_salle_id']);
            $table->dropColumn(['reservation_salle_id', 'reservation_date', 'start_time', 'end_time', 'prix']);
        });
    }
};
