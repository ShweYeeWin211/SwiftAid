<?php
// အတည်ပြုထားသော ဒေသတွင်း အရေးပေါ်၊ ကျန်းမာရေးနှင့် ဆေးဆိုင် ဝန်ဆောင်မှုများ

$services = [
    [
        "id" => "srv-01",
        "name_my" => "မြို့နယ် အရေးပေါ် လူနာတင်ယာဉ်အဖွဲ့",
        "name_en" => "Township Ambulance Service",
        "category" => "emergency",
        "category_my" => "အရေးပေါ် ဝန်ဆောင်မှု",
        "category_en" => "Emergency Services",
        "township_my" => "မိတ္ထီလာမြို့နယ်",
        "township_en" => "Meiktila Township",
        "phone" => "192",
        "address_my" => "မြို့လယ် / လမ်းမကြီးအနီး",
        "address_en" => "Town Center / Main Road",
        "hours_my" => "၂၄ နာရီ",
        "hours_en" => "24 Hours",
        "verified" => true,
        "distance" => "1.5 km",
        "lat" => 20.8778,
        "lng" => 95.8583,
        "image" => "assets/images/ambulance.jpg",
        "services_my" => [
            "အရေးပေါ် လူနာတင်ယာဉ် ပို့ဆောင်ပေးခြင်း",
            "ယာဉ်မတော်တဆမှု ကူညီကယ်ဆယ်ရေး",
            "အောက်ဆီဂျင်နှင့် ကနဦး ရှေးဦးသူနာပြု အကူအညီ"
        ]
    ],
    [
        "id" => "srv-02",
        "name_my" => "မိတ္ထီလာ ပြည်သူ့ဆေးရုံကြီး",
        "name_en" => "Meiktila General Hospital",
        "category" => "medical",
        "category_my" => "ဆေးရုံ / ဆေးခန်း",
        "category_en" => "Hospitals & Clinics",
        "township_my" => "မိတ္ထီလာမြို့နယ်",
        "township_en" => "Meiktila Township",
        "phone" => "09123456789",
        "address_my" => "ဆေးရုံလမ်း / ဈေးအနီး",
        "address_en" => "Hospital Road / Near Market",
        "hours_my" => "၂၄ နာရီ",
        "hours_en" => "24 Hours",
        "verified" => true,
        "distance" => "2.5 km",
        "lat" => 20.8812,
        "lng" => 95.8621,
        "image" => "assets/images/hospital.jpg",
        "services_my" => [
            "အရေးပေါ် ကုသရေးဌာန (Emergency Care)",
            "အထွေထွေ ရောဂါများ စစ်ဆေးကုသမှု",
            "ထိခိုက်ဒဏ်ရာနှင့် ခွဲစိတ်ကုသမှု",
            "မိခင်နှင့်ကလေး ကျန်းမာရေး စောင့်ရှောက်မှု"
        ]
    ],
    [
        "id" => "srv-03",
        "name_my" => "အရပ်ရပ် ဆေးဆိုင်နှင့် ဆေးဝါးကောင်တာ",
        "name_en" => "City Pharmacy",
        "category" => "pharmacy",
        "category_my" => "ဆေးဆိုင်",
        "category_en" => "Pharmacies",
        "township_my" => "မိတ္ထီလာမြို့နယ်",
        "township_en" => "Meiktila Township",
        "phone" => "09987654321",
        "address_my" => "အဓိက လမ်းဆုံအနီး",
        "address_en" => "Main Crossroads",
        "hours_my" => "နံနက် ၈:၀၀ - ည ၉:၀၀",
        "hours_en" => "8:00 AM - 9:00 PM",
        "verified" => true,
        "distance" => "1.2 km",
        "lat" => 20.8750,
        "lng" => 95.8555,
        "image" => "assets/images/pharmacy.jpg",
        "services_my" => [
            "အဖျားကျဆေး၊ အနာသက်သာဆေးနှင့် ဓာတ်ဆားများ",
            "ပတ်တီး၊ ဂွမ်းနှင့် အနာဆေးထည့် ပစ္စည်းများ",
            "သွေးပေါင်ချိန် တိုင်းတာပေးခြင်း"
        ]
    ],
    [
        "id" => "srv-04",
        "name_my" => "မြို့မ ရဲစခန်း အရေးပေါ် ဌာန",
        "name_en" => "Central Police Station",
        "category" => "police",
        "category_my" => "ရဲစခန်း",
        "category_en" => "Police Stations",
        "township_my" => "မိတ္ထီလာမြို့နယ်",
        "township_en" => "Meiktila Township",
        "phone" => "199",
        "address_my" => "မြို့မ ရဲစခန်းလမ်း",
        "address_en" => "Central Police Station Road",
        "hours_my" => "၂၄ နာရီ",
        "hours_en" => "24 Hours",
        "verified" => true,
        "distance" => "3.0 km",
        "lat" => 20.8790,
        "lng" => 95.8540,
        "image" => "assets/images/police.jpg",
        "services_my" => [
            "အရေးပေါ် လုံခြုံရေး အကူအညီ တောင်းခံခြင်း",
            "ယာဉ်မတော်တဆမှု အကြောင်းကြားခြင်း",
            "လူပျောက်နှင့် အရေးပေါ် ကူညီမှု"
        ]
    ],
    [
        "id" => "srv-05",
        "name_my" => "အရေးပေါ် မီးသတ်နှင့် ကယ်ဆယ်ရေးဌာန",
        "name_en" => "Fire & Rescue Station",
        "category" => "fire",
        "category_my" => "မီးသတ်နှင့် ကယ်ဆယ်ရေး",
        "category_en" => "Fire Services",
        "township_my" => "မိတ္ထီလာမြို့နယ်",
        "township_en" => "Meiktila Township",
        "phone" => "191",
        "address_my" => "မြို့နယ် မီးသတ်စခန်းလမ်း",
        "address_en" => "Township Fire Station Road",
        "hours_my" => "၂၄ နာရီ",
        "hours_en" => "24 Hours",
        "verified" => true,
        "distance" => "2.1 km",
        "lat" => 20.8730,
        "lng" => 95.8602,
        "image" => "assets/images/fire.jpg",
        "services_my" => [
            "မီးလောင်မှု ငြှိမ်းသတ်ခြင်းနှင့် ကယ်ဆယ်ရေး",
            "ရေဘေး၊ လေဘေး အရေးပေါ် အကူအညီ",
            "အရေးပေါ် ကယ်ဆယ်ရေး ယာဉ်များ"
        ]
    ]
];