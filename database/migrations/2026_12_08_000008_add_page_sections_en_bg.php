<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * IFS Cloud ve IFS.ai sayfalarının İngilizce ve Bulgarca bölümlü içerikleri.
 * - Bölümler yalnızca o kayıtta henüz bölüm yoksa yazılır (panelden girilmiş içerik korunur).
 * - Başlık ve alt başlık yalnızca başlık beklenen eski değerdeyse güncellenir; eski değerler
 *   sections['_previous'] içinde saklanır ve geri alındığında yerine konur.
 */
class AddPageSectionsEnBg extends Migration
{
    private const OLD_TITLES = [
        'ifs-cloud' => ['en' => 'IFS Cloud', 'bg' => 'IFS Cloud'],
        'ifsai' => ['en' => 'Transform Your Business with IFS.ai', 'bg' => 'Трансформирайте бизнеса си с IFS.ai'],
    ];

    private function pages(): array
    {
        return [
            'ifs-cloud' => [
                'en' => [
                    'first_title' => 'Your Entire Operation on One Platform with IFS Cloud',
                    'first_title_subtitle' => 'Bring ERP, asset management and field service together on a single AI-powered '
                        . 'cloud platform. With 19 years of IFS experience, Egeria is with you from analysis to go-live.',
                    'sections' => [
                        'lead' => 'When production, service, finance and supply chain teams work in different systems, data gets '
                            . 'scattered, reports arrive late and decisions rely on guesswork. IFS Cloud brings all of these '
                            . 'processes together in a single data model, and its embedded AI, IFS.ai, turns that data into '
                            . 'predictions and recommendations. The result: less manual work and faster, more reliable decisions.',
                        'why' => [
                            'title' => 'Why IFS Cloud?',
                            'items' => [
                                ['title' => 'One platform, one source of data',
                                    'text' => 'Enterprise Resource Planning (ERP), Enterprise Asset Management (EAM) and Field '
                                        . 'Service Management (FSM) run on the same platform. Integration costs and duplicate data '
                                        . 'disappear, and every team works with the same up-to-date information.'],
                                ['title' => 'AI inside your business processes',
                                    'text' => 'IFS.ai is not a separate tool; it works within your processes. It predicts failures '
                                        . 'before they happen, schedules field teams optimally and makes recommendations for '
                                        . 'demand and inventory.'],
                                ['title' => 'Always current, flexible infrastructure',
                                    'text' => 'Use the innovations delivered in two major releases a year without large migration '
                                        . 'projects. Run IFS Cloud in the cloud or on your own servers; the functionality and '
                                        . 'experience stay the same.'],
                            ],
                        ],
                        'features' => [
                            'title' => 'Outcome-Focused Capabilities',
                            'link_text' => 'Explore the solution',
                            'items' => [
                                ['service' => 'valik-yasam-dongusu-yonetimi', 'title' => 'Enterprise Asset Management (EAM)',
                                    'text' => 'Reduce unplanned downtime. Plan maintenance around the real condition of your assets '
                                        . 'rather than the moment of failure, and increase asset life and work safety.'],
                                ['service' => 'servis-yonetimi', 'title' => 'Field Service Management (FSM)',
                                    'text' => 'Send the right technician with the right part to the right job, first time. Cut service '
                                        . 'costs and raise customer satisfaction with smart scheduling and route optimisation.'],
                                ['service' => 'uretim', 'title' => 'Enterprise Resource Planning (ERP)',
                                    'text' => 'Manage finance, manufacturing, supply chain, projects and human resources end to end, '
                                        . 'and follow the whole journey from order to delivery on one screen.'],
                                ['service' => 'surdurulebilirlik', 'title' => 'Sustainability Management',
                                    'text' => 'Measure, report and reduce your carbon footprint with operational data, and make '
                                        . 'sustainability goals part of your everyday business processes.'],
                            ],
                        ],
                        'whats_new' => [
                            'is_active' => true,
                            'heading' => "What's New in IFS Cloud",
                            'version' => '26R2',
                            'release_label' => 'November 2026',
                            'title' => 'IFS Cloud 26R2: Industrial AI in more processes',
                            'text' => 'The 26R2 release brings industrial AI into finance, supply chain, service and maintenance '
                                . 'processes. By connecting commercial, operational, financial and sustainability processes, it '
                                . 'closes the gap between planning and execution.',
                            'highlights' => [
                                'AI-assisted financial close: ledger matching, invoice automation and payment delay prediction',
                                'End-to-end production traceability and supplier first article inspection',
                                'Work safety in maintenance: conflict checks and controlled permit extensions',
                                'CRM-linked quotes and IFRS 15-compliant revenue recognition in service management',
                                'EUDR compliance data in one place with IFS Forest Trace',
                            ],
                            'button_text' => "Explore what's new",
                            'button_url' => '/ifs-cloud-surumleri/ifs-cloud-26r2',
                            'image' => null,
                        ],
                    ],
                ],
                'bg' => [
                    'first_title' => 'Цялата ви дейност на една платформа с IFS Cloud',
                    'first_title_subtitle' => 'Обединете ERP, управлението на активи и мобилните услуги в една облачна платформа '
                        . 'с изкуствен интелект. С 19 години опит с IFS, Egeria е до вас от анализа до внедряването.',
                    'sections' => [
                        'lead' => 'Когато екипите по производство, услуги, финанси и снабдяване работят в различни системи, '
                            . 'данните се разпръскват, отчетите закъсняват, а решенията се основават на предположения. IFS Cloud '
                            . 'обединява всички тези процеси в един модел на данните, а вграденият изкуствен интелект IFS.ai '
                            . 'превръща тези данни в прогнози и препоръки. Резултатът: по-малко ръчна работа и по-бързи, '
                            . 'по-надеждни решения.',
                        'why' => [
                            'title' => 'Защо IFS Cloud?',
                            'items' => [
                                ['title' => 'Една платформа, едни данни',
                                    'text' => 'Планирането на ресурсите (ERP), управлението на активи (EAM) и управлението на '
                                        . 'мобилните услуги (FSM) работят на една и съща платформа. Разходите за интеграция и '
                                        . 'дублираните данни изчезват, а всеки екип работи с една и съща актуална информация.'],
                                ['title' => 'Изкуствен интелект в бизнес процесите',
                                    'text' => 'IFS.ai не е отделен инструмент, а работи в самите процеси: предвижда повреди, '
                                        . 'преди да настъпят, планира оптимално мобилните екипи и дава препоръки за търсенето '
                                        . 'и наличностите.'],
                                ['title' => 'Винаги актуална, гъвкава инфраструктура',
                                    'text' => 'Използвайте новостите от двете основни версии годишно без големи проекти за '
                                        . 'миграция. Работете с IFS Cloud в облака или на собствените си сървъри – '
                                        . 'функционалността и изживяването остават същите.'],
                            ],
                        ],
                        'features' => [
                            'title' => 'Възможности, насочени към резултати',
                            'link_text' => 'Разгледайте решението',
                            'items' => [
                                ['service' => 'valik-yasam-dongusu-yonetimi', 'title' => 'Управление на активи (EAM)',
                                    'text' => 'Намалете непланираните престои. Планирайте поддръжката според реалното състояние на '
                                        . 'активите, а не в момента на повредата, и увеличете живота им и безопасността при работа.'],
                                ['service' => 'servis-yonetimi', 'title' => 'Управление на мобилни услуги (FSM)',
                                    'text' => 'Изпращайте правилния техник с правилната част към правилната задача още от първия път. '
                                        . 'Намалете разходите за услуги и повишете удовлетвореността на клиентите с интелигентно '
                                        . 'планиране и оптимизация на маршрутите.'],
                                ['service' => 'uretim', 'title' => 'Планиране на ресурсите (ERP)',
                                    'text' => 'Управлявайте финансите, производството, веригата за доставки, проектите и човешките '
                                        . 'ресурси от край до край и следете целия път от поръчката до доставката на един екран.'],
                                ['service' => 'surdurulebilirlik', 'title' => 'Управление на устойчивостта',
                                    'text' => 'Измервайте, отчитайте и намалявайте въглеродния си отпечатък с оперативни данни и '
                                        . 'превърнете целите за устойчивост в част от ежедневните бизнес процеси.'],
                            ],
                        ],
                        'whats_new' => [
                            'is_active' => true,
                            'heading' => 'Новото в IFS Cloud',
                            'version' => '26R2',
                            'release_label' => 'Ноември 2026',
                            'title' => 'IFS Cloud 26R2: Индустриален ИИ в повече процеси',
                            'text' => 'Версия 26R2 въвежда индустриалния изкуствен интелект във финансите, веригата за доставки, '
                                . 'услугите и поддръжката. Като свързва търговските, оперативните, финансовите процеси и '
                                . 'процесите за устойчивост, тя скъсява разстоянието между планирането и изпълнението.',
                            'highlights' => [
                                'Финансово приключване с ИИ: съпоставяне на записи, автоматизация на фактури и прогноза за забавени плащания',
                                'Проследимост на производството от край до край и инспекция на първия образец при доставчика',
                                'Безопасност при поддръжката: проверки за конфликти и контролирано удължаване на разрешенията',
                                'Оферти, свързани с CRM, и признаване на приходите по IFRS 15 в управлението на услуги',
                                'Данни за съответствие с EUDR на едно място с IFS Forest Trace',
                            ],
                            'button_text' => 'Вижте новостите',
                            'button_url' => '/ifs-cloud-surumleri/ifs-cloud-26r2',
                            'image' => null,
                        ],
                    ],
                ],
            ],

            'ifsai' => [
                'en' => [
                    'first_title' => 'Industrial AI, Right Inside Your Business Processes',
                    'first_title_subtitle' => 'IFS.ai turns your data in IFS Cloud into predictions, recommendations and automated '
                        . 'actions. Apply AI to your real business scenarios, at the right points, with Egeria.',
                    'sections' => [
                        'lead' => 'General-purpose AI tools do not know your company\'s assets, orders or teams. IFS.ai is fully '
                            . 'integrated with IFS Cloud and produces insights tailored to you from your own data: it shows the '
                            . 'maintenance planner the risk of failure, the buyer a supply delay and the finance specialist '
                            . 'unmatched records, right on their own screens. There is no need to switch to a separate tool; '
                            . 'IFS.ai lives inside the screens you already use.',
                        'how' => [
                            'title' => 'How Does IFS.ai Work?',
                            'intro' => 'IFS.ai consists of three layers. Data flows from the bottom up; each layer adds value to the '
                                . 'one below, and the result appears on the user\'s screen as a recommendation or an automated action.',
                            'rail' => 'IFS Cloud',
                            'layers' => [
                                ['title' => 'Data Foundation',
                                    'text' => 'Data from enterprise systems, IoT devices and external sources is unified in one place '
                                        . 'and flows in real time. Data silos disappear, and the entire operation can be monitored '
                                        . 'transparently and accurately.',
                                    'tags' => ['ERP records', 'IoT and sensors', 'External data sources']],
                                ['title' => 'Governance and Orchestration',
                                    'text' => 'This layer bridges the data foundation and the user experience: it brings together all '
                                        . 'AI services and models and runs them fully integrated with the application. Thanks to its '
                                        . 'modular design, services are easy to update and new technologies are adopted quickly.',
                                    'tags' => ['AI services', 'Machine learning', 'Modular design']],
                                ['title' => 'AI-Powered Experience',
                                    'text' => 'Results appear as role-specific insights in an intuitive interface fed with real-time '
                                        . 'data. Copilot guides you to the best recommendations without requiring technical '
                                        . 'expertise, so decisions get faster.',
                                    'tags' => ['Copilot', 'Role-specific insights', 'Real-time updates']],
                            ],
                            'outcome' => [
                                'title' => 'The result: automation and continuous improvement',
                                'text' => 'Repetitive work gets automated and bottlenecks become visible early. The more IFS.ai is used, '
                                    . 'the more it learns from your operations and the more accurate its recommendations become.',
                            ],
                        ],
                        'capabilities' => [
                            'title' => 'What Can You Do with IFS.ai?',
                            'example_label' => 'Example',
                            'items' => [
                                ['icon' => 'content', 'title' => 'Content Generation',
                                    'text' => 'In tasks such as creating orders or answering questions, IFS.ai generates content in '
                                        . 'the background, reducing manual workload and lost time.',
                                    'example' => 'Automated order entry'],
                                ['icon' => 'recommend', 'title' => 'Recommendations',
                                    'text' => 'See the right next step with real-time recommendations based on internal and external '
                                        . 'data; teams make faster and safer decisions.',
                                    'example' => 'Alternative supplier in procurement'],
                                ['icon' => 'knowledge', 'title' => 'The Right Information, to the Right People',
                                    'text' => 'IFS.ai extracts the information needed from your IFS Cloud data and delivers it to the '
                                        . 'right people at the right time; teams stay up to date and focus on their priorities.',
                                    'example' => 'Status summary for the planner'],
                                ['icon' => 'anomaly', 'title' => 'Anomaly Detection',
                                    'text' => 'IFS.ai continuously monitors performance and spots deviations from defined norms early, '
                                        . 'so you can step in before operations are disrupted.',
                                    'example' => 'Rising vibration before a failure'],
                                ['icon' => 'optimize', 'title' => 'Optimisation',
                                    'text' => 'Create the best plan with built-in optimisation; IFS.ai also takes factors such as '
                                        . 'safety and sustainability into account.',
                                    'example' => 'Daily routes for field teams'],
                                ['icon' => 'forecast', 'title' => 'Forecasting and Simulation',
                                    'text' => 'Run multiple scenarios with internal and external data and anticipate future trends; '
                                        . 'prepare for challenges and opportunities in advance.',
                                    'example' => 'Impact of a new order on the production plan'],
                            ],
                        ],
                        'why' => [
                            'title' => 'What Does IFS.ai Change?',
                            'items' => [
                                ['title' => 'Data-driven decisions',
                                    'text' => 'Rely on current data rather than intuition. Predictive analytics let you see risks before '
                                        . 'they materialise and plan your resources accordingly.'],
                                ['title' => 'Less manual work, higher productivity',
                                    'text' => 'Repetitive checks and data entry decrease, and teams spend their time on customers and '
                                        . 'value-adding work. Downtime shortens and first-time fix rates rise.'],
                                ['title' => 'A tangible contribution to sustainability goals',
                                    'text' => 'Reduce your carbon footprint measurably by monitoring energy use, asset performance and '
                                        . 'waste, and make sustainability data across the supply chain visible.'],
                            ],
                        ],
                    ],
                ],
                'bg' => [
                    'first_title' => 'Индустриален изкуствен интелект в самите бизнес процеси',
                    'first_title_subtitle' => 'IFS.ai превръща данните ви в IFS Cloud в прогнози, препоръки и автоматизирани '
                        . 'действия. С Egeria прилагате изкуствения интелект в реалните си бизнес сценарии точно там, където е нужен.',
                    'sections' => [
                        'lead' => 'Инструментите с изкуствен интелект с общо предназначение не познават активите, поръчките и '
                            . 'екипите на вашата компания. IFS.ai е напълно интегриран с IFS Cloud и създава персонализирани '
                            . 'анализи от собствените ви данни: показва на планиращия поддръжката риска от повреда, на '
                            . 'снабдителя – забавяне на доставка, а на финансовия специалист – несъпоставени записи, директно '
                            . 'на собствения им екран. Не е нужно да преминавате към отделен инструмент – IFS.ai е в екраните, '
                            . 'с които вече работите.',
                        'how' => [
                            'title' => 'Как работи IFS.ai?',
                            'intro' => 'IFS.ai се състои от три слоя. Данните текат отдолу нагоре; всеки слой добавя стойност към '
                                . 'предходния, а резултатът се появява на екрана на потребителя като препоръка или автоматизирано действие.',
                            'rail' => 'IFS Cloud',
                            'layers' => [
                                ['title' => 'Основа от данни',
                                    'text' => 'Данните от корпоративни системи, IoT устройства и външни източници се обединяват на '
                                        . 'едно място и текат в реално време. Изолираните масиви от данни изчезват, а цялата '
                                        . 'дейност може да се следи прозрачно и точно.',
                                    'tags' => ['ERP записи', 'IoT и сензори', 'Външни източници']],
                                ['title' => 'Управление и оркестрация',
                                    'text' => 'Този слой свързва основата от данни с потребителското изживяване: обединява всички '
                                        . 'услуги и модели с изкуствен интелект и ги изпълнява напълно интегрирано с приложението. '
                                        . 'Благодарение на модулната структура услугите се обновяват лесно, а новите технологии '
                                        . 'се възприемат бързо.',
                                    'tags' => ['ИИ услуги', 'Машинно обучение', 'Модулна структура']],
                                ['title' => 'Изживяване с изкуствен интелект',
                                    'text' => 'Резултатите се показват като анализи според ролята ви в интуитивен интерфейс, захранван '
                                        . 'с данни в реално време. Copilot ви насочва към най-подходящите препоръки, без да изисква '
                                        . 'технически познания, и решенията се вземат по-бързо.',
                                    'tags' => ['Copilot', 'Анализи според ролята', 'Информация в реално време']],
                            ],
                            'outcome' => [
                                'title' => 'Резултатът: автоматизация и непрекъснато подобрение',
                                'text' => 'Повтарящата се работа се автоматизира, а тесните места стават видими отрано. Колкото повече '
                                    . 'се използва IFS.ai, толкова повече се учи от операциите ви и толкова по-точни стават препоръките му.',
                            ],
                        ],
                        'capabilities' => [
                            'title' => 'Какво можете да правите с IFS.ai?',
                            'example_label' => 'Пример',
                            'items' => [
                                ['icon' => 'content', 'title' => 'Генериране на съдържание',
                                    'text' => 'При задачи като създаване на поръчки или отговаряне на въпроси IFS.ai генерира '
                                        . 'съдържание във фонов режим и намалява ръчната работа и загубеното време.',
                                    'example' => 'Автоматизирано въвеждане на поръчки'],
                                ['icon' => 'recommend', 'title' => 'Препоръки',
                                    'text' => 'Вижте правилната следваща стъпка с препоръки в реално време, основани на вътрешни и '
                                        . 'външни данни; екипите вземат по-бързи и по-сигурни решения.',
                                    'example' => 'Алтернативен доставчик при снабдяването'],
                                ['icon' => 'knowledge', 'title' => 'Точната информация за точните хора',
                                    'text' => 'IFS.ai извлича нужната информация от данните ви в IFS Cloud и я предоставя на точните '
                                        . 'хора в точния момент; екипите са в течение и се съсредоточават върху приоритетите си.',
                                    'example' => 'Обобщение на състоянието за планиращия'],
                                ['icon' => 'anomaly', 'title' => 'Откриване на аномалии',
                                    'text' => 'IFS.ai следи непрекъснато показателите и рано забелязва отклонения от зададените норми, '
                                        . 'така че да се намесите, преди работата да бъде нарушена.',
                                    'example' => 'Повишени вибрации преди повреда'],
                                ['icon' => 'optimize', 'title' => 'Оптимизация',
                                    'text' => 'Създайте най-добрия план с вградената оптимизация; IFS.ai отчита и фактори като '
                                        . 'безопасността и устойчивостта.',
                                    'example' => 'Дневни маршрути на мобилните екипи'],
                                ['icon' => 'forecast', 'title' => 'Прогнози и симулации',
                                    'text' => 'Изпълнявайте няколко сценария с вътрешни и външни данни и предвиждайте бъдещите '
                                        . 'тенденции; подгответе се предварително за предизвикателства и възможности.',
                                    'example' => 'Влияние на нова поръчка върху производствения план'],
                            ],
                        ],
                        'why' => [
                            'title' => 'Какво променя IFS.ai?',
                            'items' => [
                                ['title' => 'Решения, основани на данни',
                                    'text' => 'Разчитайте на актуални данни, а не на интуиция. Прогнозните анализи ви позволяват да '
                                        . 'видите рисковете, преди да настъпят, и да планирате ресурсите си според тях.'],
                                ['title' => 'По-малко ръчна работа, по-висока производителност',
                                    'text' => 'Повтарящите се проверки и въвеждането на данни намаляват, а екипите отделят времето '
                                        . 'си за клиентите и за работа с добавена стойност. Престоите се съкращават, а делът на '
                                        . 'отстраняване от първия път расте.'],
                                ['title' => 'Осезаем принос към целите за устойчивост',
                                    'text' => 'Намалете измеримо въглеродния си отпечатък, като следите потреблението на енергия, '
                                        . 'работата на активите и отпадъците, и направете данните за устойчивост във веригата за '
                                        . 'доставки видими.'],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public function up()
    {
        foreach ($this->pages() as $slug => $langs) {
            foreach ($langs as $lang => $page) {
                $row = DB::table('services')->where('slug', $slug)->where('lang_code', $lang)->first();
                if (!$row || !empty(json_decode((string) $row->sections, true))) {
                    continue; // kayıt yok ya da bölümleri zaten panelden girilmiş
                }

                $sections = $page['sections'];
                $update = [];
                if ($row->first_title === self::OLD_TITLES[$slug][$lang]) {
                    $sections['_previous'] = [
                        'first_title' => $row->first_title,
                        'first_title_subtitle' => $row->first_title_subtitle,
                    ];
                    $update['first_title'] = $page['first_title'];
                    $update['first_title_subtitle'] = $page['first_title_subtitle'];
                }
                $update['sections'] = json_encode($sections, JSON_UNESCAPED_UNICODE);
                DB::table('services')->where('id', $row->id)->update($update);
            }
        }
    }

    public function down()
    {
        foreach ($this->pages() as $slug => $langs) {
            foreach ($langs as $lang => $page) {
                $row = DB::table('services')->where('slug', $slug)->where('lang_code', $lang)->first();
                if (!$row) {
                    continue;
                }
                $sections = json_decode((string) $row->sections, true) ?: [];
                $update = ['sections' => null];
                if ($row->first_title === $page['first_title'] && isset($sections['_previous'])) {
                    $update['first_title'] = $sections['_previous']['first_title'];
                    $update['first_title_subtitle'] = $sections['_previous']['first_title_subtitle'];
                }
                DB::table('services')->where('id', $row->id)->update($update);
            }
        }
    }
}
