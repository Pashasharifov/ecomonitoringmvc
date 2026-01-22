<?php

namespace Database\Seeders;

use App\Models\WasteType;
use Illuminate\Database\Seeder;

class WasteTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Əsas tullantı növləri
        $wasteTypes = [
            // Plastik tullantılar
            ['name' => 'PET plastik (1)', 'status' => true],
            ['name' => 'HDPE plastik (2)', 'status' => true],
            ['name' => 'PVC plastik (3)', 'status' => true],
            ['name' => 'LDPE plastik (4)', 'status' => true],
            ['name' => 'PP plastik (5)', 'status' => true],
            ['name' => 'PS plastik (6)', 'status' => true],
            ['name' => 'Digər plastik (7)', 'status' => true],
            ['name' => 'Plastik şüşələr', 'status' => true],
            ['name' => 'Plastik qablar', 'status' => true],
            ['name' => 'Plastik torbalar', 'status' => true],

            // Kağız və karton
            ['name' => 'Ağ kağız', 'status' => true],
            ['name' => 'Rəngli kağız', 'status' => true],
            ['name' => 'Karton', 'status' => true],
            ['name' => 'Dalğalı karton', 'status' => true],
            ['name' => 'Qəzet', 'status' => true],
            ['name' => 'Jurnal', 'status' => true],
            ['name' => 'Ofis kağızı', 'status' => true],
            ['name' => 'Karton qutular', 'status' => true],

            // Şüşə
            ['name' => 'Ağ şüşə', 'status' => true],
            ['name' => 'Yaşıl şüşə', 'status' => true],
            ['name' => 'Qəhvəyi şüşə', 'status' => true],
            ['name' => 'Rəngli şüşə', 'status' => true],
            ['name' => 'Şüşə şüşələr', 'status' => true],
            ['name' => 'Düz şüşə', 'status' => true],

            // Metal
            ['name' => 'Qara metal (Dəmir, Polad)', 'status' => true],
            ['name' => 'Rəngli metal (Alüminium, Mis)', 'status' => true],
            ['name' => 'Alüminium bankalar', 'status' => true],
            ['name' => 'Metal qutular', 'status' => true],
            ['name' => 'Mis məftil', 'status' => true],
            ['name' => 'Polad konstruksiyalar', 'status' => true],

            // Üzvi tullantılar
            ['name' => 'Qida tullantıları', 'status' => true],
            ['name' => 'Meyvə-tərəvəz tullantıları', 'status' => true],
            ['name' => 'Bağ tullantıları', 'status' => true],
            ['name' => 'Bitki tullantıları', 'status' => true],
            ['name' => 'Mətbəx tullantıları', 'status' => true],
            ['name' => 'Kompost materialı', 'status' => true],

            // Elektronika
            ['name' => 'E-tullantı (Elektronika)', 'status' => true],
            ['name' => 'Batareyalar', 'status' => true],
            ['name' => 'Akkumulyatorlar', 'status' => true],
            ['name' => 'Kompüter və hissələri', 'status' => true],
            ['name' => 'Mobil telefonlar', 'status' => true],
            ['name' => 'TV və monitorlar', 'status' => true],
            ['name' => 'Məişət texnikası', 'status' => true],
            ['name' => 'Lampalar və LED işıqlar', 'status' => true],

            // Tikinti tullantıları
            ['name' => 'Beton tullantıları', 'status' => true],
            ['name' => 'Kərpic və keramika', 'status' => true],
            ['name' => 'Ağac tullantıları', 'status' => true],
            ['name' => 'Gips və alçı', 'status' => true],
            ['name' => 'Asfalt', 'status' => true],
            ['name' => 'Tikinti qarışığı', 'status' => true],

            // Tekstil
            ['name' => 'Tekstil tullantıları', 'status' => true],
            ['name' => 'Köhnə geyim', 'status' => true],
            ['name' => 'Parça qalıqları', 'status' => true],
            ['name' => 'Ayaqqabı', 'status' => true],

            // Təhlükəli tullantılar
            ['name' => 'Kimyəvi maddələr', 'status' => true],
            ['name' => 'Yağlar və mazut', 'status' => true],
            ['name' => 'Boya və laklar', 'status' => true],
            ['name' => 'Pestisidlər', 'status' => true],
            ['name' => 'Aerozol qutular', 'status' => true],
            ['name' => 'Tibbi tullantılar', 'status' => true],
            ['name' => 'Floresan lampalar', 'status' => true],

            // Digər
            ['name' => 'Qarışıq məişət tullantıları', 'status' => true],
            ['name' => 'Təkrar emal olunmayan tullantılar', 'status' => true],
            ['name' => 'Təkrar istifadə olunan materiallar', 'status' => true],
            ['name' => 'Xüsusi tullantılar', 'status' => true],

            // Qeyri-aktiv nümunələr
            ['name' => 'Köhnə tullantı növü 1', 'status' => false],
            ['name' => 'Köhnə tullantı növü 2', 'status' => false],
        ];

        foreach ($wasteTypes as $type) {
            WasteType::create($type);
        }

        $this->command->info('✓ ' . count($wasteTypes) . ' tullantı növü yaradıldı.');
    }
}
