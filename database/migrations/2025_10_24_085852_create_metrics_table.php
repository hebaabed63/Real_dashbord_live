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
    Schema::create('metrics', function (Blueprint $table) {
        $table->id();

          $table->unsignedBigInteger('server_id');
           $table->foreign('server_id')
          ->references('id')
          ->on('servers');

        $table->enum('metric_type', ['cpu', 'ram', 'disk']);
        $table->float('value');
        $table->string('unit')->default('%');
        $table->timestamp('timestamp')->useCurrent();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metrics');
    }
};
