    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    class CreateStudentsTable extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up()
        {
            Schema::create('students', function (Blueprint $table) {
                $table->id();
                $table->string('name');      // student full name
                $table->integer('age');      // age
                $table->enum('gender', ['Male', 'Female']); // gender
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down()
        {
            Schema::dropIfExists('students');
        }
    }
