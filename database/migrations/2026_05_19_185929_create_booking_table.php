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
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();

                // Foreign Keys
                $table->foreignId('service_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                
                // Tied Name And Address
                $table->string('tiedName');
                $table->string('tiedAddress');

                // Timing
                $table->dateTime('start_at')->nullable();
                $table->dateTime('appointment_date')->nullable();
                $table->dateTime('end_at')->nullable();

                // Statuses
                $table->string('status')->default('consulation'); // consulation, pending, confirmed, active, cancelled, completed
                $table->string('payment_status')->default('unpaid'); // unpaid, paid, refunded
                
                // Data & Meta
                $table->decimal('currentBasePrice_per_sqm', 10, 2);
                $table->decimal('sqm', 10, 2);
                $table->decimal('total_price', 10, 2);

                $table->text('notes')->nullable();
                $table->boolean('is_seen')->default(false);

                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('bookings');
        }
    };
