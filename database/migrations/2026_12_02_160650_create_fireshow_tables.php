<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        // Дополняем стандартную таблицу users полями под роль, телефон и brute force
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['client', 'admin'])->default('client')->after('password');
            }
            if (!Schema::hasColumn('users', 'failed_attempts')) {
                $table->unsignedTinyInteger('failed_attempts')->default(0)->after('role');
            }
            if (!Schema::hasColumn('users', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('failed_attempts');
            }
        });

        // 1:1 Профиль пользователя
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('city', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Каталог шоу-программ
        Schema::create('shows', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description');
            $table->unsignedInteger('duration_min');
            $table->unsignedTinyInteger('artists_count')->default(1);
            $table->decimal('price', 10, 2);
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // Дополнительные услуги
        Schema::create('extras', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });

        // Заявки клиентов
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('show_id')->constrained('shows')->cascadeOnDelete();
            $table->string('client_name', 150);
            $table->string('client_phone', 20);
            $table->dateTime('event_date');
            $table->string('address', 255);
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['Создана', 'Подтверждена', 'В работе', 'Выполнена', 'Отменена'])->default('Создана');
            $table->timestamps();
        });

        // M:N Связь заявок и доп. услуг
        Schema::create('order_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('extra_id')->constrained('extras')->cascadeOnDelete();
        });

        // Журнал действий и безопасности
        Schema::create('order_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('event', 255);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        // Сразу заполняем начальными данными (админ, 3 шоу-программы и 3 доп. услуги)
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Администратор ПироСПЕЦиЯ',
            'email' => 'admin@pirospeciya.ru',
            'phone' => '+7 (913) 702-21-12',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('user_profiles')->insert([
            'user_id' => $adminId,
            'city' => 'Новосибирск',
            'notes' => 'Главный администратор проекта',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('shows')->insert([
            [
                'title' => 'Тяжелый дым',
                'description' => 'Окунуться в сказочную атмосферу поможет тяжелый дым. Идеально для первого танца молодожёнов.',
                'duration_min' => 5,
                'artists_count' => 1,
                'price' => 11000.00,
                'image' => 'images/heavysmoke.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Пиротехническая вертушка',
                'description' => 'Эффектное вращающееся огненно-искровое колесо для кульминации праздника и фотосессии.',
                'duration_min' => 2,
                'artists_count' => 1,
                'price' => 4500.00,
                'image' => 'images/Pyrotechnicpinwheel.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Огненное шоу',
                'description' => 'Выступление артистов оригинального жанра с исполнением трюков кручения огненного реквизита под музыкальное сопровождение.',
                'duration_min' => 15,
                'artists_count' => 3,
                'price' => 12000.00,
                'image' => 'images/fireshow.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('extras')->insert([
            ['title' => 'Пиротехнические фонтаны', 'price' => 3000.00, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Огненные буквы / сердце', 'price' => 4500.00, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Цветной дневной дым', 'price' => 2000.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('order_logs');
        Schema::dropIfExists('order_extras');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('extras');
        Schema::dropIfExists('shows');
        Schema::dropIfExists('user_profiles');
    }
};
