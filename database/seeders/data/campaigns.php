<?php

// Campaigns. Goals and unit costs are estimates built from figures published by humanitarian organisations; the basis is noted above each campaign.
return [
    [
        'category' => 'food',
        'goal' => 24000,
        'unit_cost' => 240,
        'unit_label' => ['ar' => 'شهر غذاء لعائلة', 'en' => 'month of food for a family'],
        'image' => 'uploads/campaigns/madad-food.webp',
        'gallery' => ['uploads/campaigns/madad-food-2.webp'],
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
        'unit_cost' => 2,
        'unit_label' => ['ar' => 'وجبة ساخنة', 'en' => 'hot meal'],
        'image' => 'uploads/campaigns/madad-kitchen.webp',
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
        'unit_cost' => 31,
        'unit_label' => ['ar' => 'شهر مياه نظيفة لعائلة', 'en' => 'month of clean water for a family'],
        'image' => 'uploads/campaigns/madad-water.webp',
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
        'unit_cost' => 716,
        'unit_label' => ['ar' => 'حقيبة شتاء لعائلة', 'en' => 'winter kit for a family'],
        'image' => 'uploads/campaigns/madad-winter.webp',
        'gallery' => ['uploads/campaigns/madad-winter-2.webp'],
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
        'unit_cost' => 280,
        'unit_label' => ['ar' => 'سنة تعلّم لطفل', 'en' => 'school year for a child'],
        'image' => 'uploads/campaigns/madad-education.webp',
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
        'unit_cost' => 21,
        'unit_label' => ['ar' => 'شهر علاج لطفل', 'en' => 'month of treatment for a child'],
        'image' => 'uploads/campaigns/madad-children.webp',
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
