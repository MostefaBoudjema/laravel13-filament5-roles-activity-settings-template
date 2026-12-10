<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class WilayasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('wilayas')->delete();
        
        \DB::table('wilayas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'code' => 1,
                'name_ar' => 'أدرار',
                'name_ascii' => 'Adrar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            1 => 
            array (
                'id' => 2,
                'code' => 2,
                'name_ar' => ' الشلف',
                'name_ascii' => 'Chlef',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            2 => 
            array (
                'id' => 3,
                'code' => 3,
                'name_ar' => 'الأغواط',
                'name_ascii' => 'Laghouat',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            3 => 
            array (
                'id' => 4,
                'code' => 4,
                'name_ar' => 'أم البواقي',
                'name_ascii' => 'Oum El Bouaghi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            4 => 
            array (
                'id' => 5,
                'code' => 5,
                'name_ar' => 'باتنة',
                'name_ascii' => 'Batna',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            5 => 
            array (
                'id' => 6,
                'code' => 6,
                'name_ar' => ' بجاية',
                'name_ascii' => 'Béjaïa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            6 => 
            array (
                'id' => 7,
                'code' => 7,
                'name_ar' => 'بسكرة',
                'name_ascii' => 'Biskra',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            7 => 
            array (
                'id' => 8,
                'code' => 8,
                'name_ar' => 'بشار',
                'name_ascii' => 'Béchar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            8 => 
            array (
                'id' => 9,
                'code' => 9,
                'name_ar' => 'البليدة',
                'name_ascii' => 'Blida',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            9 => 
            array (
                'id' => 10,
                'code' => 10,
                'name_ar' => 'البويرة',
                'name_ascii' => 'Bouira',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            10 => 
            array (
                'id' => 11,
                'code' => 11,
                'name_ar' => 'تمنراست',
                'name_ascii' => 'Tamanrasset',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            11 => 
            array (
                'id' => 12,
                'code' => 12,
                'name_ar' => 'تبسة',
                'name_ascii' => 'Tébessa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            12 => 
            array (
                'id' => 13,
                'code' => 13,
                'name_ar' => 'تلمسان',
                'name_ascii' => 'Tlemcen',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            13 => 
            array (
                'id' => 14,
                'code' => 14,
                'name_ar' => 'تيارت',
                'name_ascii' => 'Tiaret',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            14 => 
            array (
                'id' => 15,
                'code' => 15,
                'name_ar' => 'تيزي وزو',
                'name_ascii' => 'Tizi Ouzou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            15 => 
            array (
                'id' => 16,
                'code' => 16,
                'name_ar' => 'الجزائر',
                'name_ascii' => 'Alger',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            16 => 
            array (
                'id' => 17,
                'code' => 17,
                'name_ar' => 'الجلفة',
                'name_ascii' => 'Djelfa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            17 => 
            array (
                'id' => 18,
                'code' => 18,
                'name_ar' => 'جيجل',
                'name_ascii' => 'Jijel',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            18 => 
            array (
                'id' => 19,
                'code' => 19,
                'name_ar' => 'سطيف',
                'name_ascii' => 'Sétif',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            19 => 
            array (
                'id' => 20,
                'code' => 20,
                'name_ar' => 'سعيدة',
                'name_ascii' => 'Saïda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            20 => 
            array (
                'id' => 21,
                'code' => 21,
                'name_ar' => 'سكيكدة',
                'name_ascii' => 'Skikda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            21 => 
            array (
                'id' => 22,
                'code' => 22,
                'name_ar' => 'سيدي بلعباس',
                'name_ascii' => 'Sidi Bel Abbès',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            22 => 
            array (
                'id' => 23,
                'code' => 23,
                'name_ar' => 'عنابة',
                'name_ascii' => 'Annaba',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            23 => 
            array (
                'id' => 24,
                'code' => 24,
                'name_ar' => 'قالمة',
                'name_ascii' => 'Guelma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            24 => 
            array (
                'id' => 25,
                'code' => 25,
                'name_ar' => 'قسنطينة',
                'name_ascii' => 'Constantine',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            25 => 
            array (
                'id' => 26,
                'code' => 26,
                'name_ar' => 'المدية',
                'name_ascii' => 'Médéa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            26 => 
            array (
                'id' => 27,
                'code' => 27,
                'name_ar' => 'مستغانم',
                'name_ascii' => 'Mostaganem',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            27 => 
            array (
                'id' => 28,
                'code' => 28,
                'name_ar' => 'المسيلة',
                'name_ascii' => 'M\'Sila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            28 => 
            array (
                'id' => 29,
                'code' => 29,
                'name_ar' => 'معسكر',
                'name_ascii' => 'Mascara',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            29 => 
            array (
                'id' => 30,
                'code' => 30,
                'name_ar' => 'ورقلة',
                'name_ascii' => 'Ouargla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            30 => 
            array (
                'id' => 31,
                'code' => 31,
                'name_ar' => 'وهران',
                'name_ascii' => 'Oran',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            31 => 
            array (
                'id' => 32,
                'code' => 32,
                'name_ar' => 'البيض',
                'name_ascii' => 'El Bayadh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            32 => 
            array (
                'id' => 33,
                'code' => 33,
                'name_ar' => 'إليزي',
                'name_ascii' => 'Illizi',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            33 => 
            array (
                'id' => 34,
                'code' => 34,
                'name_ar' => 'برج بوعريريج',
                'name_ascii' => 'Bordj Bou Arreridj',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            34 => 
            array (
                'id' => 35,
                'code' => 35,
                'name_ar' => 'بومرداس',
                'name_ascii' => 'Boumerdès',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            35 => 
            array (
                'id' => 36,
                'code' => 36,
                'name_ar' => 'الطارف',
                'name_ascii' => 'El Tarf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            36 => 
            array (
                'id' => 37,
                'code' => 37,
                'name_ar' => 'تندوف',
                'name_ascii' => 'Tindouf',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            37 => 
            array (
                'id' => 38,
                'code' => 38,
                'name_ar' => 'تيسمسيلت',
                'name_ascii' => 'Tissemsilt',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            38 => 
            array (
                'id' => 39,
                'code' => 39,
                'name_ar' => 'الوادي',
                'name_ascii' => 'El Oued',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            39 => 
            array (
                'id' => 40,
                'code' => 40,
                'name_ar' => 'خنشلة',
                'name_ascii' => 'Khenchela',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            40 => 
            array (
                'id' => 41,
                'code' => 41,
                'name_ar' => 'سوق أهراس',
                'name_ascii' => 'Souk Ahras',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            41 => 
            array (
                'id' => 42,
                'code' => 42,
                'name_ar' => 'تيبازة',
                'name_ascii' => 'Tipaza',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            42 => 
            array (
                'id' => 43,
                'code' => 43,
                'name_ar' => 'ميلة',
                'name_ascii' => 'Mila',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            43 => 
            array (
                'id' => 44,
                'code' => 44,
                'name_ar' => 'عين الدفلة',
                'name_ascii' => 'Aïn Defla',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            44 => 
            array (
                'id' => 45,
                'code' => 45,
                'name_ar' => 'النعامة',
                'name_ascii' => 'Naâma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            45 => 
            array (
                'id' => 46,
                'code' => 46,
                'name_ar' => 'عين تيموشنت',
                'name_ascii' => 'Aïn Témouchent',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            46 => 
            array (
                'id' => 47,
                'code' => 47,
                'name_ar' => 'غرداية',
                'name_ascii' => 'Ghardaïa',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            47 => 
            array (
                'id' => 48,
                'code' => 48,
                'name_ar' => 'غليزان',
                'name_ascii' => 'Relizane',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            48 => 
            array (
                'id' => 49,
                'code' => 49,
                'name_ar' => 'تيميمون',
                'name_ascii' => 'Timimoun',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            49 => 
            array (
                'id' => 50,
                'code' => 50,
                'name_ar' => 'برج باجي مختار',
                'name_ascii' => 'Bordj Badji Mokhtar',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            50 => 
            array (
                'id' => 51,
                'code' => 51,
                'name_ar' => 'أولاد جلال',
                'name_ascii' => 'Ouled Djellal',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            51 => 
            array (
                'id' => 52,
                'code' => 52,
                'name_ar' => 'بني عباس',
                'name_ascii' => 'Béni Abbès',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            52 => 
            array (
                'id' => 53,
                'code' => 53,
                'name_ar' => 'عين صالح',
                'name_ascii' => 'In Salah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            53 => 
            array (
                'id' => 54,
                'code' => 54,
                'name_ar' => 'عين قزام',
                'name_ascii' => 'In Guezzam',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            54 => 
            array (
                'id' => 55,
                'code' => 55,
                'name_ar' => 'تقرت',
                'name_ascii' => 'Touggourt',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            55 => 
            array (
                'id' => 56,
                'code' => 56,
                'name_ar' => 'جانت',
                'name_ascii' => 'Djanet',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            56 => 
            array (
                'id' => 57,
                'code' => 57,
                'name_ar' => 'المغير',
                'name_ascii' => 'El Meghaier',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            57 => 
            array (
                'id' => 58,
                'code' => 58,
                'name_ar' => 'المنيعة',
                'name_ascii' => 'El Menia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            58 => 
            array (
                'id' => 59,
                'code' => 59,
                'name_ar' => 'بوسعادة',
                'name_ascii' => 'Bou Saâda',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            59 => 
            array (
                'id' => 60,
                'code' => 60,
                'name_ar' => 'بريكة',
                'name_ascii' => 'Barika',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            60 => 
            array (
                'id' => 61,
                'code' => 61,
                'name_ar' => 'عين وسارة',
                'name_ascii' => 'Aïn Oussera',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            61 => 
            array (
                'id' => 62,
                'code' => 62,
                'name_ar' => 'مسعد',
                'name_ascii' => 'Messaad',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            62 => 
            array (
                'id' => 63,
                'code' => 63,
                'name_ar' => 'قصر الشلالة',
                'name_ascii' => 'Ksar Chellala',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            63 => 
            array (
                'id' => 64,
                'code' => 64,
                'name_ar' => 'أفلو',
                'name_ascii' => 'Aflou',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            64 => 
            array (
                'id' => 65,
                'code' => 65,
                'name_ar' => 'بئر العاتر',
                'name_ascii' => 'Bir El Ater',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            65 => 
            array (
                'id' => 66,
                'code' => 66,
                'name_ar' => 'العلمة',
                'name_ascii' => 'El Eulma',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            66 => 
            array (
                'id' => 67,
                'code' => 67,
                'name_ar' => 'فرجيوة',
                'name_ascii' => 'Ferdjioua',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            67 => 
            array (
                'id' => 68,
                'code' => 68,
                'name_ar' => 'مغنية',
                'name_ascii' => 'Maghnia',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            68 => 
            array (
                'id' => 69,
                'code' => 69,
                'name_ar' => 'عين صالح',
                'name_ascii' => 'In Salah',
                'created_at' => now(),
                'updated_at' => now(),
            ),
        ));
        
        
    }
}