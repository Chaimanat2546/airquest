<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aq_regions', function (Blueprint $table){
            $table->bigIncrements('rg_id')->primary();
            $table->string('rg_name');
        });
        DB::statement("INSERT INTO `aq_regions` (`rg_id`, `rg_name`) VALUES
	('1', 'กรุงเทพมหานคร'),
	('2', 'จังหวัดกระบี่'),
	('3', 'จังหวัดกาญจนบุรี'),
	('4', 'จังหวัดกาฬสินธุ์'),
	('5', 'จังหวัดกำแพงเพชร'),
	('6', 'จังหวัดขอนแก่น'),
	('7', 'จังหวัดจันทบุรี'),
	('8', 'จังหวัดฉะเชิงเทรา'),
	('9', 'จังหวัดชลบุรี'),
	('10', 'จังหวัดชัยนาท'),
	('11', 'จังหวัดชัยภูมิ'),
	('12', 'จังหวัดชุมพร'),
	('13', 'จังหวัดเชียงราย'),
	('14', 'จังหวัดเชียงใหม่'),
	('15', 'จังหวัดตรัง'),
	('16', 'จังหวัดตราด'),
	('17', 'จังหวัดตาก'),
	('18', 'จังหวัดนครนายก'),
	('19', 'จังหวัดนครปฐม'),
	('20', 'จังหวัดนครพนม'),
	('21', 'จังหวัดนครราชสีมา'),
	('22', 'จังหวัดนครศรีธรรมราช'),
	('23', 'จังหวัดนครสวรรค์'),
	('24', 'จังหวัดนนทบุรี'),
	('25', 'จังหวัดนราธิวาส'),
	('26', 'จังหวัดน่าน'),
	('27', 'จังหวัดบึงกาฬ'),
	('28', 'จังหวัดบุรีรัมย์'),
	('29', 'จังหวัดปทุมธานี'),
	('30', 'จังหวัดประจวบคีรีขันธ์'),
	('31', 'จังหวัดปราจีนบุรี'),
	('32', 'จังหวัดปัตตานี'),
	('33', 'จังหวัดพระนครศรีอยุธยา'),
	('34', 'จังหวัดพะเยา'),
	('35', 'จังหวัดพังงา'),
	('36', 'จังหวัดพัทลุง'),
	('37', 'จังหวัดพิจิตร'),
	('38', 'จังหวัดพิษณุโลก'),
	('39', 'จังหวัดเพชรบุรี'),
	('40', 'จังหวัดเพชรบูรณ์'),
	('41', 'จังหวัดแพร่'),
	('42', 'จังหวัดภูเก็ต'),
	('43', 'จังหวัดมหาสารคาม'),
	('44', 'จังหวัดมุกดาหาร'),
	('45', 'จังหวัดแม่ฮ่องสอน'),
	('46', 'จังหวัดยโสธร'),
	('47', 'จังหวัดยะลา'),
	('48', 'จังหวัดร้อยเอ็ด'),
	('49', 'จังหวัดระนอง'),
	('50', 'จังหวัดระยอง'),
	('51', 'จังหวัดราชบุรี'),
	('52', 'จังหวัดลพบุรี'),
	('53', 'จังหวัดลำปาง'),
	('54', 'จังหวัดลำพูน'),
	('55', 'จังหวัดเลย'),
	('56', 'จังหวัดศรีสะเกษ'),
	('57', 'จังหวัดสกลนคร'),
	('58', 'จังหวัดสงขลา'),
	('59', 'จังหวัดสตูล'),
	('60', 'จังหวัดสมุทรปราการ'),
	('61', 'จังหวัดสมุทรสงคราม'),
	('62', 'จังหวัดสมุทรสาคร'),
	('63', 'จังหวัดสระแก้ว'),
	('64', 'จังหวัดสระบุรี'),
	('65', 'จังหวัดสิงห์บุรี'),
	('66', 'จังหวัดสุโขทัย'),
	('67', 'จังหวัดสุพรรณบุรี'),
	('68', 'จังหวัดสุราษฎร์ธานี'),
	('69', 'จังหวัดสุรินทร์'),
	('70', 'จังหวัดหนองคาย'),
	('71', 'จังหวัดหนองบัวลำภู'),
	('72', 'จังหวัดอ่างทอง'),
	('73', 'จังหวัดอำนาจเจริญ'),
	('74', 'จังหวัดอุดรธานี'),
	('75', 'จังหวัดอุตรดิตถ์'),
	('76', 'จังหวัดอุทัยธานี'),
	('77', 'จังหวัดอุบลราชธานี');");


        Schema::create('aq_users', function (Blueprint $table) {
            $table->bigIncrements('u_id')->primary();
            $table->string('u_facebook_id')->nullable();
            $table->string('u_google_id')->nullable()->unique();
            $table->string('u_name');
            $table->string('u_email')->unique()->nullable();
            $table->string('u_username')->unique()->nullable();
            //$table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->integer('u_points')->nullable();
            $table->tinyInteger('u_status')->default('1');
            $table->Enum('u_role_id',['T', 'S', 'A', 'M']);
            $table->unsignedBigInteger('rg_id')->nullable();
            $table->foreign('rg_id')->references('rg_id')->on('aq_regions');
            $table->string('u_avatar')->nullable();
            $table->string('u_redeem_token')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
        $password = Hash::make('a1rq');
        DB::statement("INSERT INTO `aq_users` (`u_id`, `u_facebook_id`, `u_google_id`, `u_name`, `u_email`, `u_username`, `password`, `u_points`, `u_status`, `u_role_id`, `rg_id`, `u_avatar`, `u_redeem_token`, `remember_token`, `created_at`, `updated_at`) VALUES (NULL, NULL, NULL, 'Admin', NULL, 'admin', '$password', NULL, '1', 'A', NULL, NULL, NULL, NULL, NULL, NULL);");

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aq_roles');
        Schema::dropIfExists('aq_regions');
        Schema::dropIfExists('aq_users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
