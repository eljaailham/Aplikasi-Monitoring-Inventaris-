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
        Schema::table('mess_occupants', function (Blueprint $table) {
            if (Schema::hasColumn('mess_occupants', 'karyawan_nama')) {
                $table->renameColumn('karyawan_nama', 'employee_name');
                $table->renameColumn('nik', 'sn');
                $table->renameColumn('jabatan', 'position');
                $table->renameColumn('no_hp', 'phone_number');
                $table->renameColumn('checkin_date', 'entry_date');
                $table->renameColumn('keterangan', 'notes');
            }
        });

        Schema::table('mess_occupants', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('room_id')->constrained('mess_categories')->nullOnDelete();
            $table->string('poh')->nullable()->after('phone_number');
            $table->foreignId('department_id')->nullable()->after('notes')->constrained('departments')->nullOnDelete();
        });

        Schema::table('mess_occupants', function (Blueprint $table) {
            if (Schema::hasColumn('mess_occupants', 'departemen')) {
                $table->dropColumn('departemen');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mess_occupants', function (Blueprint $table) {
            $table->renameColumn('employee_name', 'karyawan_nama');
            $table->renameColumn('sn', 'nik');
            $table->renameColumn('position', 'jabatan');
            $table->renameColumn('phone_number', 'no_hp');
            $table->renameColumn('entry_date', 'checkin_date');
            $table->renameColumn('notes', 'keterangan');

            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            $table->dropColumn('poh');
            
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
            $table->string('departemen', 100)->nullable();
        });
    }
};
