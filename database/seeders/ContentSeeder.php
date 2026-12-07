<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Initial Madad content: categories, campaigns, services and slider.
 *
 * Campaign goals are estimates built from unit costs published by
 * humanitarian organisations (see the "basis" of each campaign below).
 * Images are freely licensed photos from Wikimedia Commons; their
 * attribution is listed in config/photo_credits.php.
 *
 * Safe to run more than once: records are matched by their English title.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach ($this->categories() as $key => $title) {
            $categories[$key] = Category::firstOrCreate(['title->en' => $title['en']], ['title' => $title]);
        }

        foreach ($this->campaigns() as $data) {
            $campaign = Campaign::firstOrNew(['title->en' => $data['title']['en']]);
            $campaign->fill([
                'title' => $data['title'],
                'content' => $data['content'],
                'goal' => $data['goal'],
                'status' => 'active',
                'category_id' => $categories[$data['category']]->id,
            ])->save();

            $campaign->image()->updateOrCreate([], ['path' => $data['image']]);

            foreach ($data['gallery'] ?? [] as $path) {
                $campaign->gallery()->firstOrCreate(['path' => $path, 'type' => 'gallery']);
            }
        }

        foreach ($this->services() as $data) {
            Service::firstOrNew(['title->en' => $data['title']['en']])->fill($data)->save();
        }

        // Keep an image the admin already uploaded.
        Setting::firstOrCreate(['key' => 'about_image'], ['value' => 'uploads/settings/madad-about.jpg']);

        foreach ($this->sliders() as $data) {
            $image = $data['image'];
            unset($data['image']);
            $slider = Slider::firstOrNew(['title->en' => $data['title']['en']]);
            $slider->fill($data)->save();
            $slider->image()->updateOrCreate([], ['path' => $image]);
        }
    }

    private function categories(): array
    {
        return [
            'food' => ['en' => 'Food', 'ar' => 'غذاء'],
            'water' => ['en' => 'Water', 'ar' => 'مياه'],
            'shelter' => ['en' => 'Shelter', 'ar' => 'إيواء'],
            'education' => ['en' => 'Education', 'ar' => 'تعليم'],
            'health' => ['en' => 'Health & Nutrition', 'ar' => 'صحة وتغذية'],
        ];
    }

    private function campaigns(): array
    {
        return [
            [
                'category' => 'food',
                'goal' => 24000,
                'image' => 'uploads/campaigns/madad-food.jpg',
                'gallery' => ['uploads/campaigns/madad-food-2.jpg'],
                // Basis: WFP cut its monthly cash assistance for families in Gaza to 750 shekels (~$240), Oct 2026.
                'title' => [
                    'ar' => 'سلة غذاء لعائلة لمدة شهر',
                    'en' => 'A Month of Food for a Family',
                ],
                'content' => [
                    'ar' => 'مع نقص التمويل، خفّض برنامج الأغذية العالمي حصص الغذاء في غزة إلى النصف، وقلّص المساعدة النقدية الشهرية للعائلة إلى نحو 240 دولاراً، في وقت ترتفع فيه أسعار الخبز والزيت والمواد الأساسية. تهدف هذه الحملة إلى توفير احتياجات غذائية لمدة شهر لـ 100 عائلة، بتكلفة تقديرية 240 دولاراً لكل عائلة.',
                    'en' => 'Because of funding shortfalls, the World Food Programme has halved food rations in Gaza and cut monthly cash assistance to about $240 per family, while the prices of bread, cooking oil and basic goods keep rising. This campaign aims to cover a month of food needs for 100 families, at an estimated $240 per family.',
                ],
            ],
            [
                'category' => 'food',
                'goal' => 20000,
                'image' => 'uploads/campaigns/madad-kitchen.jpg',
                // Basis: World Central Kitchen, "$20 provides 10 hot meals in Gaza" (May 2026) => ~$2 per meal.
                'title' => [
                    'ar' => 'وجبات ساخنة من التكيّات',
                    'en' => 'Hot Meals from Community Kitchens',
                ],
                'content' => [
                    'ar' => 'التكيّات والمطابخ المجتمعية هي مصدر الطعام الوحيد لكثير من العائلات النازحة التي لا تملك غازاً أو حطباً للطبخ. تكلفة الوجبة الساخنة الواحدة نحو دولارين. هدف الحملة: 10,000 وجبة ساخنة للعائلات في مراكز النزوح.',
                    'en' => 'Community kitchens (tekiyas) are the only source of cooked food for many displaced families who have no gas or firewood to cook with. One hot meal costs about $2. Our goal: 10,000 hot meals for families in displacement sites.',
                ],
            ],
            [
                'category' => 'water',
                'goal' => 10000,
                'image' => 'uploads/campaigns/madad-water.jpg',
                // Basis: trucked water ~$11.4 per 1,000 litres (North Gaza, June 2026); 15 L/person/day humanitarian minimum (UNICEF).
                'title' => [
                    'ar' => 'مياه نظيفة للعائلات النازحة',
                    'en' => 'Clean Water for Displaced Families',
                ],
                'content' => [
                    'ar' => 'أكثر من 70% من سكان غزة يعتمدون على المياه المنقولة بالصهاريج، ومعظم العائلات لا تحصل على الحد الأدنى من مياه الشرب والطبخ. توفير 15 لتراً يومياً لكل فرد في عائلة من 6 أشخاص يكلّف نحو 31 دولاراً في الشهر. هدف الحملة: مياه نظيفة لشهر كامل لحوالي 300 عائلة.',
                    'en' => 'More than 70% of people in Gaza rely on trucked water, and most households cannot meet the minimum they need for drinking and cooking. Providing 15 litres per person per day for a family of six costs about $31 a month. Our goal: a full month of clean water for around 300 families.',
                ],
            ],
            [
                'category' => 'shelter',
                'goal' => 18000,
                'image' => 'uploads/campaigns/madad-winter.jpg',
                'gallery' => ['uploads/campaigns/madad-winter-2.jpg'],
                // Basis: Shelter Cluster / NRC winter package for a family of six = $716 when procured internationally (Nov 2026).
                'title' => [
                    'ar' => 'حقيبة الشتاء: دفء لعائلة',
                    'en' => 'Winter Kit: Warmth for a Family',
                ],
                'content' => [
                    'ar' => 'يحتاج 94% من سكان غزة إلى مساعدات إيواء، ومع كل منخفض جوي تغرق آلاف الخيام. حقيبة الشتاء لعائلة من 6 أفراد تشمل مستلزمات إيواء طارئ، وفرشات وأغطية وملابس شتوية ومصباحاً شمسياً، وتكلّف نحو 716 دولاراً. هدف الحملة: حقيبة شتاء لـ 25 عائلة.',
                    'en' => '94% of people in Gaza need shelter assistance, and every winter storm floods thousands of tents. A winter kit for a family of six includes emergency shelter materials, mattresses, blankets, winter clothes and a solar lamp, and costs about $716. Our goal: winter kits for 25 families.',
                ],
            ],
            [
                'category' => 'education',
                'goal' => 14000,
                'image' => 'uploads/campaigns/madad-education.jpg',
                // Basis: UNICEF, ~$280 per child per year in a learning centre incl. mental health support (Jan 2026).
                'title' => [
                    'ar' => 'عام دراسي لطفل في غزة',
                    'en' => 'A School Year for a Child in Gaza',
                ],
                'content' => [
                    'ar' => 'دُمّرت أو تضررت معظم مدارس غزة، ولا يزال نحو 200 ألف طفل خارج أي تعليم منظّم. تكلفة تعليم طفل لمدة عام في مساحة تعليمية مؤقتة، مع الدعم النفسي، نحو 280 دولاراً. هدف الحملة: عام دراسي لـ 50 طفلاً.',
                    'en' => 'Most of Gaza\'s schools have been destroyed or damaged, and around 200,000 children are still out of any structured learning. A year of learning for one child in a temporary learning space, including psychosocial support, costs about $280. Our goal: a school year for 50 children.',
                ],
            ],
            [
                'category' => 'health',
                'goal' => 10500,
                'image' => 'uploads/campaigns/madad-children.jpg',
                // Basis: UNICEF, one month of RUTF treatment for a child = EUR 18 (~$21) (Feb 2026).
                'title' => [
                    'ar' => 'علاج سوء التغذية عند الأطفال',
                    'en' => 'Treating Malnutrition in Children',
                ],
                'content' => [
                    'ar' => 'تقدّر اليونيسف أن 320 ألف طفل دون الخامسة في غزة معرّضون لخطر سوء التغذية. شهر كامل من الأغذية العلاجية الجاهزة لطفل واحد يكلّف نحو 21 دولاراً. هدف الحملة: شهر علاج لـ 500 طفل.',
                    'en' => 'UNICEF estimates that 320,000 children under five in Gaza are at risk of malnutrition. A full month of ready-to-use therapeutic food for one child costs about $21. Our goal: a month of treatment for 500 children.',
                ],
            ],
        ];
    }

    private function services(): array
    {
        return [
            [
                'icon' => 'fa-solid fa-bowl-food',
                'title' => ['ar' => 'الغذاء', 'en' => 'Food'],
                'content' => ['ar' => 'سلال غذائية ووجبات ساخنة للعائلات النازحة.', 'en' => 'Food baskets and hot meals for displaced families.'],
            ],
            [
                'icon' => 'fa-solid fa-droplet',
                'title' => ['ar' => 'المياه', 'en' => 'Water'],
                'content' => ['ar' => 'مياه شرب نظيفة تصل إلى مراكز النزوح.', 'en' => 'Clean drinking water delivered to displacement sites.'],
            ],
            [
                'icon' => 'fa-solid fa-tent',
                'title' => ['ar' => 'الإيواء', 'en' => 'Shelter'],
                'content' => ['ar' => 'خيام وأغطية ومستلزمات شتوية تحمي من البرد والمطر.', 'en' => 'Tents, blankets and winter supplies against the cold and rain.'],
            ],
            [
                'icon' => 'fa-solid fa-book-open',
                'title' => ['ar' => 'التعليم', 'en' => 'Education'],
                'content' => ['ar' => 'مساحات تعليمية ودعم نفسي يعيد الأطفال إلى التعلّم.', 'en' => 'Learning spaces and psychosocial support to get children learning again.'],
            ],
            [
                'icon' => 'fa-solid fa-kit-medical',
                'title' => ['ar' => 'الصحة والتغذية', 'en' => 'Health & Nutrition'],
                'content' => ['ar' => 'علاج سوء التغذية ورعاية الأطفال والأمهات.', 'en' => 'Malnutrition treatment and care for children and mothers.'],
            ],
            [
                'icon' => 'fa-solid fa-hand-holding-heart',
                'title' => ['ar' => 'الشفافية', 'en' => 'Transparency'],
                'content' => ['ar' => 'كل تبرع مرتبط بحملة، وتقدّم كل حملة معروض للجميع.', 'en' => 'Every donation is tied to a campaign, and every campaign\'s progress is public.'],
            ],
        ];
    }

    private function sliders(): array
    {
        return [
            [
                'image' => 'uploads/sliders/madad-slide-1.jpg',
                'title' => ['ar' => 'مدد.. العون الذي لا ينقطع', 'en' => 'Madad.. support that never ends'],
                'content' => [
                    'ar' => 'تبرّع لأهل غزة عبر حملات واضحة الهدف: غذاء وماء ومأوى وتعليم وصحة.',
                    'en' => 'Give to the people of Gaza through campaigns with clear goals: food, water, shelter, education and health.',
                ],
                'btn1_text' => ['ar' => 'تبرّع الآن', 'en' => 'Donate Now'],
                'btn1_link' => null,
                'btn2_text' => ['ar' => 'من نحن', 'en' => 'About Us'],
                'btn2_link' => null,
            ],
            [
                'image' => 'uploads/sliders/madad-slide-2.jpg',
                'title' => ['ar' => 'دفء لعائلة هذا الشتاء', 'en' => 'Warmth for a Family This Winter'],
                'content' => [
                    'ar' => 'مع كل منخفض جوي تغرق آلاف الخيام في غزة. حقيبة الشتاء تحمي عائلة كاملة من البرد والمطر.',
                    'en' => 'Every winter storm floods thousands of tents in Gaza. A winter kit protects a whole family from the cold and rain.',
                ],
                'btn1_text' => ['ar' => 'تبرّع لحملة الشتاء', 'en' => 'Support the Winter Campaign'],
                'btn1_link' => null,
                'btn2_text' => ['ar' => 'كل الحملات', 'en' => 'All Campaigns'],
                'btn2_link' => 'front.donations',
            ],
            [
                'image' => 'uploads/sliders/madad-slide-3.jpg',
                'title' => ['ar' => 'الماء حياة', 'en' => 'Water Is Life'],
                'content' => [
                    'ar' => 'معظم العائلات في غزة لا تحصل على الحد الأدنى من مياه الشرب. ساهم في إيصال مياه نظيفة لعائلة نازحة.',
                    'en' => 'Most families in Gaza cannot get the minimum drinking water they need. Help deliver clean water to a displaced family.',
                ],
                'btn1_text' => ['ar' => 'تبرّع الآن', 'en' => 'Donate Now'],
                'btn1_link' => null,
                'btn2_text' => ['ar' => 'ماذا نفعل', 'en' => 'What We Do'],
                'btn2_link' => 'front.services',
            ],
        ];
    }
}
