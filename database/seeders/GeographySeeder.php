<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeographySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $wilayas = $this->parseSeederFile(
            __DIR__ . '/WilayasTableSeeder.php',
            ['id', 'code', 'name_ar', 'name_ascii']
        );

        $wilayaRows = array_map(fn (array $row) => [
            'id' => (int) $row['id'],
            'code' => str_pad((string) $row['code'], 2, '0', STR_PAD_LEFT),
            'name' => json_encode([
                'fr' => trim($row['name_ascii']),
                'ar' => trim($row['name_ar']),
                'en' => trim($row['name_ascii']),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => $now,
            'updated_at' => $now,
        ], $wilayas);

        foreach (array_chunk($wilayaRows, 500) as $chunk) {
            DB::table('wilayas')->upsert($chunk, ['id'], ['code', 'name', 'updated_at']);
        }

        $dairas = $this->parseSeederFile(
            __DIR__ . '/DairasTableSeeder.php',
            ['id', 'wilaya_id', 'name_ar', 'name_ascii']
        );

        $dairaRows = array_map(fn (array $row) => [
            'id' => (int) $row['id'],
            'wilaya_id' => (int) $row['wilaya_id'],
            'code' => str_pad((string) $row['id'], 4, '0', STR_PAD_LEFT),
            'name' => json_encode([
                'fr' => trim($row['name_ascii']),
                'ar' => trim($row['name_ar']),
                'en' => trim($row['name_ascii']),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => $now,
            'updated_at' => $now,
        ], $dairas);

        foreach (array_chunk($dairaRows, 500) as $chunk) {
            DB::table('dairas')->upsert($chunk, ['id'], ['wilaya_id', 'code', 'name', 'updated_at']);
        }

        $communes = $this->parseSeederFile(
            __DIR__ . '/CommunesTableSeeder.php',
            ['id', 'daira_id', 'name_ar', 'name_ascii', 'price', 'duration']
        );

        $communeRows = array_map(fn (array $row) => [
            'id' => (int) $row['id'],
            'daira_id' => (int) $row['daira_id'],
            'code' => str_pad((string) $row['id'], 4, '0', STR_PAD_LEFT),
            'name' => json_encode([
                'fr' => trim($row['name_ascii']),
                'ar' => trim($row['name_ar']),
                'en' => trim($row['name_ascii']),
            ], JSON_UNESCAPED_UNICODE),
            'price' => (float) ($row['price'] ?? 0),
            'duration' => (int) ($row['duration'] ?? 1),
            'created_at' => $now,
            'updated_at' => $now,
        ], $communes);

        foreach (array_chunk($communeRows, 500) as $chunk) {
            DB::table('communes')->upsert($chunk, ['id'], ['daira_id', 'code', 'name', 'price', 'duration', 'updated_at']);
        }
    }

    /**
     * Extract row arrays from an iSeed-generated table seeder file.
     *
     * @param  array<int, string>  $fields
     * @return array<int, array<string, string>>
     */
    private function parseSeederFile(string $path, array $fields): array
    {
        $content = file_get_contents($path);
        if ($content === false) {
            return [];
        }

        $patternParts = array_map(
            fn (string $field) => "'{$field}'\\s*=>\\s*(?:'((?:\\\\'|[^'])*)'|(\\d+(?:\\.\\d+)?))",
            $fields
        );
        $pattern = '/' . implode('.*?', $patternParts) . '/s';

        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

        $rows = [];
        foreach ($matches as $match) {
            $row = [];
            foreach ($fields as $index => $field) {
                $strVal = $match[$index * 2 + 1] ?? '';
                $numVal = $match[$index * 2 + 2] ?? '';
                $row[$field] = $strVal !== '' ? stripslashes($strVal) : $numVal;
            }
            $rows[] = $row;
        }

        return $rows;
    }
}
