<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * IFS Cloud sürümleri (25R1, 25R2, 26R1, 26R2 ...): liste ve detay sayfaları.
 * Her dil ayrı kayıttır (lang_code); aynı sürümün dilleri aynı slug'ı kullanır.
 * Sayfadaki sabit yazılar Admin > Statik Metinler'den düzenlenir.
 */
class CreateReleasesTable extends Migration
{
    private const TEXTS = [
        ['surumler-baslik', 'Sürümler - Sayfa Başlığı', ['tr' => 'IFS Cloud Sürümleri', 'en' => 'IFS Cloud Releases', 'bg' => 'Версии на IFS Cloud']],
        ['surumler-aciklama', 'Sürümler - Sayfa Açıklaması', [
            'tr' => 'IFS Cloud yılda iki ana sürümle gelişiyor. Her sürümün getirdiği yenilikleri ve işletmenize katkılarını keşfedin.',
            'en' => 'IFS Cloud evolves with two major releases a year. Explore what each release brings and how it benefits your business.',
            'bg' => 'IFS Cloud се развива с две основни версии годишно. Разгледайте какво носи всяка версия и как помага на вашия бизнес.',
        ]],
        ['surum-oku', 'Sürümler - Kart Butonu', ['tr' => 'Yenilikleri inceleyin', 'en' => "Explore what's new", 'bg' => 'Вижте новостите']],
        ['surum-one-cikanlar', 'Sürümler - Öne Çıkanlar Başlığı', ['tr' => 'Öne Çıkan Yenilikler', 'en' => 'Key Highlights', 'bg' => 'Основни новости']],
        ['surum-bu-sayfa', 'Sürümler - İncelenen Sürüm Etiketi', ['tr' => 'Şu an incelediğiniz sürüm', 'en' => "You're viewing this release", 'bg' => 'Разглеждате тази версия']],
        ['surum-bulten', 'Sürümler - IFS Bülteni Butonu', ['tr' => 'IFS bültenini görüntüle', 'en' => 'View the IFS fact sheet', 'bg' => 'Вижте информационния лист на IFS']],
    ];

    public function up()
    {
        if (!Schema::hasTable('releases')) {
            Schema::create('releases', function (Blueprint $t) {
                $t->id();
                $t->uuid('release_guid')->unique();
                $t->string('lang_code', 5)->index();
                $t->string('version', 30);
                $t->string('slug', 120)->index();
                $t->string('title');
                $t->string('release_label', 60)->nullable();
                $t->text('summary')->nullable();
                $t->text('intro')->nullable();
                $t->longText('highlights')->nullable();
                $t->string('image')->nullable();
                $t->string('factsheet_url', 500)->nullable();
                $t->integer('queue')->default(0);
                $t->boolean('is_active')->default(true);
                $t->timestamps();
                $t->softDeletes();
            });
        }

        $now = now();
        foreach (self::TEXTS as [$key, $label, $values]) {
            foreach ($values as $lang => $value) {
                if (!DB::table('static_texts')->where('key', $key)->where('lang_code', $lang)->exists()) {
                    DB::table('static_texts')->insert([
                        'key' => $key, 'label' => $label, 'value' => $value, 'lang_code' => $lang,
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        DB::table('static_texts')->whereIn('key', array_column(self::TEXTS, 0))->delete();
        Schema::dropIfExists('releases');
    }
}
