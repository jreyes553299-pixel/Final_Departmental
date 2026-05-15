<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();                                        // Primary key (auto-increment)
            // --- Equipment Information Fields ---
            $table->string('equipment_name');                    // Name of the equipment
            $table->string('category');                         //catalog
            $table->date('maintenance_date')->nullable();    // Maintenance date
            $table->decimal('daily_rental_rate', 8, 2);                     // Price (up to 676767.67)
            $table->string('status')->default('In Maintenance');      // Status (Available, Out of Stock, Expired)
            $table->text('description')->nullable();                     // Description of the machinery
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
