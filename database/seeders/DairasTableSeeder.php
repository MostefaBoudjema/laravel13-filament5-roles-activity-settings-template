<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DairasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('dairas')->delete();
        
        \DB::table('dairas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'wilaya_id' => 1,
                'name_ar' => 'أولف',
                'name_ascii' => 'Aoulef',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            1 => 
            array (
                'id' => 2,
                'wilaya_id' => 1,
                'name_ar' => 'أدرار',
                'name_ascii' => 'Adrar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            2 => 
            array (
                'id' => 3,
                'wilaya_id' => 1,
                'name_ar' => 'فنوغيل',
                'name_ascii' => 'Fenoughil',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            3 => 
            array (
                'id' => 4,
                'wilaya_id' => 1,
                'name_ar' => 'زاوية كنتة',
                'name_ascii' => 'Zaouiat Kounta',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            4 => 
            array (
                'id' => 5,
                'wilaya_id' => 1,
                'name_ar' => 'رقان',
                'name_ascii' => 'Reggane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            5 => 
            array (
                'id' => 6,
                'wilaya_id' => 1,
                'name_ar' => 'تسابيت',
                'name_ascii' => 'Tsabit',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            6 => 
            array (
                'id' => 7,
                'wilaya_id' => 2,
                'name_ar' => 'أبو الحسن',
                'name_ascii' => 'Abou El Hassane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            7 => 
            array (
                'id' => 8,
                'wilaya_id' => 2,
                'name_ar' => 'الزبوجة',
                'name_ascii' => 'Zeboudja',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            8 => 
            array (
                'id' => 9,
                'wilaya_id' => 2,
                'name_ar' => 'أولاد بن عبد القادر',
                'name_ascii' => 'Ouled Ben Abdelkader',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            9 => 
            array (
                'id' => 10,
                'wilaya_id' => 2,
                'name_ar' => 'عين مران',
                'name_ascii' => 'Ain Merane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            10 => 
            array (
                'id' => 11,
                'wilaya_id' => 2,
                'name_ar' => 'بني حواء',
                'name_ascii' => 'Beni Haoua',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            11 => 
            array (
                'id' => 12,
                'wilaya_id' => 2,
                'name_ar' => 'وادي الفضة',
                'name_ascii' => 'Oued Fodda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            12 => 
            array (
                'id' => 13,
                'wilaya_id' => 2,
                'name_ar' => 'المرسى',
                'name_ascii' => 'El Marsa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            13 => 
            array (
                'id' => 14,
                'wilaya_id' => 2,
                'name_ar' => 'الشلف',
                'name_ascii' => 'Chlef',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            14 => 
            array (
                'id' => 15,
                'wilaya_id' => 2,
                'name_ar' => 'تنس',
                'name_ascii' => 'Tenes',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            15 => 
            array (
                'id' => 16,
                'wilaya_id' => 2,
                'name_ar' => 'الكريمية',
                'name_ascii' => 'El Karimia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            16 => 
            array (
                'id' => 17,
                'wilaya_id' => 2,
                'name_ar' => 'تاوقريت',
                'name_ascii' => 'Taougrit',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            17 => 
            array (
                'id' => 18,
                'wilaya_id' => 2,
                'name_ar' => 'أولاد فارس',
                'name_ascii' => 'Ouled Fares',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            18 => 
            array (
                'id' => 19,
                'wilaya_id' => 2,
                'name_ar' => 'بوقادير',
                'name_ascii' => 'Boukadir',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            19 => 
            array (
                'id' => 20,
                'wilaya_id' => 3,
                'name_ar' => 'قتلة سيدي سعيد',
                'name_ascii' => 'Gueltat Sidi Saad',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            20 => 
            array (
                'id' => 21,
                'wilaya_id' => 3,
                'name_ar' => 'بريدة',
                'name_ascii' => 'Brida',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            21 => 
            array (
                'id' => 22,
                'wilaya_id' => 3,
                'name_ar' => 'عين ماضي',
                'name_ascii' => 'Ain Madhi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            22 => 
            array (
                'id' => 23,
                'wilaya_id' => 3,
                'name_ar' => 'الغيشة',
                'name_ascii' => 'El Ghicha',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            23 => 
            array (
                'id' => 24,
                'wilaya_id' => 3,
                'name_ar' => 'أفلو',
                'name_ascii' => 'Aflou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            24 => 
            array (
                'id' => 25,
                'wilaya_id' => 3,
                'name_ar' => 'وادي مرة',
                'name_ascii' => 'Oued Morra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            25 => 
            array (
                'id' => 26,
                'wilaya_id' => 3,
                'name_ar' => 'الأغواط',
                'name_ascii' => 'Laghouat',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            26 => 
            array (
                'id' => 27,
                'wilaya_id' => 3,
                'name_ar' => 'قصر الحيران',
                'name_ascii' => 'Ksar El Hirane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            27 => 
            array (
                'id' => 28,
                'wilaya_id' => 3,
                'name_ar' => 'سيدي مخلوف',
                'name_ascii' => 'Sidi Makhlouf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            28 => 
            array (
                'id' => 29,
                'wilaya_id' => 3,
                'name_ar' => 'حاسي الرمل',
                'name_ascii' => 'Hassi R\'mel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            29 => 
            array (
                'id' => 30,
                'wilaya_id' => 4,
                'name_ar' => 'فكيرينة',
                'name_ascii' => 'F\'kirina',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            30 => 
            array (
                'id' => 31,
                'wilaya_id' => 4,
                'name_ar' => 'عين فكرون',
                'name_ascii' => 'Ain Fekroun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            31 => 
            array (
                'id' => 32,
                'wilaya_id' => 4,
                'name_ar' => 'مسكيانة',
                'name_ascii' => 'Meskiana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            32 => 
            array (
                'id' => 33,
                'wilaya_id' => 4,
                'name_ar' => 'قصر الصباحي',
                'name_ascii' => 'Ksar Sbahi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            33 => 
            array (
                'id' => 34,
                'wilaya_id' => 4,
                'name_ar' => 'سوق نعمان',
                'name_ascii' => 'Souk Naamane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            34 => 
            array (
                'id' => 35,
                'wilaya_id' => 4,
                'name_ar' => 'أم البواقي',
                'name_ascii' => 'Oum El Bouaghi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            35 => 
            array (
                'id' => 36,
                'wilaya_id' => 4,
                'name_ar' => 'عين ببوش',
                'name_ascii' => 'Ain Babouche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            36 => 
            array (
                'id' => 37,
                'wilaya_id' => 4,
                'name_ar' => 'عين البيضاء',
                'name_ascii' => 'Ain Beida',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            37 => 
            array (
                'id' => 38,
                'wilaya_id' => 4,
                'name_ar' => 'عين مليلة',
                'name_ascii' => 'Ain M\'lila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            38 => 
            array (
                'id' => 39,
                'wilaya_id' => 4,
                'name_ar' => 'سيقوس',
                'name_ascii' => 'Sigus',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            39 => 
            array (
                'id' => 40,
                'wilaya_id' => 4,
                'name_ar' => 'الضلعة',
                'name_ascii' => 'Dhalaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            40 => 
            array (
                'id' => 41,
                'wilaya_id' => 4,
                'name_ar' => 'عين كرشة',
                'name_ascii' => 'Ain Kercha',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            41 => 
            array (
                'id' => 42,
                'wilaya_id' => 5,
                'name_ar' => 'عين التوتة',
                'name_ascii' => 'Ain Touta',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            42 => 
            array (
                'id' => 43,
                'wilaya_id' => 5,
                'name_ar' => 'رأس العيون',
                'name_ascii' => 'Ras El Aioun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            43 => 
            array (
                'id' => 44,
                'wilaya_id' => 5,
                'name_ar' => 'تيمقاد',
                'name_ascii' => 'Timgad',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            44 => 
            array (
                'id' => 45,
                'wilaya_id' => 5,
                'name_ar' => 'أولاد سي سليمان',
                'name_ascii' => 'Ouled Si Slimane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            45 => 
            array (
                'id' => 46,
                'wilaya_id' => 5,
                'name_ar' => 'ثنية العابد',
                'name_ascii' => 'Theniet El Abed',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            46 => 
            array (
                'id' => 47,
                'wilaya_id' => 5,
                'name_ar' => 'باتنة',
                'name_ascii' => 'Batna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            47 => 
            array (
                'id' => 48,
                'wilaya_id' => 5,
                'name_ar' => 'مروانة',
                'name_ascii' => 'Merouana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            48 => 
            array (
                'id' => 49,
                'wilaya_id' => 5,
                'name_ar' => 'سريانة',
                'name_ascii' => 'Seriana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            49 => 
            array (
                'id' => 50,
                'wilaya_id' => 5,
                'name_ar' => 'منعة',
                'name_ascii' => 'Menaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            50 => 
            array (
                'id' => 51,
                'wilaya_id' => 5,
                'name_ar' => 'المعذر',
                'name_ascii' => 'El Madher',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            51 => 
            array (
                'id' => 52,
                'wilaya_id' => 5,
                'name_ar' => 'تازولت',
                'name_ascii' => 'Tazoult',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            52 => 
            array (
                'id' => 53,
                'wilaya_id' => 5,
                'name_ar' => 'نقاوس',
                'name_ascii' => 'N\'gaous',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            53 => 
            array (
                'id' => 54,
                'wilaya_id' => 5,
                'name_ar' => 'أريس',
                'name_ascii' => 'Arris',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            54 => 
            array (
                'id' => 55,
                'wilaya_id' => 5,
                'name_ar' => 'عين جاسر',
                'name_ascii' => 'Ain Djasser',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            55 => 
            array (
                'id' => 56,
                'wilaya_id' => 5,
                'name_ar' => 'سقانة',
                'name_ascii' => 'Seggana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            56 => 
            array (
                'id' => 57,
                'wilaya_id' => 5,
                'name_ar' => 'إشمول',
                'name_ascii' => 'Ichemoul',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            57 => 
            array (
                'id' => 58,
                'wilaya_id' => 5,
                'name_ar' => 'بوزينة',
                'name_ascii' => 'Bouzina',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            58 => 
            array (
                'id' => 59,
                'wilaya_id' => 5,
                'name_ar' => 'الشمرة',
                'name_ascii' => 'Chemora',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            59 => 
            array (
                'id' => 60,
                'wilaya_id' => 5,
                'name_ar' => 'بريكة',
                'name_ascii' => 'Barika',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            60 => 
            array (
                'id' => 61,
                'wilaya_id' => 5,
                'name_ar' => 'الجزار',
                'name_ascii' => 'Djezzar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            61 => 
            array (
                'id' => 62,
                'wilaya_id' => 5,
                'name_ar' => 'تكوت',
                'name_ascii' => 'Tkout',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            62 => 
            array (
                'id' => 63,
                'wilaya_id' => 6,
                'name_ar' => 'سيدي عيش',
                'name_ascii' => 'Sidi Aich',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            63 => 
            array (
                'id' => 64,
                'wilaya_id' => 6,
                'name_ar' => 'برباشة',
                'name_ascii' => 'Barbacha',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            64 => 
            array (
                'id' => 65,
                'wilaya_id' => 6,
                'name_ar' => 'القصر',
                'name_ascii' => 'El Kseur',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            65 => 
            array (
                'id' => 66,
                'wilaya_id' => 6,
                'name_ar' => 'خراطة',
                'name_ascii' => 'Kherrata',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            66 => 
            array (
                'id' => 67,
                'wilaya_id' => 6,
                'name_ar' => 'بجاية',
                'name_ascii' => 'Bejaia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            67 => 
            array (
                'id' => 68,
                'wilaya_id' => 6,
                'name_ar' => 'بني معوش',
                'name_ascii' => 'Beni Maouche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            68 => 
            array (
                'id' => 69,
                'wilaya_id' => 6,
                'name_ar' => 'أميزور',
                'name_ascii' => 'Amizour',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            69 => 
            array (
                'id' => 70,
                'wilaya_id' => 6,
                'name_ar' => 'تيمزريت',
                'name_ascii' => 'Timezrit',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            70 => 
            array (
                'id' => 71,
                'wilaya_id' => 6,
                'name_ar' => 'سوق الإثنين',
                'name_ascii' => 'Souk El Tenine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            71 => 
            array (
                'id' => 72,
                'wilaya_id' => 6,
                'name_ar' => 'تيشي',
                'name_ascii' => 'Tichy',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            72 => 
            array (
                'id' => 73,
                'wilaya_id' => 6,
                'name_ar' => 'إغيل علي',
                'name_ascii' => 'Ighil Ali',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            73 => 
            array (
                'id' => 74,
                'wilaya_id' => 6,
                'name_ar' => 'درقينة',
                'name_ascii' => 'Darguina',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            74 => 
            array (
                'id' => 75,
                'wilaya_id' => 6,
                'name_ar' => 'أوقاس',
                'name_ascii' => 'Aokas',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            75 => 
            array (
                'id' => 76,
                'wilaya_id' => 6,
                'name_ar' => 'أدكار',
                'name_ascii' => 'Adekar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            76 => 
            array (
                'id' => 77,
                'wilaya_id' => 6,
                'name_ar' => 'أقبو',
                'name_ascii' => 'Akbou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            77 => 
            array (
                'id' => 78,
                'wilaya_id' => 6,
                'name_ar' => 'صدوق',
                'name_ascii' => 'Seddouk',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            78 => 
            array (
                'id' => 79,
                'wilaya_id' => 6,
                'name_ar' => 'تازملت',
                'name_ascii' => 'Tazmalt',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            79 => 
            array (
                'id' => 80,
                'wilaya_id' => 6,
                'name_ar' => 'شميني',
                'name_ascii' => 'Chemini',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            80 => 
            array (
                'id' => 81,
                'wilaya_id' => 6,
                'name_ar' => 'إفري أوزلاقن',
                'name_ascii' => 'Ifri Ouzellaguene',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            81 => 
            array (
                'id' => 82,
                'wilaya_id' => 7,
                'name_ar' => 'زريبة الوادي',
                'name_ascii' => 'Zeribet El Oued',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            82 => 
            array (
                'id' => 83,
                'wilaya_id' => 7,
                'name_ar' => 'طولقة',
                'name_ascii' => 'Tolga',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            83 => 
            array (
                'id' => 84,
                'wilaya_id' => 7,
                'name_ar' => 'أورلال',
                'name_ascii' => 'Ourlal',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            84 => 
            array (
                'id' => 85,
                'wilaya_id' => 7,
                'name_ar' => 'جمورة',
                'name_ascii' => 'Djemorah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            85 => 
            array (
                'id' => 86,
                'wilaya_id' => 7,
                'name_ar' => 'الوطاية',
                'name_ascii' => 'El Outaya',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            86 => 
            array (
                'id' => 87,
                'wilaya_id' => 7,
                'name_ar' => 'القنطرة',
                'name_ascii' => 'El Kantara',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            87 => 
            array (
                'id' => 88,
                'wilaya_id' => 7,
                'name_ar' => 'بسكرة',
                'name_ascii' => 'Biskra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            88 => 
            array (
                'id' => 89,
                'wilaya_id' => 7,
                'name_ar' => 'فوغالة',
                'name_ascii' => 'Foughala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            89 => 
            array (
                'id' => 90,
                'wilaya_id' => 7,
                'name_ar' => 'سيدي عقبة',
                'name_ascii' => 'Sidi Okba',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            90 => 
            array (
                'id' => 91,
                'wilaya_id' => 7,
                'name_ar' => 'مشونش',
                'name_ascii' => 'Mechouneche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            91 => 
            array (
                'id' => 92,
                'wilaya_id' => 8,
                'name_ar' => 'بشار',
                'name_ascii' => 'Bechar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            92 => 
            array (
                'id' => 93,
                'wilaya_id' => 8,
                'name_ar' => 'لحمر',
                'name_ascii' => 'Lahmar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            93 => 
            array (
                'id' => 94,
                'wilaya_id' => 8,
                'name_ar' => 'القنادسة',
                'name_ascii' => 'Kenadsa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            94 => 
            array (
                'id' => 95,
                'wilaya_id' => 8,
                'name_ar' => 'تاغيت',
                'name_ascii' => 'Taghit',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            95 => 
            array (
                'id' => 96,
                'wilaya_id' => 8,
                'name_ar' => 'العبادلة',
                'name_ascii' => 'Abadla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            96 => 
            array (
                'id' => 97,
                'wilaya_id' => 8,
                'name_ar' => 'بني ونيف',
                'name_ascii' => 'Beni Ounif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            97 => 
            array (
                'id' => 98,
                'wilaya_id' => 8,
                'name_ar' => 'تبلبالة',
                'name_ascii' => 'Tabelbala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            98 => 
            array (
                'id' => 99,
                'wilaya_id' => 9,
                'name_ar' => 'أولاد يعيش',
                'name_ascii' => 'Ouled Yaich',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            99 => 
            array (
                'id' => 100,
                'wilaya_id' => 9,
                'name_ar' => 'بوقرة',
                'name_ascii' => 'Bougara',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            100 => 
            array (
                'id' => 101,
                'wilaya_id' => 9,
                'name_ar' => 'موزاية',
                'name_ascii' => 'Mouzaia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            101 => 
            array (
                'id' => 102,
                'wilaya_id' => 9,
                'name_ar' => 'الأربعاء',
                'name_ascii' => 'Larbaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            102 => 
            array (
                'id' => 103,
                'wilaya_id' => 9,
                'name_ar' => 'بوفاريك',
                'name_ascii' => 'Boufarik',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            103 => 
            array (
                'id' => 104,
                'wilaya_id' => 9,
                'name_ar' => 'مفتاح',
                'name_ascii' => 'Meftah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            104 => 
            array (
                'id' => 105,
                'wilaya_id' => 9,
                'name_ar' => 'العفرون',
                'name_ascii' => 'El Affroun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            105 => 
            array (
                'id' => 106,
                'wilaya_id' => 9,
                'name_ar' => 'وادي العلايق',
                'name_ascii' => 'Oued El Alleug',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            106 => 
            array (
                'id' => 107,
                'wilaya_id' => 9,
                'name_ar' => 'بوعينان',
                'name_ascii' => 'Bouinan',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            107 => 
            array (
                'id' => 108,
                'wilaya_id' => 9,
                'name_ar' => 'البليدة',
                'name_ascii' => 'Blida',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            108 => 
            array (
                'id' => 109,
                'wilaya_id' => 10,
                'name_ar' => 'عين بسام',
                'name_ascii' => 'Ain Bessem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            109 => 
            array (
                'id' => 110,
                'wilaya_id' => 10,
                'name_ar' => 'برج أوخريص',
                'name_ascii' => 'Bordj Okhriss',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            110 => 
            array (
                'id' => 111,
                'wilaya_id' => 10,
                'name_ar' => 'سور الغزلان',
                'name_ascii' => 'Sour El Ghozlane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            111 => 
            array (
                'id' => 112,
                'wilaya_id' => 10,
                'name_ar' => 'بشلول',
                'name_ascii' => 'Bechloul',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            112 => 
            array (
                'id' => 113,
                'wilaya_id' => 10,
                'name_ar' => 'مشد الله',
                'name_ascii' => 'M\'chedallah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            113 => 
            array (
                'id' => 114,
                'wilaya_id' => 10,
                'name_ar' => 'بئر غبالو',
                'name_ascii' => 'Bir Ghbalou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            114 => 
            array (
                'id' => 115,
                'wilaya_id' => 10,
                'name_ar' => 'البويرة',
                'name_ascii' => 'Bouira',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            115 => 
            array (
                'id' => 116,
                'wilaya_id' => 10,
                'name_ar' => 'سوق الخميس',
                'name_ascii' => 'Souk El Khemis',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            116 => 
            array (
                'id' => 117,
                'wilaya_id' => 10,
                'name_ar' => 'القادرية',
                'name_ascii' => 'Kadiria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            117 => 
            array (
                'id' => 118,
                'wilaya_id' => 10,
                'name_ar' => 'الهاشمية',
                'name_ascii' => 'El Hachimia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            118 => 
            array (
                'id' => 119,
                'wilaya_id' => 10,
                'name_ar' => 'الحيزر',
                'name_ascii' => 'Haizer',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            119 => 
            array (
                'id' => 120,
                'wilaya_id' => 10,
                'name_ar' => 'الأخضرية',
                'name_ascii' => 'Lakhdaria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            120 => 
            array (
                'id' => 121,
                'wilaya_id' => 11,
                'name_ar' => 'تاظروك',
                'name_ascii' => 'Tazrouk',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            121 => 
            array (
                'id' => 122,
                'wilaya_id' => 11,
                'name_ar' => 'سيلت',
                'name_ascii' => 'Silet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            122 => 
            array (
                'id' => 123,
                'wilaya_id' => 11,
                'name_ar' => 'تمنراست',
                'name_ascii' => 'Tamanrasset',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            123 => 
            array (
                'id' => 124,
                'wilaya_id' => 12,
                'name_ar' => 'الماء الابيض',
                'name_ascii' => 'El Malabiod',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            124 => 
            array (
                'id' => 125,
                'wilaya_id' => 12,
                'name_ar' => 'العوينات',
                'name_ascii' => 'El Aouinet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            125 => 
            array (
                'id' => 126,
                'wilaya_id' => 12,
                'name_ar' => 'نقرين',
                'name_ascii' => 'Negrine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            126 => 
            array (
                'id' => 127,
                'wilaya_id' => 12,
                'name_ar' => 'بئر مقدم',
                'name_ascii' => 'Bir Mokadem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            127 => 
            array (
                'id' => 128,
                'wilaya_id' => 12,
                'name_ar' => 'مرسط',
                'name_ascii' => 'Morsott',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            128 => 
            array (
                'id' => 129,
                'wilaya_id' => 12,
                'name_ar' => 'أم علي',
                'name_ascii' => 'Oum Ali',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            129 => 
            array (
                'id' => 130,
                'wilaya_id' => 12,
                'name_ar' => 'الكويف',
                'name_ascii' => 'El Kouif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            130 => 
            array (
                'id' => 131,
                'wilaya_id' => 12,
                'name_ar' => 'الونزة',
                'name_ascii' => 'Ouenza',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            131 => 
            array (
                'id' => 132,
                'wilaya_id' => 12,
                'name_ar' => 'العقلة',
                'name_ascii' => 'El Ogla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            132 => 
            array (
                'id' => 133,
                'wilaya_id' => 12,
                'name_ar' => 'الشريعة',
                'name_ascii' => 'Cheria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            133 => 
            array (
                'id' => 134,
                'wilaya_id' => 12,
                'name_ar' => 'بئر العاتر',
                'name_ascii' => 'Bir El Ater',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            134 => 
            array (
                'id' => 135,
                'wilaya_id' => 12,
                'name_ar' => 'تبسة',
                'name_ascii' => 'Tebessa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            135 => 
            array (
                'id' => 136,
                'wilaya_id' => 13,
                'name_ar' => 'باب العسة',
                'name_ascii' => 'Bab El Assa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            136 => 
            array (
                'id' => 137,
                'wilaya_id' => 13,
                'name_ar' => 'منصورة',
                'name_ascii' => 'Mansourah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            137 => 
            array (
                'id' => 138,
                'wilaya_id' => 13,
                'name_ar' => 'شتوان',
                'name_ascii' => 'Chetouane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            138 => 
            array (
                'id' => 139,
                'wilaya_id' => 13,
                'name_ar' => 'هنين',
                'name_ascii' => 'Honnaine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            139 => 
            array (
                'id' => 140,
                'wilaya_id' => 13,
                'name_ar' => 'سيدي الجيلالي',
                'name_ascii' => 'Sidi Djillali',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            140 => 
            array (
                'id' => 141,
                'wilaya_id' => 13,
                'name_ar' => 'ندرومة',
                'name_ascii' => 'Nedroma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            141 => 
            array (
                'id' => 142,
                'wilaya_id' => 13,
                'name_ar' => 'مرسى بن مهيدي',
                'name_ascii' => 'Marsa Ben Mehdi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            142 => 
            array (
                'id' => 143,
                'wilaya_id' => 13,
                'name_ar' => 'بني بوسعيد',
                'name_ascii' => 'Beni Boussaid',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            143 => 
            array (
                'id' => 144,
                'wilaya_id' => 13,
                'name_ar' => 'سبدو',
                'name_ascii' => 'Sebdou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            144 => 
            array (
                'id' => 145,
                'wilaya_id' => 13,
                'name_ar' => 'صبرة',
                'name_ascii' => 'Sabra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            145 => 
            array (
                'id' => 146,
                'wilaya_id' => 13,
                'name_ar' => 'مغنية',
                'name_ascii' => 'Maghnia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            146 => 
            array (
                'id' => 147,
                'wilaya_id' => 13,
                'name_ar' => 'الحناية',
                'name_ascii' => 'Hennaya',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            147 => 
            array (
                'id' => 148,
                'wilaya_id' => 13,
                'name_ar' => 'بن سكران',
                'name_ascii' => 'Bensekrane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            148 => 
            array (
                'id' => 149,
                'wilaya_id' => 13,
                'name_ar' => 'فلاوسن',
                'name_ascii' => 'Fellaoucene',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            149 => 
            array (
                'id' => 150,
                'wilaya_id' => 13,
                'name_ar' => 'تلمسان',
                'name_ascii' => 'Tlemcen',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            150 => 
            array (
                'id' => 151,
                'wilaya_id' => 13,
                'name_ar' => 'عين تالوت',
                'name_ascii' => 'Ain Tellout',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            151 => 
            array (
                'id' => 152,
                'wilaya_id' => 13,
                'name_ar' => 'الرمشي',
                'name_ascii' => 'Remchi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            152 => 
            array (
                'id' => 153,
                'wilaya_id' => 13,
                'name_ar' => 'الغزوات',
                'name_ascii' => 'Ghazaouet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            153 => 
            array (
                'id' => 154,
                'wilaya_id' => 13,
                'name_ar' => 'أولاد ميمون',
                'name_ascii' => 'Ouled Mimoun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            154 => 
            array (
                'id' => 155,
                'wilaya_id' => 13,
                'name_ar' => 'بني سنوس',
                'name_ascii' => 'Beni Snous',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            155 => 
            array (
                'id' => 156,
                'wilaya_id' => 14,
                'name_ar' => 'مهدية',
                'name_ascii' => 'Mahdia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            156 => 
            array (
                'id' => 157,
                'wilaya_id' => 14,
                'name_ar' => 'السوقر',
                'name_ascii' => 'Sougueur',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            157 => 
            array (
                'id' => 158,
                'wilaya_id' => 14,
                'name_ar' => 'مغيلة',
                'name_ascii' => 'Meghila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            158 => 
            array (
                'id' => 159,
                'wilaya_id' => 14,
                'name_ar' => 'فرندة',
                'name_ascii' => 'Frenda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            159 => 
            array (
                'id' => 160,
                'wilaya_id' => 14,
                'name_ar' => 'عين كرمس',
                'name_ascii' => 'Ain Kermes',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            160 => 
            array (
                'id' => 161,
                'wilaya_id' => 14,
                'name_ar' => 'قصر الشلالة',
                'name_ascii' => 'Ksar Chellala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            161 => 
            array (
                'id' => 162,
                'wilaya_id' => 14,
                'name_ar' => 'رحوية',
                'name_ascii' => 'Rahouia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            162 => 
            array (
                'id' => 163,
                'wilaya_id' => 14,
                'name_ar' => 'وادي ليلي',
                'name_ascii' => 'Oued Lili',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            163 => 
            array (
                'id' => 164,
                'wilaya_id' => 14,
                'name_ar' => 'مشرع الصفا',
                'name_ascii' => 'Mechraa Sfa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            164 => 
            array (
                'id' => 165,
                'wilaya_id' => 14,
                'name_ar' => 'حمادية',
                'name_ascii' => 'Hamadia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            165 => 
            array (
                'id' => 166,
                'wilaya_id' => 14,
                'name_ar' => 'تيارت',
                'name_ascii' => 'Tiaret',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            166 => 
            array (
                'id' => 167,
                'wilaya_id' => 14,
                'name_ar' => 'مدروسة',
                'name_ascii' => 'Medroussa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            167 => 
            array (
                'id' => 168,
                'wilaya_id' => 14,
                'name_ar' => 'عين الذهب',
                'name_ascii' => 'Ain Deheb',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            168 => 
            array (
                'id' => 169,
                'wilaya_id' => 14,
                'name_ar' => 'دحموني',
                'name_ascii' => 'Dahmouni',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            169 => 
            array (
                'id' => 170,
                'wilaya_id' => 15,
                'name_ar' => 'تيقزيرت',
                'name_ascii' => 'Tigzirt',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            170 => 
            array (
                'id' => 171,
                'wilaya_id' => 15,
                'name_ar' => 'بوزقن',
                'name_ascii' => 'Bouzeguene',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            171 => 
            array (
                'id' => 172,
                'wilaya_id' => 15,
                'name_ar' => 'بني دوالة',
                'name_ascii' => 'Beni Douala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            172 => 
            array (
                'id' => 173,
                'wilaya_id' => 15,
                'name_ar' => 'واضية',
                'name_ascii' => 'Ouadhias',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            173 => 
            array (
                'id' => 174,
                'wilaya_id' => 15,
                'name_ar' => 'أزفون',
                'name_ascii' => 'Azeffoun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            174 => 
            array (
                'id' => 175,
                'wilaya_id' => 15,
                'name_ar' => 'بوغني',
                'name_ascii' => 'Boghni',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            175 => 
            array (
                'id' => 176,
                'wilaya_id' => 15,
                'name_ar' => 'ذراع بن خدة',
                'name_ascii' => 'Draa Ben Khedda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            176 => 
            array (
                'id' => 177,
                'wilaya_id' => 15,
                'name_ar' => 'واسيف',
                'name_ascii' => 'Ouacif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            177 => 
            array (
                'id' => 178,
                'wilaya_id' => 15,
                'name_ar' => 'مقلع',
                'name_ascii' => 'Mekla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            178 => 
            array (
                'id' => 179,
                'wilaya_id' => 15,
                'name_ar' => 'بني يني',
                'name_ascii' => 'Benni Yenni',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            179 => 
            array (
                'id' => 180,
                'wilaya_id' => 15,
                'name_ar' => 'تيزي وزو',
                'name_ascii' => 'Tizi Ouzou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            180 => 
            array (
                'id' => 181,
                'wilaya_id' => 15,
                'name_ar' => 'عين الحمام',
                'name_ascii' => 'Ain El Hammam',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            181 => 
            array (
                'id' => 182,
                'wilaya_id' => 15,
                'name_ar' => 'ماكودة',
                'name_ascii' => 'Makouda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            182 => 
            array (
                'id' => 183,
                'wilaya_id' => 15,
                'name_ar' => 'ذراع الميزان',
                'name_ascii' => 'Draa El Mizan',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            183 => 
            array (
                'id' => 184,
                'wilaya_id' => 15,
                'name_ar' => 'تيزي غنيف',
                'name_ascii' => 'Tizi-Ghenif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            184 => 
            array (
                'id' => 185,
                'wilaya_id' => 15,
                'name_ar' => 'إفرحونان',
                'name_ascii' => 'Iferhounene',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            185 => 
            array (
                'id' => 186,
                'wilaya_id' => 15,
                'name_ar' => 'عزازقة',
                'name_ascii' => 'Azazga',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            186 => 
            array (
                'id' => 187,
                'wilaya_id' => 15,
                'name_ar' => 'الأربعاء ناث إيراثن',
                'name_ascii' => 'Larbaa Nath Iraten',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            187 => 
            array (
                'id' => 188,
                'wilaya_id' => 15,
                'name_ar' => 'تيزي راشد',
                'name_ascii' => 'Tizi Rached',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            188 => 
            array (
                'id' => 189,
                'wilaya_id' => 15,
                'name_ar' => 'واقنون',
                'name_ascii' => 'Ouaguenoun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            189 => 
            array (
                'id' => 190,
                'wilaya_id' => 15,
                'name_ar' => 'معاتقة',
                'name_ascii' => 'Maatkas',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            190 => 
            array (
                'id' => 191,
                'wilaya_id' => 16,
                'name_ar' => 'حسين داي',
                'name_ascii' => 'Hussein Dey',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            191 => 
            array (
                'id' => 192,
                'wilaya_id' => 16,
                'name_ar' => 'براقي',
                'name_ascii' => 'Baraki',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            192 => 
            array (
                'id' => 193,
                'wilaya_id' => 16,
                'name_ar' => 'الدار البيضاء',
                'name_ascii' => 'Dar El Beida',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            193 => 
            array (
                'id' => 194,
                'wilaya_id' => 16,
                'name_ar' => 'بئر توتة',
                'name_ascii' => 'Birtouta',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            194 => 
            array (
                'id' => 195,
                'wilaya_id' => 16,
                'name_ar' => 'الرويبة',
                'name_ascii' => 'Rouiba',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            195 => 
            array (
                'id' => 196,
                'wilaya_id' => 16,
                'name_ar' => 'زرالدة',
                'name_ascii' => 'Zeralda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            196 => 
            array (
                'id' => 197,
                'wilaya_id' => 16,
                'name_ar' => 'الدرارية',
                'name_ascii' => 'Draria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            197 => 
            array (
                'id' => 198,
                'wilaya_id' => 16,
                'name_ar' => 'الشراقة',
                'name_ascii' => 'Cheraga',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            198 => 
            array (
                'id' => 199,
                'wilaya_id' => 16,
                'name_ar' => 'سيدي امحمد',
                'name_ascii' => 'Sidi M\'hamed',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            199 => 
            array (
                'id' => 200,
                'wilaya_id' => 16,
                'name_ar' => 'بئر مراد رايس',
                'name_ascii' => 'Bir Mourad Rais',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            200 => 
            array (
                'id' => 201,
                'wilaya_id' => 16,
                'name_ar' => 'باب الوادي',
                'name_ascii' => 'Bab El Oued',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            201 => 
            array (
                'id' => 202,
                'wilaya_id' => 16,
                'name_ar' => 'بوزريعة',
                'name_ascii' => 'Bouzareah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            202 => 
            array (
                'id' => 203,
                'wilaya_id' => 16,
                'name_ar' => 'الحراش',
                'name_ascii' => 'El Harrach',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            203 => 
            array (
                'id' => 204,
                'wilaya_id' => 17,
                'name_ar' => 'حاسي بحبح',
                'name_ascii' => 'Hassi Bahbah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            204 => 
            array (
                'id' => 205,
                'wilaya_id' => 17,
                'name_ar' => 'عين الإبل',
                'name_ascii' => 'Ain El Ibel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            205 => 
            array (
                'id' => 206,
                'wilaya_id' => 17,
                'name_ar' => 'الشارف',
                'name_ascii' => 'Charef',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            206 => 
            array (
                'id' => 207,
                'wilaya_id' => 17,
                'name_ar' => 'دار الشيوخ',
                'name_ascii' => 'Dar Chioukh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            207 => 
            array (
                'id' => 208,
                'wilaya_id' => 17,
                'name_ar' => 'حد الصحاري',
                'name_ascii' => 'Had Sahary',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            208 => 
            array (
                'id' => 209,
                'wilaya_id' => 17,
                'name_ar' => 'سيدي لعجال',
                'name_ascii' => 'Sidi Laadjel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            209 => 
            array (
                'id' => 210,
                'wilaya_id' => 17,
                'name_ar' => 'مسعد',
                'name_ascii' => 'Messaad',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            210 => 
            array (
                'id' => 211,
                'wilaya_id' => 17,
                'name_ar' => 'الادريسية',
                'name_ascii' => 'El Idrissia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            211 => 
            array (
                'id' => 212,
                'wilaya_id' => 17,
                'name_ar' => 'الجلفة',
                'name_ascii' => 'Djelfa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            212 => 
            array (
                'id' => 213,
                'wilaya_id' => 17,
                'name_ar' => 'بيرين',
                'name_ascii' => 'Birine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            213 => 
            array (
                'id' => 214,
                'wilaya_id' => 17,
                'name_ar' => 'فيض البطمة',
                'name_ascii' => 'Faidh El Botma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            214 => 
            array (
                'id' => 215,
                'wilaya_id' => 17,
                'name_ar' => 'عين وسارة',
                'name_ascii' => 'Ain Oussera',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            215 => 
            array (
                'id' => 216,
                'wilaya_id' => 18,
                'name_ar' => 'جيجل',
                'name_ascii' => 'Jijel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            216 => 
            array (
                'id' => 217,
                'wilaya_id' => 18,
                'name_ar' => 'العوانة',
                'name_ascii' => 'El Aouana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            217 => 
            array (
                'id' => 218,
                'wilaya_id' => 18,
                'name_ar' => 'زيامة منصورية',
                'name_ascii' => 'Ziamah Mansouriah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            218 => 
            array (
                'id' => 219,
                'wilaya_id' => 18,
                'name_ar' => 'الطاهير',
                'name_ascii' => 'Taher',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            219 => 
            array (
                'id' => 220,
                'wilaya_id' => 18,
                'name_ar' => 'الشقفة',
                'name_ascii' => 'Chekfa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            220 => 
            array (
                'id' => 221,
                'wilaya_id' => 18,
                'name_ar' => 'الميلية',
                'name_ascii' => 'El Milia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            221 => 
            array (
                'id' => 222,
                'wilaya_id' => 18,
                'name_ar' => 'سيدي معروف',
                'name_ascii' => 'Sidi Marouf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            222 => 
            array (
                'id' => 223,
                'wilaya_id' => 18,
                'name_ar' => 'السطارة',
                'name_ascii' => 'Settara',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            223 => 
            array (
                'id' => 224,
                'wilaya_id' => 18,
                'name_ar' => 'العنصر',
                'name_ascii' => 'El Ancer',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            224 => 
            array (
                'id' => 225,
                'wilaya_id' => 18,
                'name_ar' => 'جيملة',
                'name_ascii' => 'Djimla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            225 => 
            array (
                'id' => 226,
                'wilaya_id' => 18,
                'name_ar' => 'تاكسنة',
                'name_ascii' => 'Texenna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            226 => 
            array (
                'id' => 227,
                'wilaya_id' => 19,
                'name_ar' => 'صالح باي',
                'name_ascii' => 'Salah Bey',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            227 => 
            array (
                'id' => 228,
                'wilaya_id' => 19,
                'name_ar' => 'عموشة',
                'name_ascii' => 'Amoucha',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            228 => 
            array (
                'id' => 229,
                'wilaya_id' => 19,
                'name_ar' => 'عين أرنات',
                'name_ascii' => 'Ain Arnat',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            229 => 
            array (
                'id' => 230,
                'wilaya_id' => 19,
                'name_ar' => 'عين ولمان',
                'name_ascii' => 'Ain Oulmene',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            230 => 
            array (
                'id' => 231,
                'wilaya_id' => 19,
                'name_ar' => 'بوعنداس',
                'name_ascii' => 'Bouandas',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            231 => 
            array (
                'id' => 232,
                'wilaya_id' => 19,
                'name_ar' => 'حمام السخنة',
                'name_ascii' => 'Hammam Sokhna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            232 => 
            array (
                'id' => 233,
                'wilaya_id' => 19,
                'name_ar' => 'عين أزال',
                'name_ascii' => 'Ain Azel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            233 => 
            array (
                'id' => 234,
                'wilaya_id' => 19,
                'name_ar' => 'قنزات',
                'name_ascii' => 'Guenzet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            234 => 
            array (
                'id' => 235,
                'wilaya_id' => 19,
                'name_ar' => 'بوقاعة',
                'name_ascii' => 'Bougaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            235 => 
            array (
                'id' => 236,
                'wilaya_id' => 19,
                'name_ar' => 'حمام قرقور',
                'name_ascii' => 'Hammam Guergour',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            236 => 
            array (
                'id' => 237,
                'wilaya_id' => 19,
                'name_ar' => 'سطيف',
                'name_ascii' => 'Setif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            237 => 
            array (
                'id' => 238,
                'wilaya_id' => 19,
                'name_ar' => 'عين الكبيرة',
                'name_ascii' => 'Ain El Kebira',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            238 => 
            array (
                'id' => 239,
                'wilaya_id' => 19,
                'name_ar' => 'بني عزيز',
                'name_ascii' => 'Beni Aziz',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            239 => 
            array (
                'id' => 240,
                'wilaya_id' => 19,
                'name_ar' => 'بئر العرش',
                'name_ascii' => 'Bir El Arch',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            240 => 
            array (
                'id' => 241,
                'wilaya_id' => 19,
                'name_ar' => 'ماوكلان',
                'name_ascii' => 'Maoklane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            241 => 
            array (
                'id' => 242,
                'wilaya_id' => 19,
                'name_ar' => 'بابور',
                'name_ascii' => 'Babor',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            242 => 
            array (
                'id' => 243,
                'wilaya_id' => 19,
                'name_ar' => 'قجال',
                'name_ascii' => 'Guidjel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            243 => 
            array (
                'id' => 244,
                'wilaya_id' => 19,
                'name_ar' => 'العلمة',
                'name_ascii' => 'El Eulma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            244 => 
            array (
                'id' => 245,
                'wilaya_id' => 19,
                'name_ar' => 'جميلة',
                'name_ascii' => 'Djemila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            245 => 
            array (
                'id' => 246,
                'wilaya_id' => 19,
                'name_ar' => 'بني ورتيلان',
                'name_ascii' => 'Beni Ourtilane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            246 => 
            array (
                'id' => 247,
                'wilaya_id' => 20,
                'name_ar' => 'سعيدة',
                'name_ascii' => 'Saida',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            247 => 
            array (
                'id' => 248,
                'wilaya_id' => 20,
                'name_ar' => 'أولاد ابراهيم',
                'name_ascii' => 'Ouled Brahim',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            248 => 
            array (
                'id' => 249,
                'wilaya_id' => 20,
                'name_ar' => 'الحساسنة',
                'name_ascii' => 'El Hassasna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            249 => 
            array (
                'id' => 250,
                'wilaya_id' => 20,
                'name_ar' => 'سيدي بوبكر',
                'name_ascii' => 'Sidi Boubekeur',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            250 => 
            array (
                'id' => 251,
                'wilaya_id' => 20,
                'name_ar' => 'يوب',
                'name_ascii' => 'Youb',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            251 => 
            array (
                'id' => 252,
                'wilaya_id' => 20,
                'name_ar' => 'عين الحجر',
                'name_ascii' => 'Ain El Hadjar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            252 => 
            array (
                'id' => 253,
                'wilaya_id' => 21,
                'name_ar' => 'سيدي مزغيش',
                'name_ascii' => 'Sidi Mezghiche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            253 => 
            array (
                'id' => 254,
                'wilaya_id' => 21,
                'name_ar' => 'الحروش',
                'name_ascii' => 'El Harrouch',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            254 => 
            array (
                'id' => 255,
                'wilaya_id' => 21,
                'name_ar' => 'الحدائق',
                'name_ascii' => 'El Hadaiek',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            255 => 
            array (
                'id' => 256,
                'wilaya_id' => 21,
                'name_ar' => 'رمضان جمال',
                'name_ascii' => 'Ramdane Djamel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            256 => 
            array (
                'id' => 257,
                'wilaya_id' => 21,
                'name_ar' => 'تمالوس',
                'name_ascii' => 'Tamalous',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            257 => 
            array (
                'id' => 258,
                'wilaya_id' => 21,
                'name_ar' => 'عين قشرة',
                'name_ascii' => 'Ain Kechra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            258 => 
            array (
                'id' => 259,
                'wilaya_id' => 21,
                'name_ar' => 'أم الطوب',
                'name_ascii' => 'Oum Toub',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            259 => 
            array (
                'id' => 260,
                'wilaya_id' => 21,
                'name_ar' => 'عزابة',
                'name_ascii' => 'Azzaba',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            260 => 
            array (
                'id' => 261,
                'wilaya_id' => 21,
                'name_ar' => 'الزيتونة',
                'name_ascii' => 'Zitouna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            261 => 
            array (
                'id' => 262,
                'wilaya_id' => 21,
                'name_ar' => 'أولاد عطية',
                'name_ascii' => 'Ouled Attia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            262 => 
            array (
                'id' => 263,
                'wilaya_id' => 21,
                'name_ar' => 'القل',
                'name_ascii' => 'Collo',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            263 => 
            array (
                'id' => 264,
                'wilaya_id' => 21,
                'name_ar' => 'بن عزوز',
                'name_ascii' => 'Ben Azzouz',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            264 => 
            array (
                'id' => 265,
                'wilaya_id' => 21,
                'name_ar' => 'سكيكدة',
                'name_ascii' => 'Skikda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            265 => 
            array (
                'id' => 266,
                'wilaya_id' => 22,
                'name_ar' => 'سيدي علي بن يوب',
                'name_ascii' => 'Sidi Ali Ben Youb',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            266 => 
            array (
                'id' => 267,
                'wilaya_id' => 22,
                'name_ar' => 'مولاي سليسن',
                'name_ascii' => 'Moulay Slissen',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            267 => 
            array (
                'id' => 268,
                'wilaya_id' => 22,
                'name_ar' => 'تنيرة',
                'name_ascii' => 'Tenira',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            268 => 
            array (
                'id' => 269,
                'wilaya_id' => 22,
                'name_ar' => 'مرين',
                'name_ascii' => 'Merine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            269 => 
            array (
                'id' => 270,
                'wilaya_id' => 22,
                'name_ar' => 'سيدي لحسن',
                'name_ascii' => 'Sidi Lahcene',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            270 => 
            array (
                'id' => 271,
                'wilaya_id' => 22,
                'name_ar' => 'عين البرد',
                'name_ascii' => 'Ain El Berd',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            271 => 
            array (
                'id' => 272,
                'wilaya_id' => 22,
                'name_ar' => 'بن باديس',
                'name_ascii' => 'Ben Badis',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            272 => 
            array (
                'id' => 273,
                'wilaya_id' => 22,
                'name_ar' => 'سفيزف',
                'name_ascii' => 'Sfisef',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            273 => 
            array (
                'id' => 274,
                'wilaya_id' => 22,
                'name_ar' => 'مرحوم',
                'name_ascii' => 'Marhoum',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            274 => 
            array (
                'id' => 275,
                'wilaya_id' => 22,
                'name_ar' => 'راس الماء',
                'name_ascii' => 'Ras El Ma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            275 => 
            array (
                'id' => 276,
                'wilaya_id' => 22,
                'name_ar' => 'سيدي بلعباس',
                'name_ascii' => 'Sidi Bel Abbes',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            276 => 
            array (
                'id' => 277,
                'wilaya_id' => 22,
                'name_ar' => 'تسالة',
                'name_ascii' => 'Tessala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            277 => 
            array (
                'id' => 278,
                'wilaya_id' => 22,
                'name_ar' => 'مصطفى بن ابراهيم',
                'name_ascii' => 'Mostefa  Ben Brahim',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            278 => 
            array (
                'id' => 279,
                'wilaya_id' => 22,
                'name_ar' => 'تلاغ',
                'name_ascii' => 'Telagh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            279 => 
            array (
                'id' => 280,
                'wilaya_id' => 22,
                'name_ar' => 'سيدي علي بوسيدي',
                'name_ascii' => 'Sidi Ali Boussidi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            280 => 
            array (
                'id' => 281,
                'wilaya_id' => 23,
                'name_ar' => 'عنابة',
                'name_ascii' => 'Annaba',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            281 => 
            array (
                'id' => 282,
                'wilaya_id' => 23,
                'name_ar' => 'برحال',
                'name_ascii' => 'Berrahal',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            282 => 
            array (
                'id' => 283,
                'wilaya_id' => 23,
                'name_ar' => 'الحجار',
                'name_ascii' => 'El Hadjar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            283 => 
            array (
                'id' => 284,
                'wilaya_id' => 23,
                'name_ar' => 'البوني',
                'name_ascii' => 'El Bouni',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            284 => 
            array (
                'id' => 285,
                'wilaya_id' => 23,
                'name_ar' => 'عين الباردة',
                'name_ascii' => 'Ain El Berda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            285 => 
            array (
                'id' => 286,
                'wilaya_id' => 23,
                'name_ar' => 'شطايبي',
                'name_ascii' => 'Chetaibi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            286 => 
            array (
                'id' => 287,
                'wilaya_id' => 24,
                'name_ar' => 'قلعة بوصبع',
                'name_ascii' => 'Guelaat Bousbaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            287 => 
            array (
                'id' => 288,
                'wilaya_id' => 24,
                'name_ar' => 'حمام دباغ',
                'name_ascii' => 'Hammam Debagh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            288 => 
            array (
                'id' => 289,
                'wilaya_id' => 24,
                'name_ar' => 'حمام النبايل',
                'name_ascii' => 'Hammam N\'bails',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            289 => 
            array (
                'id' => 290,
                'wilaya_id' => 24,
                'name_ar' => 'قالمة',
                'name_ascii' => 'Guelma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            290 => 
            array (
                'id' => 291,
                'wilaya_id' => 24,
                'name_ar' => 'بوشقوف',
                'name_ascii' => 'Bouchegouf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            291 => 
            array (
                'id' => 292,
                'wilaya_id' => 24,
                'name_ar' => 'هيليوبوليس',
                'name_ascii' => 'Heliopolis',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            292 => 
            array (
                'id' => 293,
                'wilaya_id' => 24,
                'name_ar' => 'عين حساينية',
                'name_ascii' => 'Ain Hessainia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            293 => 
            array (
                'id' => 294,
                'wilaya_id' => 24,
                'name_ar' => 'وادي الزناتي',
                'name_ascii' => 'Oued Zenati',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            294 => 
            array (
                'id' => 295,
                'wilaya_id' => 24,
                'name_ar' => 'عين مخلوف',
                'name_ascii' => 'Ain Makhlouf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            295 => 
            array (
                'id' => 296,
                'wilaya_id' => 24,
                'name_ar' => 'خزارة',
                'name_ascii' => 'Khezaras',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            296 => 
            array (
                'id' => 297,
                'wilaya_id' => 25,
                'name_ar' => 'حامة بوزيان',
                'name_ascii' => 'Hamma Bouziane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            297 => 
            array (
                'id' => 298,
                'wilaya_id' => 25,
                'name_ar' => 'زيغود يوسف',
                'name_ascii' => 'Zighoud Youcef',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            298 => 
            array (
                'id' => 299,
                'wilaya_id' => 25,
                'name_ar' => 'الخروب',
                'name_ascii' => 'El Khroub',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            299 => 
            array (
                'id' => 300,
                'wilaya_id' => 25,
                'name_ar' => 'عين عبيد',
                'name_ascii' => 'Ain Abid',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            300 => 
            array (
                'id' => 301,
                'wilaya_id' => 25,
                'name_ar' => 'ابن زياد',
                'name_ascii' => 'Ibn Ziad',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            301 => 
            array (
                'id' => 302,
                'wilaya_id' => 25,
                'name_ar' => 'قسنطينة',
                'name_ascii' => 'Constantine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            302 => 
            array (
                'id' => 303,
                'wilaya_id' => 26,
                'name_ar' => 'أولاد عنتر',
                'name_ascii' => 'Ouled Antar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            303 => 
            array (
                'id' => 304,
                'wilaya_id' => 26,
                'name_ar' => 'السواقي',
                'name_ascii' => 'Souaghi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            304 => 
            array (
                'id' => 305,
                'wilaya_id' => 26,
                'name_ar' => 'قصر البخاري',
                'name_ascii' => 'Ksar El Boukhari',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            305 => 
            array (
                'id' => 306,
                'wilaya_id' => 26,
                'name_ar' => 'العزيزية',
                'name_ascii' => 'El Azizia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            306 => 
            array (
                'id' => 307,
                'wilaya_id' => 26,
                'name_ar' => 'الشهبونية',
                'name_ascii' => 'Chahbounia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            307 => 
            array (
                'id' => 308,
                'wilaya_id' => 26,
                'name_ar' => 'عوامري',
                'name_ascii' => 'Ouamri',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            308 => 
            array (
                'id' => 309,
                'wilaya_id' => 26,
                'name_ar' => 'بني سليمان',
                'name_ascii' => 'Beni Slimane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            309 => 
            array (
                'id' => 310,
                'wilaya_id' => 26,
                'name_ar' => 'سي المحجوب',
                'name_ascii' => 'Si Mahdjoub',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            310 => 
            array (
                'id' => 311,
                'wilaya_id' => 26,
                'name_ar' => 'البرواقية',
                'name_ascii' => 'Berrouaghia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            311 => 
            array (
                'id' => 312,
                'wilaya_id' => 26,
                'name_ar' => 'سغوان',
                'name_ascii' => 'Seghouane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            312 => 
            array (
                'id' => 313,
                'wilaya_id' => 26,
                'name_ar' => 'تابلاط',
                'name_ascii' => 'Tablat',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            313 => 
            array (
                'id' => 314,
                'wilaya_id' => 26,
                'name_ar' => 'المدية',
                'name_ascii' => 'Medea',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            314 => 
            array (
                'id' => 315,
                'wilaya_id' => 26,
                'name_ar' => 'وزرة',
                'name_ascii' => 'Ouzera',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            315 => 
            array (
                'id' => 316,
                'wilaya_id' => 26,
                'name_ar' => 'عين بوسيف',
                'name_ascii' => 'Ain Boucif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            316 => 
            array (
                'id' => 317,
                'wilaya_id' => 26,
                'name_ar' => 'العمارية',
                'name_ascii' => 'El Omaria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            317 => 
            array (
                'id' => 318,
                'wilaya_id' => 26,
                'name_ar' => 'القلب الكبير',
                'name_ascii' => 'Guelb El Kebir',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            318 => 
            array (
                'id' => 319,
                'wilaya_id' => 26,
                'name_ar' => 'شلالة العذاورة',
                'name_ascii' => 'Chellalat El Adhaoura',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            319 => 
            array (
                'id' => 320,
                'wilaya_id' => 26,
                'name_ar' => 'سيدي نعمان',
                'name_ascii' => 'Sidi Naamane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            320 => 
            array (
                'id' => 321,
                'wilaya_id' => 26,
                'name_ar' => 'عزيز',
                'name_ascii' => 'Aziz',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            321 => 
            array (
                'id' => 322,
                'wilaya_id' => 27,
                'name_ar' => 'عين نويسي',
                'name_ascii' => 'Ain Nouicy',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            322 => 
            array (
                'id' => 323,
                'wilaya_id' => 27,
                'name_ar' => 'عين تادلس',
                'name_ascii' => 'Ain Tedeles',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            323 => 
            array (
                'id' => 324,
                'wilaya_id' => 27,
                'name_ar' => 'حاسي ماماش',
                'name_ascii' => 'Hassi Mameche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            324 => 
            array (
                'id' => 325,
                'wilaya_id' => 27,
                'name_ar' => 'خير الدين',
                'name_ascii' => 'Kheir Eddine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            325 => 
            array (
                'id' => 326,
                'wilaya_id' => 27,
                'name_ar' => 'سيدي علي',
                'name_ascii' => 'Sidi Ali',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            326 => 
            array (
                'id' => 327,
                'wilaya_id' => 27,
                'name_ar' => 'سيدي لخضر',
                'name_ascii' => 'Sidi Lakhdar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            327 => 
            array (
                'id' => 328,
                'wilaya_id' => 27,
                'name_ar' => 'مستغانم',
                'name_ascii' => 'Mostaganem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            328 => 
            array (
                'id' => 329,
                'wilaya_id' => 27,
                'name_ar' => 'عشعاشة',
                'name_ascii' => 'Achaacha',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            329 => 
            array (
                'id' => 330,
                'wilaya_id' => 27,
                'name_ar' => 'بوقيراط',
                'name_ascii' => 'Bouguirat',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            330 => 
            array (
                'id' => 331,
                'wilaya_id' => 27,
                'name_ar' => 'ماسرة',
                'name_ascii' => 'Mesra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            331 => 
            array (
                'id' => 332,
                'wilaya_id' => 28,
                'name_ar' => 'شلال',
                'name_ascii' => 'Chellal',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            332 => 
            array (
                'id' => 333,
                'wilaya_id' => 28,
                'name_ar' => 'مقرة',
                'name_ascii' => 'Magra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            333 => 
            array (
                'id' => 334,
                'wilaya_id' => 28,
                'name_ar' => 'سيدي عيسى',
                'name_ascii' => 'Sidi Aissa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            334 => 
            array (
                'id' => 335,
                'wilaya_id' => 28,
                'name_ar' => 'عين الحجل',
                'name_ascii' => 'Ain El Hadjel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            335 => 
            array (
                'id' => 336,
                'wilaya_id' => 28,
                'name_ar' => 'بوسعادة',
                'name_ascii' => 'Bousaada',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            336 => 
            array (
                'id' => 337,
                'wilaya_id' => 28,
                'name_ar' => 'أولاد سيدي ابراهيم',
                'name_ascii' => 'Ouled Sidi Brahim',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            337 => 
            array (
                'id' => 338,
                'wilaya_id' => 28,
                'name_ar' => 'سيدي عامر',
                'name_ascii' => 'Sidi Ameur',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            338 => 
            array (
                'id' => 339,
                'wilaya_id' => 28,
                'name_ar' => 'بن سرور',
                'name_ascii' => 'Ben Srour',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            339 => 
            array (
                'id' => 340,
                'wilaya_id' => 28,
                'name_ar' => 'عين الملح',
                'name_ascii' => 'Ain El Melh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            340 => 
            array (
                'id' => 341,
                'wilaya_id' => 28,
                'name_ar' => 'امجدل',
                'name_ascii' => 'Medjedel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            341 => 
            array (
                'id' => 342,
                'wilaya_id' => 28,
                'name_ar' => 'جبل مساعد',
                'name_ascii' => 'Djebel Messaad',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            342 => 
            array (
                'id' => 343,
                'wilaya_id' => 28,
                'name_ar' => 'المسيلة',
                'name_ascii' => 'M\'sila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            343 => 
            array (
                'id' => 344,
                'wilaya_id' => 28,
                'name_ar' => 'حمام الضلعة',
                'name_ascii' => 'Hammam Dalaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            344 => 
            array (
                'id' => 345,
                'wilaya_id' => 28,
                'name_ar' => 'أولاد دراج',
                'name_ascii' => 'Ouled Derradj',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            345 => 
            array (
                'id' => 346,
                'wilaya_id' => 28,
                'name_ar' => 'خبانة',
                'name_ascii' => 'Khoubana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            346 => 
            array (
                'id' => 347,
                'wilaya_id' => 29,
                'name_ar' => 'وادي الأبطال',
                'name_ascii' => 'Oued El Abtal',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            347 => 
            array (
                'id' => 348,
                'wilaya_id' => 29,
                'name_ar' => 'المحمدية',
                'name_ascii' => 'Mohammadia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            348 => 
            array (
                'id' => 349,
                'wilaya_id' => 29,
                'name_ar' => 'تيغنيف',
                'name_ascii' => 'Tighennif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            349 => 
            array (
                'id' => 350,
                'wilaya_id' => 29,
                'name_ar' => 'زهانة',
                'name_ascii' => 'Zahana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            350 => 
            array (
                'id' => 351,
                'wilaya_id' => 29,
                'name_ar' => 'عقاز',
                'name_ascii' => 'Oggaz',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            351 => 
            array (
                'id' => 352,
                'wilaya_id' => 29,
                'name_ar' => 'سيق',
                'name_ascii' => 'Sig',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            352 => 
            array (
                'id' => 353,
                'wilaya_id' => 29,
                'name_ar' => 'عين فارس',
                'name_ascii' => 'Ain Fares',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            353 => 
            array (
                'id' => 354,
                'wilaya_id' => 29,
                'name_ar' => 'بوحنيفية',
                'name_ascii' => 'Bouhanifia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            354 => 
            array (
                'id' => 355,
                'wilaya_id' => 29,
                'name_ar' => 'عوف',
                'name_ascii' => 'Aouf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            355 => 
            array (
                'id' => 356,
                'wilaya_id' => 29,
                'name_ar' => 'وادي التاغية',
                'name_ascii' => 'Oued Taria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            356 => 
            array (
                'id' => 357,
                'wilaya_id' => 29,
                'name_ar' => 'عين فكان',
                'name_ascii' => 'Ain Fekan',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            357 => 
            array (
                'id' => 358,
                'wilaya_id' => 29,
                'name_ar' => 'البرج',
                'name_ascii' => 'El Bordj',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            358 => 
            array (
                'id' => 359,
                'wilaya_id' => 29,
                'name_ar' => 'غريس',
                'name_ascii' => 'Ghriss',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            359 => 
            array (
                'id' => 360,
                'wilaya_id' => 29,
                'name_ar' => 'معسكر',
                'name_ascii' => 'Mascara',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            360 => 
            array (
                'id' => 361,
                'wilaya_id' => 29,
                'name_ar' => 'تيزي',
                'name_ascii' => 'Tizi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            361 => 
            array (
                'id' => 362,
                'wilaya_id' => 29,
                'name_ar' => 'الحشم',
                'name_ascii' => 'Hachem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            362 => 
            array (
                'id' => 363,
                'wilaya_id' => 30,
                'name_ar' => 'ورقلة',
                'name_ascii' => 'Ouargla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            363 => 
            array (
                'id' => 364,
                'wilaya_id' => 30,
                'name_ar' => 'حاسي مسعود',
                'name_ascii' => 'Hassi Messaoud',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            364 => 
            array (
                'id' => 365,
                'wilaya_id' => 30,
                'name_ar' => 'سيدي خويلد',
                'name_ascii' => 'Sidi Khouiled',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            365 => 
            array (
                'id' => 366,
                'wilaya_id' => 30,
                'name_ar' => 'البرمة',
                'name_ascii' => 'El Borma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            366 => 
            array (
                'id' => 367,
                'wilaya_id' => 30,
                'name_ar' => 'انقوسة',
                'name_ascii' => 'N\'goussa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            367 => 
            array (
                'id' => 368,
                'wilaya_id' => 31,
                'name_ar' => 'السانية',
                'name_ascii' => 'Es Senia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            368 => 
            array (
                'id' => 369,
                'wilaya_id' => 31,
                'name_ar' => 'قديل',
                'name_ascii' => 'Gdyel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            369 => 
            array (
                'id' => 370,
                'wilaya_id' => 31,
                'name_ar' => 'بئر الجير',
                'name_ascii' => 'Bir El Djir',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            370 => 
            array (
                'id' => 371,
                'wilaya_id' => 31,
                'name_ar' => 'أرزيو',
                'name_ascii' => 'Arzew',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            371 => 
            array (
                'id' => 372,
                'wilaya_id' => 31,
                'name_ar' => 'بطيوة',
                'name_ascii' => 'Bethioua',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            372 => 
            array (
                'id' => 373,
                'wilaya_id' => 31,
                'name_ar' => 'عين الترك',
                'name_ascii' => 'Ain Turk',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            373 => 
            array (
                'id' => 374,
                'wilaya_id' => 31,
                'name_ar' => 'وهران',
                'name_ascii' => 'Oran',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            374 => 
            array (
                'id' => 375,
                'wilaya_id' => 31,
                'name_ar' => 'وادي تليلات',
                'name_ascii' => 'Oued Tlelat',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            375 => 
            array (
                'id' => 376,
                'wilaya_id' => 31,
                'name_ar' => 'بوتليليس',
                'name_ascii' => 'Boutlelis',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            376 => 
            array (
                'id' => 377,
                'wilaya_id' => 32,
                'name_ar' => 'الأبيض سيدي الشيخ',
                'name_ascii' => 'Labiodh Sidi Cheikh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            377 => 
            array (
                'id' => 378,
                'wilaya_id' => 32,
                'name_ar' => 'بريزينة',
                'name_ascii' => 'Brezina',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            378 => 
            array (
                'id' => 379,
                'wilaya_id' => 32,
                'name_ar' => 'بوعلام',
                'name_ascii' => 'Boualem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            379 => 
            array (
                'id' => 380,
                'wilaya_id' => 32,
                'name_ar' => 'بوقطب',
                'name_ascii' => 'Bougtoub',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            380 => 
            array (
                'id' => 381,
                'wilaya_id' => 32,
                'name_ar' => 'البيض',
                'name_ascii' => 'El Bayadh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            381 => 
            array (
                'id' => 382,
                'wilaya_id' => 32,
                'name_ar' => 'رقاصة',
                'name_ascii' => 'Rogassa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            382 => 
            array (
                'id' => 383,
                'wilaya_id' => 32,
                'name_ar' => 'شلالة',
                'name_ascii' => 'Chellala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            383 => 
            array (
                'id' => 384,
                'wilaya_id' => 32,
                'name_ar' => 'بوسمغون',
                'name_ascii' => 'Boussemghoun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            384 => 
            array (
                'id' => 385,
                'wilaya_id' => 33,
                'name_ar' => 'إن أمناس',
                'name_ascii' => 'In Amenas',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            385 => 
            array (
                'id' => 386,
                'wilaya_id' => 33,
                'name_ar' => 'إيليزي',
                'name_ascii' => 'Illizi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            386 => 
            array (
                'id' => 387,
                'wilaya_id' => 34,
                'name_ar' => 'الحمادية',
                'name_ascii' => 'El Hamadia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            387 => 
            array (
                'id' => 388,
                'wilaya_id' => 34,
                'name_ar' => 'المنصورة',
                'name_ascii' => 'Mansourah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            388 => 
            array (
                'id' => 389,
                'wilaya_id' => 34,
                'name_ar' => 'عين تاغروت',
                'name_ascii' => 'Ain Taghrout',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            389 => 
            array (
                'id' => 390,
                'wilaya_id' => 34,
                'name_ar' => 'برج الغدير',
                'name_ascii' => 'Bordj Ghedir',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            390 => 
            array (
                'id' => 391,
                'wilaya_id' => 34,
                'name_ar' => 'بئر قاصد علي',
                'name_ascii' => 'Bir Kasdali',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            391 => 
            array (
                'id' => 392,
                'wilaya_id' => 34,
                'name_ar' => 'جعافرة',
                'name_ascii' => 'Djaafra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            392 => 
            array (
                'id' => 393,
                'wilaya_id' => 34,
                'name_ar' => 'مجانة',
                'name_ascii' => 'Medjana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            393 => 
            array (
                'id' => 394,
                'wilaya_id' => 34,
                'name_ar' => 'رأس الوادي',
                'name_ascii' => 'Ras El Oued',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            394 => 
            array (
                'id' => 395,
                'wilaya_id' => 34,
                'name_ar' => 'برج زمورة',
                'name_ascii' => 'Bordj Zemmoura',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            395 => 
            array (
                'id' => 396,
                'wilaya_id' => 34,
                'name_ar' => 'برج بوعريريج',
                'name_ascii' => 'Bordj Bou Arreridj',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            396 => 
            array (
                'id' => 397,
                'wilaya_id' => 35,
                'name_ar' => 'بودواو',
                'name_ascii' => 'Boudouaou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            397 => 
            array (
                'id' => 398,
                'wilaya_id' => 35,
                'name_ar' => 'دلس',
                'name_ascii' => 'Dellys',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            398 => 
            array (
                'id' => 399,
                'wilaya_id' => 35,
                'name_ar' => 'الثنية',
                'name_ascii' => 'Thenia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            399 => 
            array (
                'id' => 400,
                'wilaya_id' => 35,
                'name_ar' => 'خميس الخشنة',
                'name_ascii' => 'Khemis El Khechna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            400 => 
            array (
                'id' => 401,
                'wilaya_id' => 35,
                'name_ar' => 'يسر',
                'name_ascii' => 'Isser',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            401 => 
            array (
                'id' => 402,
                'wilaya_id' => 35,
                'name_ar' => 'برج منايل',
                'name_ascii' => 'Bordj Menaiel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            402 => 
            array (
                'id' => 403,
                'wilaya_id' => 35,
                'name_ar' => 'الناصرية',
                'name_ascii' => 'Naciria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            403 => 
            array (
                'id' => 404,
                'wilaya_id' => 35,
                'name_ar' => 'بغلية',
                'name_ascii' => 'Baghlia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            404 => 
            array (
                'id' => 405,
                'wilaya_id' => 35,
                'name_ar' => 'بومرداس',
                'name_ascii' => 'Boumerdes',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            405 => 
            array (
                'id' => 406,
                'wilaya_id' => 36,
                'name_ar' => 'الطارف',
                'name_ascii' => 'El Tarf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            406 => 
            array (
                'id' => 407,
                'wilaya_id' => 36,
                'name_ar' => 'البسباس',
                'name_ascii' => 'Besbes',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            407 => 
            array (
                'id' => 408,
                'wilaya_id' => 36,
                'name_ar' => 'بوحجار',
                'name_ascii' => 'Bouhadjar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            408 => 
            array (
                'id' => 409,
                'wilaya_id' => 36,
                'name_ar' => 'بن مهيدي',
                'name_ascii' => 'Ben M\'hidi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            409 => 
            array (
                'id' => 410,
                'wilaya_id' => 36,
                'name_ar' => 'الذرعان',
                'name_ascii' => 'Drean',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            410 => 
            array (
                'id' => 411,
                'wilaya_id' => 36,
                'name_ar' => 'القالة',
                'name_ascii' => 'El Kala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            411 => 
            array (
                'id' => 412,
                'wilaya_id' => 36,
                'name_ar' => 'بوثلجة',
                'name_ascii' => 'Bouteldja',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            412 => 
            array (
                'id' => 413,
                'wilaya_id' => 37,
                'name_ar' => 'تندوف',
                'name_ascii' => 'Tindouf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            413 => 
            array (
                'id' => 414,
                'wilaya_id' => 38,
                'name_ar' => 'خميستي',
                'name_ascii' => 'Khemisti',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            414 => 
            array (
                'id' => 415,
                'wilaya_id' => 38,
                'name_ar' => 'ثنية الاحد',
                'name_ascii' => 'Theniet El Had',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            415 => 
            array (
                'id' => 416,
                'wilaya_id' => 38,
                'name_ar' => 'تيسمسيلت',
                'name_ascii' => 'Tissemsilt',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            416 => 
            array (
                'id' => 417,
                'wilaya_id' => 38,
                'name_ar' => 'لرجام',
                'name_ascii' => 'Lardjem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            417 => 
            array (
                'id' => 418,
                'wilaya_id' => 38,
                'name_ar' => 'برج بونعامة',
                'name_ascii' => 'Bordj Bounaama',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            418 => 
            array (
                'id' => 419,
                'wilaya_id' => 38,
                'name_ar' => 'عماري',
                'name_ascii' => 'Ammari',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            419 => 
            array (
                'id' => 420,
                'wilaya_id' => 38,
                'name_ar' => 'الأزهرية',
                'name_ascii' => 'Lazharia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            420 => 
            array (
                'id' => 421,
                'wilaya_id' => 38,
                'name_ar' => 'برج الأمير عبد القادر',
                'name_ascii' => 'Bordj Emir Abdelkader',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            421 => 
            array (
                'id' => 422,
                'wilaya_id' => 39,
                'name_ar' => 'الطالب العربي',
                'name_ascii' => 'Taleb Larbi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            422 => 
            array (
                'id' => 423,
                'wilaya_id' => 39,
                'name_ar' => 'الرباح',
                'name_ascii' => 'Robbah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            423 => 
            array (
                'id' => 424,
                'wilaya_id' => 39,
                'name_ar' => 'المقرن',
                'name_ascii' => 'Magrane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            424 => 
            array (
                'id' => 425,
                'wilaya_id' => 39,
                'name_ar' => 'اميه وانسة',
                'name_ascii' => 'Mih Ouensa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            425 => 
            array (
                'id' => 426,
                'wilaya_id' => 39,
                'name_ar' => 'الوادي',
                'name_ascii' => 'El Oued',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            426 => 
            array (
                'id' => 427,
                'wilaya_id' => 39,
                'name_ar' => 'البياضة',
                'name_ascii' => 'Bayadha',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            427 => 
            array (
                'id' => 428,
                'wilaya_id' => 39,
                'name_ar' => 'قمار',
                'name_ascii' => 'Guemar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            428 => 
            array (
                'id' => 429,
                'wilaya_id' => 39,
                'name_ar' => 'الرقيبة',
                'name_ascii' => 'Reguiba',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            429 => 
            array (
                'id' => 430,
                'wilaya_id' => 39,
                'name_ar' => 'الدبيلة',
                'name_ascii' => 'Debila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            430 => 
            array (
                'id' => 431,
                'wilaya_id' => 39,
                'name_ar' => 'حاسي خليفة',
                'name_ascii' => 'Hassi Khalifa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            431 => 
            array (
                'id' => 432,
                'wilaya_id' => 40,
                'name_ar' => 'ششار',
                'name_ascii' => 'Chechar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            432 => 
            array (
                'id' => 433,
                'wilaya_id' => 40,
                'name_ar' => 'بابار',
                'name_ascii' => 'Babar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            433 => 
            array (
                'id' => 434,
                'wilaya_id' => 40,
                'name_ar' => 'أولاد رشاش',
                'name_ascii' => 'Ouled Rechache',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            434 => 
            array (
                'id' => 435,
                'wilaya_id' => 40,
                'name_ar' => 'بوحمامة',
                'name_ascii' => 'Bouhmama',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            435 => 
            array (
                'id' => 436,
                'wilaya_id' => 40,
                'name_ar' => 'خنشلة',
                'name_ascii' => 'Khenchela',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            436 => 
            array (
                'id' => 437,
                'wilaya_id' => 40,
                'name_ar' => 'قايس',
                'name_ascii' => 'Kais',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            437 => 
            array (
                'id' => 438,
                'wilaya_id' => 40,
                'name_ar' => 'الحامة',
                'name_ascii' => 'El Hamma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            438 => 
            array (
                'id' => 439,
                'wilaya_id' => 40,
                'name_ar' => 'عين الطويلة',
                'name_ascii' => 'Ain Touila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            439 => 
            array (
                'id' => 440,
                'wilaya_id' => 41,
                'name_ar' => 'سوق أهراس',
                'name_ascii' => 'Souk Ahras',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            440 => 
            array (
                'id' => 441,
                'wilaya_id' => 41,
                'name_ar' => 'سدراتة',
                'name_ascii' => 'Sedrata',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            441 => 
            array (
                'id' => 442,
                'wilaya_id' => 41,
                'name_ar' => 'المشروحة',
                'name_ascii' => 'Mechroha',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            442 => 
            array (
                'id' => 443,
                'wilaya_id' => 41,
                'name_ar' => 'أولاد إدريس',
                'name_ascii' => 'Ouled Driss',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            443 => 
            array (
                'id' => 444,
                'wilaya_id' => 41,
                'name_ar' => 'أم العظايم',
                'name_ascii' => 'Oum El Adhaim',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            444 => 
            array (
                'id' => 445,
                'wilaya_id' => 41,
                'name_ar' => 'مداوروش',
                'name_ascii' => 'M\'daourouche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            445 => 
            array (
                'id' => 446,
                'wilaya_id' => 41,
                'name_ar' => 'تاورة',
                'name_ascii' => 'Taoura',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            446 => 
            array (
                'id' => 447,
                'wilaya_id' => 41,
                'name_ar' => 'الحدادة',
                'name_ascii' => 'Haddada',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            447 => 
            array (
                'id' => 448,
                'wilaya_id' => 41,
                'name_ar' => 'المراهنة',
                'name_ascii' => 'Merahna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            448 => 
            array (
                'id' => 449,
                'wilaya_id' => 41,
                'name_ar' => 'بئر بوحوش',
                'name_ascii' => 'Bir Bouhouche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            449 => 
            array (
                'id' => 450,
                'wilaya_id' => 42,
                'name_ar' => 'حجوط',
                'name_ascii' => 'Hadjout',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            450 => 
            array (
                'id' => 451,
                'wilaya_id' => 42,
                'name_ar' => 'سيدي أعمر',
                'name_ascii' => 'Sidi Amar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            451 => 
            array (
                'id' => 452,
                'wilaya_id' => 42,
                'name_ar' => 'قوراية',
                'name_ascii' => 'Gouraya',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            452 => 
            array (
                'id' => 453,
                'wilaya_id' => 42,
                'name_ar' => 'شرشال',
                'name_ascii' => 'Cherchell',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            453 => 
            array (
                'id' => 454,
                'wilaya_id' => 42,
                'name_ar' => 'الداموس',
                'name_ascii' => 'Damous',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            454 => 
            array (
                'id' => 455,
                'wilaya_id' => 42,
                'name_ar' => 'فوكة',
                'name_ascii' => 'Fouka',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            455 => 
            array (
                'id' => 456,
                'wilaya_id' => 42,
                'name_ar' => 'بواسماعيل',
                'name_ascii' => 'Bou Ismail',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            456 => 
            array (
                'id' => 457,
                'wilaya_id' => 42,
                'name_ar' => 'أحمر العين',
                'name_ascii' => 'Ahmar El Ain',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            457 => 
            array (
                'id' => 458,
                'wilaya_id' => 42,
                'name_ar' => 'القليعة',
                'name_ascii' => 'Kolea',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            458 => 
            array (
                'id' => 459,
                'wilaya_id' => 42,
                'name_ar' => 'تيبازة',
                'name_ascii' => 'Tipaza',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            459 => 
            array (
                'id' => 460,
                'wilaya_id' => 43,
                'name_ar' => 'التلاغمة',
                'name_ascii' => 'Teleghma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            460 => 
            array (
                'id' => 461,
                'wilaya_id' => 43,
                'name_ar' => 'عين البيضاء أحريش',
                'name_ascii' => 'Ain Beida Harriche',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            461 => 
            array (
                'id' => 462,
                'wilaya_id' => 43,
                'name_ar' => 'ترعي باينان',
                'name_ascii' => 'Terrai Bainen',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            462 => 
            array (
                'id' => 463,
                'wilaya_id' => 43,
                'name_ar' => 'تسدان حدادة',
                'name_ascii' => 'Tassadane Haddada',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            463 => 
            array (
                'id' => 464,
                'wilaya_id' => 43,
                'name_ar' => 'سيدي مروان',
                'name_ascii' => 'Sidi Merouane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            464 => 
            array (
                'id' => 465,
                'wilaya_id' => 43,
                'name_ar' => 'القرارم قوقة',
                'name_ascii' => 'Grarem Gouga',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            465 => 
            array (
                'id' => 466,
                'wilaya_id' => 43,
                'name_ar' => 'الرواشد',
                'name_ascii' => 'Rouached',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            466 => 
            array (
                'id' => 467,
                'wilaya_id' => 43,
                'name_ar' => 'بوحاتم',
                'name_ascii' => 'Bouhatem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            467 => 
            array (
                'id' => 468,
                'wilaya_id' => 43,
                'name_ar' => 'وادي النجاء',
                'name_ascii' => 'Oued Endja',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            468 => 
            array (
                'id' => 469,
                'wilaya_id' => 43,
                'name_ar' => 'تاجنانت',
                'name_ascii' => 'Tadjenanet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            469 => 
            array (
                'id' => 470,
                'wilaya_id' => 43,
                'name_ar' => 'شلغوم العيد',
                'name_ascii' => 'Chelghoum Laid',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            470 => 
            array (
                'id' => 471,
                'wilaya_id' => 43,
                'name_ar' => 'ميلة',
                'name_ascii' => 'Mila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            471 => 
            array (
                'id' => 472,
                'wilaya_id' => 43,
                'name_ar' => 'فرجيوة',
                'name_ascii' => 'Ferdjioua',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            472 => 
            array (
                'id' => 473,
                'wilaya_id' => 44,
                'name_ar' => 'خميس',
                'name_ascii' => 'Khemis',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            473 => 
            array (
                'id' => 474,
                'wilaya_id' => 44,
                'name_ar' => 'حمام ريغة',
                'name_ascii' => 'Hammam Righa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            474 => 
            array (
                'id' => 475,
                'wilaya_id' => 44,
                'name_ar' => 'جليدة',
                'name_ascii' => 'Djelida',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            475 => 
            array (
                'id' => 476,
                'wilaya_id' => 44,
                'name_ar' => 'بومدفع',
                'name_ascii' => 'Boumedfaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            476 => 
            array (
                'id' => 477,
                'wilaya_id' => 44,
                'name_ar' => 'العامرة',
                'name_ascii' => 'El Amra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            477 => 
            array (
                'id' => 478,
                'wilaya_id' => 44,
                'name_ar' => 'العطاف',
                'name_ascii' => 'El Attaf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            478 => 
            array (
                'id' => 479,
                'wilaya_id' => 44,
                'name_ar' => 'العبادية',
                'name_ascii' => 'El Abadia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            479 => 
            array (
                'id' => 480,
                'wilaya_id' => 44,
                'name_ar' => 'جندل',
                'name_ascii' => 'Djendel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            480 => 
            array (
                'id' => 481,
                'wilaya_id' => 44,
                'name_ar' => 'مليانة',
                'name_ascii' => 'Miliana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            481 => 
            array (
                'id' => 482,
                'wilaya_id' => 44,
                'name_ar' => 'عين الاشياخ',
                'name_ascii' => 'Ain Lechiakh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            482 => 
            array (
                'id' => 483,
                'wilaya_id' => 44,
                'name_ar' => 'الروينة',
                'name_ascii' => 'Rouina',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            483 => 
            array (
                'id' => 484,
                'wilaya_id' => 44,
                'name_ar' => 'برج الأمير خالد',
                'name_ascii' => 'Bordj El Emir Khaled',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            484 => 
            array (
                'id' => 485,
                'wilaya_id' => 44,
                'name_ar' => 'بطحية',
                'name_ascii' => 'Bathia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            485 => 
            array (
                'id' => 486,
                'wilaya_id' => 44,
                'name_ar' => 'عين الدفلى',
                'name_ascii' => 'Ain Defla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            486 => 
            array (
                'id' => 487,
                'wilaya_id' => 45,
                'name_ar' => 'عين الصفراء',
                'name_ascii' => 'Ain Sefra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            487 => 
            array (
                'id' => 488,
                'wilaya_id' => 45,
                'name_ar' => 'مغرار',
                'name_ascii' => 'Moghrar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            488 => 
            array (
                'id' => 489,
                'wilaya_id' => 45,
                'name_ar' => 'عسلة',
                'name_ascii' => 'Asla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            489 => 
            array (
                'id' => 490,
                'wilaya_id' => 45,
                'name_ar' => 'مكمن بن عمار',
                'name_ascii' => 'Mekmen Ben Amar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            490 => 
            array (
                'id' => 491,
                'wilaya_id' => 45,
                'name_ar' => 'المشرية',
                'name_ascii' => 'Mecheria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            491 => 
            array (
                'id' => 492,
                'wilaya_id' => 45,
                'name_ar' => 'النعامة',
                'name_ascii' => 'Naama',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            492 => 
            array (
                'id' => 493,
                'wilaya_id' => 45,
                'name_ar' => 'سفيسيفة',
                'name_ascii' => 'Sfissifa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            493 => 
            array (
                'id' => 494,
                'wilaya_id' => 46,
                'name_ar' => 'عين الأربعاء',
                'name_ascii' => 'Ain Larbaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            494 => 
            array (
                'id' => 495,
                'wilaya_id' => 46,
                'name_ar' => 'المالح',
                'name_ascii' => 'El Maleh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            495 => 
            array (
                'id' => 496,
                'wilaya_id' => 46,
                'name_ar' => 'حمام بوحجر',
                'name_ascii' => 'Hammam Bou Hadjar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            496 => 
            array (
                'id' => 497,
                'wilaya_id' => 46,
                'name_ar' => 'العامرية',
                'name_ascii' => 'El Amria',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            497 => 
            array (
                'id' => 498,
                'wilaya_id' => 46,
                'name_ar' => 'عين الكيحل',
                'name_ascii' => 'Ain Kihel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            498 => 
            array (
                'id' => 499,
                'wilaya_id' => 46,
                'name_ar' => 'بني صاف',
                'name_ascii' => 'Beni Saf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            499 => 
            array (
                'id' => 500,
                'wilaya_id' => 46,
                'name_ar' => 'ولهاصة الغرابة',
                'name_ascii' => 'Oulhassa Gheraba',
                'created_at' => now(),
                'updated_at' => now(),
            ),
        ));
        \DB::table('dairas')->insert(array (
            0 => 
            array (
                'id' => 501,
                'wilaya_id' => 46,
                'name_ar' => 'عين تموشنت',
                'name_ascii' => 'Ain Temouchent',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            1 => 
            array (
                'id' => 502,
                'wilaya_id' => 47,
                'name_ar' => 'ضاية بن ضحوة',
                'name_ascii' => 'Dhayet Ben Dhahoua',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            2 => 
            array (
                'id' => 503,
                'wilaya_id' => 47,
                'name_ar' => 'المنصورة',
                'name_ascii' => 'Mansourah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            3 => 
            array (
                'id' => 504,
                'wilaya_id' => 47,
                'name_ar' => 'بونورة',
                'name_ascii' => 'Bounoura',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            4 => 
            array (
                'id' => 505,
                'wilaya_id' => 47,
                'name_ar' => 'زلفانة',
                'name_ascii' => 'Zelfana',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            5 => 
            array (
                'id' => 506,
                'wilaya_id' => 47,
                'name_ar' => 'القرارة',
                'name_ascii' => 'El Guerrara',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            6 => 
            array (
                'id' => 507,
                'wilaya_id' => 47,
                'name_ar' => 'متليلي',
                'name_ascii' => 'Metlili',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            7 => 
            array (
                'id' => 508,
                'wilaya_id' => 47,
                'name_ar' => 'بريان',
                'name_ascii' => 'Berriane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            8 => 
            array (
                'id' => 509,
                'wilaya_id' => 47,
                'name_ar' => 'غرداية',
                'name_ascii' => 'Ghardaia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            9 => 
            array (
                'id' => 510,
                'wilaya_id' => 48,
                'name_ar' => 'مازونة',
                'name_ascii' => 'Mazouna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            10 => 
            array (
                'id' => 511,
                'wilaya_id' => 48,
                'name_ar' => 'عمي موسى',
                'name_ascii' => 'Ammi Moussa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            11 => 
            array (
                'id' => 512,
                'wilaya_id' => 48,
                'name_ar' => 'زمورة',
                'name_ascii' => 'Zemmoura',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            12 => 
            array (
                'id' => 513,
                'wilaya_id' => 48,
                'name_ar' => 'جديوية',
                'name_ascii' => 'Djidiouia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            13 => 
            array (
                'id' => 514,
                'wilaya_id' => 48,
                'name_ar' => 'المطمر',
                'name_ascii' => 'El Matmar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            14 => 
            array (
                'id' => 515,
                'wilaya_id' => 48,
                'name_ar' => 'عين طارق',
                'name_ascii' => 'Ain Tarek',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            15 => 
            array (
                'id' => 516,
                'wilaya_id' => 48,
                'name_ar' => 'يلل',
                'name_ascii' => 'Yellel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            16 => 
            array (
                'id' => 517,
                'wilaya_id' => 48,
                'name_ar' => 'الرمكة',
                'name_ascii' => 'Ramka',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            17 => 
            array (
                'id' => 518,
                'wilaya_id' => 48,
                'name_ar' => 'منداس',
                'name_ascii' => 'Mendes',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            18 => 
            array (
                'id' => 519,
                'wilaya_id' => 48,
                'name_ar' => 'وادي رهيو',
                'name_ascii' => 'Oued Rhiou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            19 => 
            array (
                'id' => 520,
                'wilaya_id' => 48,
                'name_ar' => 'غليزان',
                'name_ascii' => 'Relizane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            20 => 
            array (
                'id' => 521,
                'wilaya_id' => 48,
                'name_ar' => 'سيدي أمحمد بن علي',
                'name_ascii' => 'Sidi M\'hamed Ben Ali',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            21 => 
            array (
                'id' => 522,
                'wilaya_id' => 48,
                'name_ar' => 'الحمادنة',
                'name_ascii' => 'El H\'madna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            22 => 
            array (
                'id' => 523,
                'wilaya_id' => 49,
                'name_ar' => 'تنركوك',
                'name_ascii' => 'Tinerkouk',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            23 => 
            array (
                'id' => 524,
                'wilaya_id' => 49,
                'name_ar' => 'تيميمون',
                'name_ascii' => 'Timimoun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            24 => 
            array (
                'id' => 525,
                'wilaya_id' => 49,
                'name_ar' => 'أوقروت',
                'name_ascii' => 'Aougrout',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            25 => 
            array (
                'id' => 526,
                'wilaya_id' => 49,
                'name_ar' => 'شروين',
                'name_ascii' => 'Charouine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            26 => 
            array (
                'id' => 527,
                'wilaya_id' => 50,
                'name_ar' => 'برج باجي مختار',
                'name_ascii' => 'Bordj Badji Mokhtar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            27 => 
            array (
                'id' => 528,
                'wilaya_id' => 51,
                'name_ar' => 'سيدي  خالد',
                'name_ascii' => 'Sidi Khaled',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            28 => 
            array (
                'id' => 529,
                'wilaya_id' => 51,
                'name_ar' => 'أولاد جلال',
                'name_ascii' => 'Ouled Djellal',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            29 => 
            array (
                'id' => 530,
                'wilaya_id' => 52,
                'name_ar' => 'بني عباس',
                'name_ascii' => 'Beni Abbes',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            30 => 
            array (
                'id' => 531,
                'wilaya_id' => 52,
                'name_ar' => 'إقلي',
                'name_ascii' => 'Igli',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            31 => 
            array (
                'id' => 532,
                'wilaya_id' => 52,
                'name_ar' => 'الواتة',
                'name_ascii' => 'El Ouata',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            32 => 
            array (
                'id' => 533,
                'wilaya_id' => 52,
                'name_ar' => 'أولاد خضير',
                'name_ascii' => 'Ouled Khodeir',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            33 => 
            array (
                'id' => 534,
                'wilaya_id' => 52,
                'name_ar' => 'كرزاز',
                'name_ascii' => 'Kerzaz',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            34 => 
            array (
                'id' => 535,
                'wilaya_id' => 53,
                'name_ar' => 'إينغر',
                'name_ascii' => 'In Ghar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            35 => 
            array (
                'id' => 536,
                'wilaya_id' => 53,
                'name_ar' => 'عين صالح',
                'name_ascii' => 'In Salah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            36 => 
            array (
                'id' => 537,
                'wilaya_id' => 54,
                'name_ar' => 'تين زواتين',
                'name_ascii' => 'Tin Zouatine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            37 => 
            array (
                'id' => 538,
                'wilaya_id' => 54,
                'name_ar' => 'عين قزام',
                'name_ascii' => 'In Guezzam',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            38 => 
            array (
                'id' => 539,
                'wilaya_id' => 55,
                'name_ar' => 'تماسين',
                'name_ascii' => 'Temacine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            39 => 
            array (
                'id' => 540,
                'wilaya_id' => 55,
                'name_ar' => 'المقارين',
                'name_ascii' => 'Megarine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            40 => 
            array (
                'id' => 541,
                'wilaya_id' => 55,
                'name_ar' => 'تقرت',
                'name_ascii' => 'Touggourt',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            41 => 
            array (
                'id' => 542,
                'wilaya_id' => 55,
                'name_ar' => 'الطيبات',
                'name_ascii' => 'Taibet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            42 => 
            array (
                'id' => 543,
                'wilaya_id' => 55,
                'name_ar' => 'الحجيرة',
                'name_ascii' => 'El-Hadjira',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            43 => 
            array (
                'id' => 544,
                'wilaya_id' => 56,
                'name_ar' => 'جانت',
                'name_ascii' => 'Djanet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            44 => 
            array (
                'id' => 545,
                'wilaya_id' => 57,
                'name_ar' => 'المغير',
                'name_ascii' => 'El Meghaier',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            45 => 
            array (
                'id' => 546,
                'wilaya_id' => 57,
                'name_ar' => 'جامعة',
                'name_ascii' => 'Djamaa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            46 => 
            array (
                'id' => 547,
                'wilaya_id' => 58,
                'name_ar' => 'المنيعة',
                'name_ascii' => 'El Menia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            47 => 
            array (
                'id' => 548,
                'wilaya_id' => 58,
                'name_ar' => 'المنصورة',
                'name_ascii' => 'Mansourah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            48 => 
            array (
                'id' => 549,
                'wilaya_id' => 59,
                'name_ar' => 'بوسعادة',
                'name_ascii' => 'Bou Saâda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            49 => 
            array (
                'id' => 550,
                'wilaya_id' => 60,
                'name_ar' => 'بريكة',
                'name_ascii' => 'Barika',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            50 => 
            array (
                'id' => 551,
                'wilaya_id' => 61,
                'name_ar' => 'عين وسارة',
                'name_ascii' => 'Aïn Oussera',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            51 => 
            array (
                'id' => 552,
                'wilaya_id' => 62,
                'name_ar' => 'مسعد',
                'name_ascii' => 'Messaad',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            52 => 
            array (
                'id' => 553,
                'wilaya_id' => 63,
                'name_ar' => 'قصر الشلالة',
                'name_ascii' => 'Ksar Chellala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            53 => 
            array (
                'id' => 554,
                'wilaya_id' => 64,
                'name_ar' => 'أفلو',
                'name_ascii' => 'Aflou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            54 => 
            array (
                'id' => 555,
                'wilaya_id' => 65,
                'name_ar' => 'بئر العاتر',
                'name_ascii' => 'Bir El Ater',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            55 => 
            array (
                'id' => 556,
                'wilaya_id' => 66,
                'name_ar' => 'العلمة',
                'name_ascii' => 'El Eulma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            56 => 
            array (
                'id' => 557,
                'wilaya_id' => 67,
                'name_ar' => 'فرجيوة',
                'name_ascii' => 'Ferdjioua',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            57 => 
            array (
                'id' => 558,
                'wilaya_id' => 68,
                'name_ar' => 'مغنية',
                'name_ascii' => 'Maghnia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            58 => 
            array (
                'id' => 559,
                'wilaya_id' => 69,
                'name_ar' => 'عين صالح',
                'name_ascii' => 'In Salah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
        ));
        
        
    }
}