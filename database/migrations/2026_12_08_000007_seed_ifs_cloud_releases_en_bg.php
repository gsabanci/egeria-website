<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * IFS Cloud sürümlerinin İngilizce ve Bulgarca kayıtları (Türkçe kayıtlarla aynı slug).
 * Var olan (aynı slug + dil) kayıtlara dokunulmaz. Görsel, Türkçe kayıtlarla aynı dosyadır.
 * IFS'in Bulgarca sayfası olmadığı için Bulgarca kayıtlar da İngilizce IFS bültenine bağlanır.
 */
class SeedIfsCloudReleasesEnBg extends Migration
{
    private const SLUGS = ['ifs-cloud-26r2', 'ifs-cloud-26r1', 'ifs-cloud-25r2', 'ifs-cloud-25r1'];

    private const FACTSHEETS = [
        'ifs-cloud-26r2' => 'https://www.ifs.com/en/insights/assets/whats-new-in-ifs-cloud-26r2',
        'ifs-cloud-26r1' => 'https://www.ifs.com/en/insights/assets/ifs-cloud-26r1',
        'ifs-cloud-25r2' => 'https://www.ifs.com/en/insights/assets/what-new-in-ifs-cloud-25r2',
        'ifs-cloud-25r1' => 'https://www.ifs.com/en/insights/assets/whats-new-in-ifs-cloud-25r1',
    ];

