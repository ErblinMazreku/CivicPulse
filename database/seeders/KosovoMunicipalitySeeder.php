<?php

namespace Database\Seeders;

use App\Models\Municipality;
use Illuminate\Database\Seeder;

class KosovoMunicipalitySeeder extends Seeder
{
    /**
     * @var array<int, array{identifier: string, name: string, name_en: string, name_sr: ?string}>
     */
    private const MUNICIPALITIES = [
        ['identifier' => 'prishtine', 'name' => 'Prishtinë', 'name_en' => 'Pristina', 'name_sr' => 'Priština'],
        ['identifier' => 'prizren', 'name' => 'Prizren', 'name_en' => 'Prizren', 'name_sr' => 'Prizren'],
        ['identifier' => 'peje', 'name' => 'Pejë', 'name_en' => 'Peja', 'name_sr' => 'Peć'],
        ['identifier' => 'gjakove', 'name' => 'Gjakovë', 'name_en' => 'Gjakova', 'name_sr' => 'Đakovica'],
        ['identifier' => 'mitrovice', 'name' => 'Mitrovicë', 'name_en' => 'Mitrovica', 'name_sr' => 'Mitrovica'],
        ['identifier' => 'ferizaj', 'name' => 'Ferizaj', 'name_en' => 'Ferizaj', 'name_sr' => null],
        ['identifier' => 'gjilan', 'name' => 'Gjilan', 'name_en' => 'Gjilan', 'name_sr' => 'Gnjilane'],
        ['identifier' => 'vushtrri', 'name' => 'Vushtrri', 'name_en' => 'Vushtrri', 'name_sr' => 'Vučitrn'],
        ['identifier' => 'podujeve', 'name' => 'Podujevë', 'name_en' => 'Podujeva', 'name_sr' => 'Podujevo'],
        ['identifier' => 'suhareke', 'name' => 'Suharekë', 'name_en' => 'Suhareka', 'name_sr' => 'Suva Reka'],
        ['identifier' => 'rahovec', 'name' => 'Rahovec', 'name_en' => 'Rahovec', 'name_sr' => 'Orahovac'],
        ['identifier' => 'malisheve', 'name' => 'Malishevë', 'name_en' => 'Malisheva', 'name_sr' => 'Mališevo'],
        ['identifier' => 'dragash', 'name' => 'Dragash', 'name_en' => 'Dragash', 'name_sr' => 'Dragaš'],
        ['identifier' => 'kacanik', 'name' => 'Kaçanik', 'name_en' => 'Kaçanik', 'name_sr' => 'Kačanik'],
        ['identifier' => 'lipjan', 'name' => 'Lipjan', 'name_en' => 'Lipjan', 'name_sr' => 'Lipljan'],
        ['identifier' => 'fushe-kosove', 'name' => 'Fushë Kosovë', 'name_en' => 'Fushë Kosovë', 'name_sr' => 'Kosovo Polje'],
        ['identifier' => 'obiliq', 'name' => 'Obiliq', 'name_en' => 'Obiliq', 'name_sr' => 'Obilić'],
        ['identifier' => 'drenas', 'name' => 'Drenas', 'name_en' => 'Drenas', 'name_sr' => 'Glogovac'],
        ['identifier' => 'skenderaj', 'name' => 'Skenderaj', 'name_en' => 'Skenderaj', 'name_sr' => 'Srbica'],
        ['identifier' => 'istog', 'name' => 'Istog', 'name_en' => 'Istog', 'name_sr' => 'Istok'],
        ['identifier' => 'kline', 'name' => 'Klinë', 'name_en' => 'Klina', 'name_sr' => 'Klina'],
        ['identifier' => 'decan', 'name' => 'Deçan', 'name_en' => 'Deçan', 'name_sr' => 'Dečani'],
        ['identifier' => 'junik', 'name' => 'Junik', 'name_en' => 'Junik', 'name_sr' => null],
        ['identifier' => 'mamusha', 'name' => 'Mamusha', 'name_en' => 'Mamusha', 'name_sr' => 'Mamuša'],
        ['identifier' => 'hani-i-elezit', 'name' => 'Hani i Elezit', 'name_en' => 'Hani i Elezit', 'name_sr' => 'Elez Han'],
        ['identifier' => 'shtime', 'name' => 'Shtime', 'name_en' => 'Shtime', 'name_sr' => 'Štimlje'],
        ['identifier' => 'kamenice', 'name' => 'Kamenicë', 'name_en' => 'Kamenica', 'name_sr' => 'Kosovska Kamenica'],
        ['identifier' => 'viti', 'name' => 'Viti', 'name_en' => 'Viti', 'name_sr' => 'Vitina'],
        ['identifier' => 'novoberde', 'name' => 'Novobërdë', 'name_en' => 'Novo Brdo', 'name_sr' => 'Novo Brdo'],
        ['identifier' => 'zubin-potok', 'name' => 'Zubin Potok', 'name_en' => 'Zubin Potok', 'name_sr' => 'Zubin Potok'],
        ['identifier' => 'zvecan', 'name' => 'Zveçan', 'name_en' => 'Zvečan', 'name_sr' => 'Zvečan'],
        ['identifier' => 'leposaviq', 'name' => 'Leposaviq', 'name_en' => 'Leposaviq', 'name_sr' => 'Leposavić'],
        ['identifier' => 'mitrovice-e-veriut', 'name' => 'Mitrovicë e Veriut', 'name_en' => 'North Mitrovica', 'name_sr' => 'Severna Mitrovica'],
        ['identifier' => 'gracanice', 'name' => 'Graçanicë', 'name_en' => 'Gračanica', 'name_sr' => 'Gračanica'],
        ['identifier' => 'shterpce', 'name' => 'Shtërpcë', 'name_en' => 'Štrpce', 'name_sr' => 'Štrpce'],
        ['identifier' => 'ranillug', 'name' => 'Ranillug', 'name_en' => 'Ranillug', 'name_sr' => 'Ranilug'],
        ['identifier' => 'partesh', 'name' => 'Partesh', 'name_en' => 'Partesh', 'name_sr' => 'Parteš'],
        ['identifier' => 'kllokot', 'name' => 'Kllokot', 'name_en' => 'Kllokot', 'name_sr' => 'Klokot'],
    ];

    public function run(): void
    {
        foreach (self::MUNICIPALITIES as $municipalityData) {
            $municipality = Municipality::query()
                ->where('identifier', $municipalityData['identifier'])
                ->first()
                ?? Municipality::query()->where('name', $municipalityData['name'])->first();

            if ($municipality === null) {
                Municipality::query()->create($municipalityData);

                continue;
            }

            foreach ($municipalityData as $attribute => $value) {
                if ($municipality->getAttribute($attribute) === null) {
                    $municipality->setAttribute($attribute, $value);
                }
            }

            if ($municipality->isDirty()) {
                $municipality->save();
            }
        }
    }
}