    private function content(): array
    {
        return [
            'en' => [
                'ifs-cloud-26r2' => [
                    'title' => "What's New in IFS Cloud 26R2",
                    'release_label' => 'November 2026',
                    'summary' => '26R2 brings industrial AI into finance, supply chain, service and maintenance processes, '
                        . 'closing the gap between planning and execution.',
                    'intro' => '26R2 focuses on connecting commercial, operational, financial and sustainability processes. '
                        . 'AI moves into the most labour-intensive finance and procurement tasks, traceability extends to '
                        . 'production that happens outside your own facilities, and maintenance work only starts with the '
                        . 'right safety approval.',
                    'highlights' => [
                        ['area' => 'Supply Chain and Finance', 'title' => 'AI-assisted financial close',
                            'text' => 'Resolve exceptions instead of hunting for them, with advanced ledger matching, invoice automation, payment delay prediction and Copilot on financial data.'],
                        ['area' => 'Supply Chain and Finance', 'title' => 'End-to-end production traceability',
                            'text' => 'With first article inspection at the supplier, traceability reaches production that is not carried out in your own facilities.'],
                        ['area' => 'Service Management', 'title' => 'Commercial process control',
                            'text' => 'CRM-linked quotes, accurate tax calculation and contract revenue recognition aligned with IFRS 15.'],
                        ['area' => 'Service Management', 'title' => 'Planning, contractor and parts management',
                            'text' => 'Improvements in planning and dispatch, capacity that scales with employees and contractors, and simpler parts and repair processes.'],
                        ['area' => 'Asset Management', 'title' => 'Work safety',
                            'text' => 'Conflict checks, controlled permit extensions and strong traceability: no work starts without the right safety approval.'],
                        ['area' => 'Asset Management', 'title' => 'Contractor management and FMECA',
                            'text' => 'Contractor management in asset management, FMECA improvements and AI-assisted duplicate record detection.'],
                        ['area' => 'Aviation Maintenance', 'title' => 'A renewed Maintenix experience',
                            'text' => 'Engineering, change management, planning and fleet screens have been refreshed with clearer navigation and context-aware data entry; maintenance costs can be tracked as they occur.'],
                        ['area' => 'Sustainability', 'title' => 'IFS Forest Trace',
                            'text' => 'Deforestation due diligence data, integrations and reporting for EUDR in one place.'],
                    ],
                ],
                'ifs-cloud-26r1' => [
                    'title' => "What's New in IFS Cloud 26R1",
                    'release_label' => 'May 2026',
                    'summary' => '26R1 is designed for the moments when the plan meets reality on the ground: material readiness, '
                        . 'work permits and emissions management under control end to end.',
                    'intro' => 'Industrial operations often stall on small disconnects: a part that was not reserved, a work '
                        . 'permit not linked to the task, an emissions report rebuilt from spreadsheets. 26R1 focuses on '
                        . 'closing these gaps across ERP, enterprise asset management, service management, aviation '
                        . 'maintenance and sustainability, and adds IFS Zero to the platform.',
                    'highlights' => [
                        ['area' => 'Artificial Intelligence', 'title' => 'IFS.ai Operational Intelligence',
                            'text' => 'An add-on that turns scattered industrial data into a live, predictive view of operations, strengthening existing ERP, EAM, SCADA and historian systems.'],
                        ['area' => 'ERP and Manufacturing', 'title' => 'Configure, price, quote (CPQ)',
                            'text' => 'Guided selling, rule-based product configuration and commercial governance.'],
                        ['area' => 'ERP and Manufacturing', 'title' => 'First article inspection and MRP simulation',
                            'text' => 'Digitalisation of the AS9102C process, and testing of demand, supply and capacity scenarios without changing the live plan.'],
                        ['area' => 'Asset Management', 'title' => 'Work safety and contractor management',
                            'text' => 'Permits, requirements and tasks are linked, so checks happen before work starts. Contractor management is now also available in asset management.'],
                        ['area' => 'Asset Management', 'title' => 'Maintenance warehouse efficiency',
                            'text' => 'Wave and zone picking speeds up material preparation during intensive maintenance periods.'],
                        ['area' => 'Service Management', 'title' => 'Service projects and commercial agreements',
                            'text' => 'Long-running, project-type service work, and agreement management that keeps prices, entitlements and usage aligned with contract terms.'],
                        ['area' => 'Aviation Maintenance', 'title' => 'Automatic material reservation and repair library',
                            'text' => 'Automatic reservation across local stock, alternative parts and other locations; centralised, CAMO-approved repair references.'],
                        ['area' => 'Sustainability', 'title' => 'IFS Zero',
                            'text' => 'AI-based emissions management for asset-intensive industries to measure, report and reduce Scope 1, 2 and 3 emissions.'],
                        ['area' => 'Other', 'title' => 'Microsoft Teams integration',
                            'text' => 'Instant opportunity information from IFS Cloud CRM inside Teams, AI-generated meeting summaries and post-call notes.'],
                    ],
                ],
                'ifs-cloud-25r2' => [
                    'title' => "What's New in IFS Cloud 25R2",
                    'release_label' => 'October 2025',
                    'summary' => '25R2 introduces IFS Loops Digital Workers: AI agents that think, decide and act inside your workflows.',
                    'intro' => 'Alongside improvements across the core modules, 25R2 brings IFS Loops Digital Workers: industrial AI '
                        . 'agents that work across systems and become part of your workflows like a virtual team member. The '
                        . 'release focuses on three goals.',
                    'highlights' => [
                        ['area' => 'Artificial Intelligence', 'title' => 'IFS Loops Digital Workers',
                            'text' => 'AI agents that think, decide and act across systems, embedded directly in your workflows.'],
                        ['area' => 'Focus Areas', 'title' => 'Transformative growth',
                            'text' => 'Bringing new business models to life with digital workers and advanced capabilities.'],
                        ['area' => 'Focus Areas', 'title' => 'Autonomous operations',
                            'text' => 'Reducing costs, optimising resources and increasing efficiency with minimal human intervention.'],
                        ['area' => 'Focus Areas', 'title' => 'Profitable sustainability',
                            'text' => 'Building sustainable practices into the business model to create financial returns and long-term value.'],
                    ],
                ],
                'ifs-cloud-25r1' => [
                    'title' => "What's New in IFS Cloud 25R1",
                    'release_label' => '2025',
                    'summary' => '25R1 brings industrial AI innovations designed to solve complex problems and deliver measurable results.',
                    'intro' => 'IFS Cloud users get new capabilities with two major releases a year, and fixes and security '
                        . 'patches with monthly service updates. 25R1 focuses on industrial AI innovations designed to '
                        . 'solve complex problems and deliver measurable results.',
                    'highlights' => [
                        ['area' => 'Focus Areas', 'title' => 'Transformative growth',
                            'text' => 'Standing out in the market by embracing new ideas and business models with breakthrough technologies.'],
                        ['area' => 'Focus Areas', 'title' => 'Autonomous operations',
                            'text' => 'Reducing costs, optimising resources and increasing efficiency with minimal human intervention.'],
                        ['area' => 'Focus Areas', 'title' => 'Profitable sustainability',
                            'text' => 'Building sustainable practices into the business model to create financial returns and long-term value.'],
                    ],
                ],
            ],

            'bg' => [
                'ifs-cloud-26r2' => [
                    'title' => 'Новото в IFS Cloud 26R2',
                    'release_label' => 'Ноември 2026',
                    'summary' => '26R2 въвежда индустриалния изкуствен интелект във финансите, веригата за доставки, услугите '
                        . 'и поддръжката и скъсява разстоянието между планирането и изпълнението.',
                    'intro' => '26R2 се фокусира върху свързването на търговските, оперативните, финансовите процеси и '
                        . 'процесите за устойчивост. Изкуственият интелект навлиза в най-трудоемките задачи във финансите '
                        . 'и снабдяването, проследимостта обхваща и производството извън собствените ви обекти, а '
                        . 'работата по поддръжката започва само с правилното разрешение за безопасност.',
                    'highlights' => [
                        ['area' => 'Верига за доставки и финанси', 'title' => 'Финансово приключване с помощта на ИИ',
                            'text' => 'Решавайте изключенията, вместо да ги търсите, с разширено съпоставяне на счетоводни записи, автоматизация на фактури, прогнозиране на забавени плащания и Copilot върху финансовите данни.'],
                        ['area' => 'Верига за доставки и финанси', 'title' => 'Проследимост на производството от край до край',
                            'text' => 'С инспекцията на първия образец при доставчика проследимостта достига и до производството, което не се извършва във вашите обекти.'],
                        ['area' => 'Управление на услуги', 'title' => 'Контрол на търговските процеси',
                            'text' => 'Оферти, свързани с CRM, точно изчисляване на данъците и признаване на приходите по договори в съответствие с IFRS 15.'],
                        ['area' => 'Управление на услуги', 'title' => 'Планиране, подизпълнители и резервни части',
                            'text' => 'Подобрения в планирането и разпределението на задачите, капацитет, който расте със служители и подизпълнители, и по-прости процеси за части и ремонти.'],
                        ['area' => 'Управление на активи', 'title' => 'Безопасност при работа',
                            'text' => 'Проверки за конфликти, контролирано удължаване на разрешенията и пълна проследимост: никоя работа не започва без правилното разрешение за безопасност.'],
                        ['area' => 'Управление на активи', 'title' => 'Управление на подизпълнители и FMECA',
                            'text' => 'Управление на подизпълнители в управлението на активи, подобрения във FMECA и откриване на дублирани записи с помощта на ИИ.'],
                        ['area' => 'Поддръжка в авиацията', 'title' => 'Обновено изживяване в Maintenix',
                            'text' => 'Екраните за инженеринг, управление на промени, планиране и флот са обновени с по-ясна навигация и въвеждане на данни според контекста; разходите за поддръжка се следят в момента на възникването им.'],
                        ['area' => 'Устойчивост', 'title' => 'IFS Forest Trace',
                            'text' => 'Данни за дължимата грижа срещу обезлесяването, интеграции и отчети по EUDR на едно място.'],
                    ],
                ],
                'ifs-cloud-26r1' => [
                    'title' => 'Новото в IFS Cloud 26R1',
                    'release_label' => 'Май 2026',
                    'summary' => '26R1 е създадена за моментите, в които планът се среща с реалността на терен: подготовка на '
                        . 'материали, разрешения за работа и управление на емисиите под контрол от край до край.',
                    'intro' => 'Индустриалните операции често се затрудняват заради малки прекъсвания: незапазена резервна '
                        . 'част, разрешение за работа, което не е свързано със задачата, отчет за емисиите, събиран отново '
                        . 'от таблици. 26R1 се фокусира върху затварянето на тези празнини в ERP, управлението на активи, '
                        . 'управлението на услуги, поддръжката в авиацията и устойчивостта и добавя IFS Zero към платформата.',
                    'highlights' => [
                        ['area' => 'Изкуствен интелект', 'title' => 'IFS.ai Operational Intelligence',
                            'text' => 'Добавка, която превръща разпръснатите индустриални данни в жива, прогнозна картина на операциите и надгражда съществуващите ERP, EAM, SCADA и historian системи.'],
                        ['area' => 'ERP и производство', 'title' => 'Конфигуриране, ценообразуване, оферти (CPQ)',
                            'text' => 'Насочени продажби, конфигуриране на продукти по правила и търговско управление.'],
                        ['area' => 'ERP и производство', 'title' => 'Инспекция на първия образец и симулация на MRP',
                            'text' => 'Дигитализация на процеса AS9102C и тестване на сценарии за търсене, доставки и капацитет, без да се променя действащият план.'],
                        ['area' => 'Управление на активи', 'title' => 'Безопасност при работа и подизпълнители',
                            'text' => 'Разрешенията, изискванията и задачите са свързани, така че проверките се извършват преди началото на работата. Управлението на подизпълнители вече е налично и в управлението на активи.'],
                        ['area' => 'Управление на активи', 'title' => 'Ефективност на склада за поддръжка',
                            'text' => 'Комплектоването по вълни и зони ускорява подготовката на материали в натоварени периоди на поддръжка.'],
                        ['area' => 'Управление на услуги', 'title' => 'Сервизни проекти и търговски споразумения',
                            'text' => 'Дългосрочна сервизна работа от проектен тип и управление на споразумения, което поддържа цените, правата и потреблението в съответствие с условията на договора.'],
                        ['area' => 'Поддръжка в авиацията', 'title' => 'Автоматично резервиране на материали и библиотека за ремонти',
                            'text' => 'Автоматично резервиране от местната наличност, алтернативни части и други локации; централизирани ремонтни референции, одобрени от CAMO.'],
                        ['area' => 'Устойчивост', 'title' => 'IFS Zero',
                            'text' => 'Управление на емисиите, базирано на ИИ, за индустрии с интензивно използване на активи: измерване, отчитане и намаляване на емисиите от обхват 1, 2 и 3.'],
                        ['area' => 'Други', 'title' => 'Интеграция с Microsoft Teams',
                            'text' => 'Моментна информация за възможности от IFS Cloud CRM в Teams, резюмета на срещи, генерирани от ИИ, и бележки след разговорите.'],
                    ],
                ],
                'ifs-cloud-25r2' => [
                    'title' => 'Новото в IFS Cloud 25R2',
                    'release_label' => 'Октомври 2025',
                    'summary' => '25R2 представя IFS Loops Digital Workers: агенти с изкуствен интелект, които мислят, решават '
                        . 'и действат в рамките на работните ви процеси.',
                    'intro' => 'Освен подобренията в основните модули, 25R2 носи IFS Loops Digital Workers: индустриални '
                        . 'агенти с изкуствен интелект, които работят между системите и стават част от работните процеси '
                        . 'като виртуален член на екипа. Версията се фокусира върху три цели.',
                    'highlights' => [
                        ['area' => 'Изкуствен интелект', 'title' => 'IFS Loops Digital Workers',
                            'text' => 'Агенти с изкуствен интелект, които мислят, решават и действат между системите и са вградени директно в работните процеси.'],
                        ['area' => 'Фокусни области', 'title' => 'Трансформиращ растеж',
                            'text' => 'Реализиране на нови бизнес модели с дигитални работници и разширени възможности.'],
                        ['area' => 'Фокусни области', 'title' => 'Автономни операции',
                            'text' => 'Намаляване на разходите, оптимизиране на ресурсите и повишаване на ефективността с минимална човешка намеса.'],
                        ['area' => 'Фокусни области', 'title' => 'Печеливша устойчивост',
                            'text' => 'Вграждане на устойчиви практики в бизнес модела за постигане на финансова възвращаемост и дългосрочна стойност.'],
                    ],
                ],
                'ifs-cloud-25r1' => [
                    'title' => 'Новото в IFS Cloud 25R1',
                    'release_label' => '2025',
                    'summary' => '25R1 носи иновации в индустриалния изкуствен интелект, създадени да решават сложни проблеми '
                        . 'и да постигат измерими резултати.',
                    'intro' => 'Потребителите на IFS Cloud получават нови възможности с две основни версии годишно, а '
                        . 'корекции и актуализации за сигурност – с месечни сервизни обновления. 25R1 се фокусира върху '
                        . 'иновации в индустриалния изкуствен интелект, създадени да решават сложни проблеми и да '
                        . 'постигат измерими резултати.',
                    'highlights' => [
                        ['area' => 'Фокусни области', 'title' => 'Трансформиращ растеж',
                            'text' => 'Открояване на пазара чрез възприемане на нови идеи и бизнес модели с пробивни технологии.'],
                        ['area' => 'Фокусни области', 'title' => 'Автономни операции',
                            'text' => 'Намаляване на разходите, оптимизиране на ресурсите и повишаване на ефективността с минимална човешка намеса.'],
                        ['area' => 'Фокусни области', 'title' => 'Печеливша устойчивост',
                            'text' => 'Вграждане на устойчиви практики в бизнес модела за постигане на финансова възвращаемост и дългосрочна стойност.'],
                    ],
                ],
            ],
        ];
    }

    public function up()
    {
        $now = now();
        foreach ($this->content() as $lang => $releases) {
            foreach ($releases as $slug => $r) {
                if (DB::table('releases')->where('slug', $slug)->where('lang_code', $lang)->whereNull('deleted_at')->exists()) {
                    continue;
                }
                // sürüm adı, sıra ve görsel Türkçe kayıttan alınır
                $tr = DB::table('releases')->where('slug', $slug)->where('lang_code', 'tr')->first();
                $image = $tr ? $tr->image : null;
                if ($image && !File::exists(storage_path('app/public/industry_photos/' . $image))) {
                    $image = null;
                }

                DB::table('releases')->insert([
                    'release_guid' => (string) Str::uuid(),
                    'lang_code' => $lang,
                    'version' => strtoupper(str_replace('ifs-cloud-', '', $slug)),
                    'slug' => $slug,
                    'title' => $r['title'],
                    'release_label' => $r['release_label'],
                    'summary' => $r['summary'],
                    'intro' => $r['intro'],
                    'highlights' => json_encode($r['highlights'], JSON_UNESCAPED_UNICODE),
                    'image' => $image,
                    'factsheet_url' => self::FACTSHEETS[$slug],
                    'queue' => $tr ? $tr->queue : array_search($slug, self::SLUGS) + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down()
    {
        DB::table('releases')->whereIn('lang_code', ['en', 'bg'])->whereIn('slug', self::SLUGS)->delete();
    }
}
