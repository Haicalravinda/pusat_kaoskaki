<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImportUserSocks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-user-socks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import 30 socks products from public/images/ screenshots automatically';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting socks auto-import process...');

        $mappings = [
            1637 => [
                'name' => 'Kaos Kaki Polos Hitam & Navy (Isi 3 Pasang)',
                'category_id' => 3, // Kantor
                'price' => 29000,
                'stock' => 24,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki kerja polos minimalis berkualitas tinggi. Lembut dan nyaman dipakai seharian.'
            ],
            1638 => [
                'name' => 'Kaos Kaki Casual Basic Mix Color (Paket 3 Pasang)',
                'category_id' => 3, // Kantor
                'price' => 32000,
                'stock' => 15,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Paket ekonomis isi 3 pasang kaos kaki kasual dengan perpaduan warna basic yang elegan.'
            ],
            1639 => [
                'name' => 'Kaos Kaki Jempol Premium Warna Pastel (Jempol Muslimah)',
                'category_id' => 5, // Muslimah
                'price' => 15000,
                'stock' => 50,
                'stock_unit' => 'pcs',
                'size' => 'M-L',
                'desc' => 'Kaos kaki jempol khusus muslimah dengan bahan spandex premium dingin dan menyerap keringat.'
            ],
            1640 => [
                'name' => 'Kaos Kaki Sport Crew Cushioning Black Single',
                'category_id' => 2, // Olahraga
                'price' => 18500,
                'stock' => 35,
                'stock_unit' => 'pcs',
                'size' => 'L-XL',
                'desc' => 'Kaos kaki olahraga dengan bantalan tebal di area tumit dan jari kaki untuk performa optimal.'
            ],
            1641 => [
                'name' => 'Kaos Kaki Kantor Pria Bamboo Black Crew',
                'category_id' => 3, // Kantor
                'price' => 22500,
                'stock' => 40,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Terbuat dari serat bambu alami berkualitas tinggi yang anti-bakteri dan anti-bau.'
            ],
            1643 => [
                'name' => 'Kaos Kaki Kerja Tebal Hitam Polos Premium Pack',
                'category_id' => 3, // Kantor
                'price' => 45000,
                'stock' => 12,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki kerja premium dengan serat kain tebal yang awet dan tahan lama.'
            ],
            1644 => [
                'name' => 'Kaos Kaki Olahraga Ankle Athletic Socks Black',
                'category_id' => 2, // Olahraga
                'price' => 14000,
                'stock' => 60,
                'stock_unit' => 'pcs',
                'size' => 'M-L',
                'desc' => 'Model ankle/semata kaki khusus olahraga running atau gym. Ringan dan elastis.'
            ],
            1645 => [
                'name' => 'Kaos Kaki Ankle Short Basic (Hitam, Abu, Putih)',
                'category_id' => 1, // Sekolah
                'price' => 25000,
                'stock' => 30,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki sekolah model pendek warna basic putih, abu, dan hitam untuk kenyamanan ekstra.'
            ],
            1646 => [
                'name' => 'Kaos Kaki Sekolah Putih Tapak Hitam SMP/SMA',
                'category_id' => 1, // Sekolah
                'price' => 9500,
                'stock' => 80,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki sekolah wajib dengan tapak hitam kotoran tidak gampang terlihat. Bahan katun tc.'
            ],
            1647 => [
                'name' => 'Kaos Kaki Basket Running Sporty Black-Grey',
                'category_id' => 2, // Olahraga
                'price' => 24000,
                'stock' => 20,
                'stock_unit' => 'pcs',
                'size' => 'L-XL',
                'desc' => 'Kaos kaki olahraga tinggi medium dengan aksen sporty. Pas untuk basket dan running.'
            ],
            1649 => [
                'name' => 'Kaos Kaki Kasual Comfort Grey Heather',
                'category_id' => 3, // Kantor
                'price' => 13500,
                'stock' => 45,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki kasual abu-abu dengan bahan adem yang cocok dipadukan dengan sepatu sneakers Anda.'
            ],
            1650 => [
                'name' => 'Kaos Kaki Kasual Comfort Dark Navy',
                'category_id' => 3, // Kantor
                'price' => 13500,
                'stock' => 45,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki kasual biru dongker dengan bahan adem yang cocok dipadukan dengan sepatu sneakers Anda.'
            ],
            1662 => [
                'name' => 'Kaos Kaki Sekolah Putih Garis Hitam Double Strip',
                'category_id' => 1, // Sekolah
                'price' => 11000,
                'stock' => 100,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Model klasik kaos kaki sekolah putih dengan strip hitam di bagian atas.'
            ],
            1663 => [
                'name' => 'Kaos Kaki Kasual Striped Retro Grey-White-Black',
                'category_id' => 3, // Kantor
                'price' => 16000,
                'stock' => 30,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Desain kasual retro dengan garis-garis vintage. Sangat stylish untuk hangout.'
            ],
            1664 => [
                'name' => 'Kaos Kaki Sport Running Aerodynamic Grey',
                'category_id' => 2, // Olahraga
                'price' => 19500,
                'stock' => 25,
                'stock_unit' => 'pcs',
                'size' => 'M-L',
                'desc' => 'Desain ergonomis dengan sirkulasi udara maksimal di bagian punggung kaki.'
            ],
            1669 => [
                'name' => 'Kaos Kaki Kasual Motif Daun Clover White Green',
                'category_id' => 3, // Kantor
                'price' => 17500,
                'stock' => 18,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki motif daun clover hijau estetik yang unik untuk gaya berpakaian kasual modern.'
            ],
            1670 => [
                'name' => 'Kaos Kaki Sport Running Fit Navy Blue',
                'category_id' => 2, // Olahraga
                'price' => 19500,
                'stock' => 35,
                'stock_unit' => 'pcs',
                'size' => 'L-XL',
                'desc' => 'Didesain pas mengikuti lekuk kaki untuk olahraga lari, bersepeda, maupun gym.'
            ],
            1671 => [
                'name' => 'Kaos Kaki Ankle Warna Warni (Paket 8 Pasang)',
                'category_id' => 3, // Kantor
                'price' => 68000,
                'stock' => 10,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Paket hemat berisi 8 pasang kaos kaki ankle dengan aneka warna ceria yang menarik.'
            ],
            1672 => [
                'name' => 'Kaos Kaki Kantor Motif Diamond Dark Grey',
                'category_id' => 3, // Kantor
                'price' => 21000,
                'stock' => 28,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Motif diamond klasik memberikan kesan profesional dan rapi saat dipadukan dengan celana bahan.'
            ],
            1673 => [
                'name' => 'Kaos Kaki Sekolah Putih Tapak Hitam Tebal SD',
                'category_id' => 1, // Sekolah
                'price' => 8500,
                'stock' => 120,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Sangat awet untuk anak sekolah SD. Bahan katun spandex tebal menyerap keringat dengan baik.'
            ],
            1674 => [
                'name' => 'Kaos Kaki Kasual Motif Garis Warna-Warni Pastel',
                'category_id' => 3, // Kantor
                'price' => 15500,
                'stock' => 42,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Desain modern dengan garis-garis lembut warna pastel. Nyaman untuk pemakaian santai.'
            ],
            1675 => [
                'name' => 'Kaos Kaki Kasual Striped Double Line Grey',
                'category_id' => 3, // Kantor
                'price' => 14500,
                'stock' => 38,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki kasual abu-abu dengan dua garis putih minimalis di bagian atas.'
            ],
            1676 => [
                'name' => 'Kaos Kaki Kasual Rainbow Striped White',
                'category_id' => 3, // Kantor
                'price' => 16500,
                'stock' => 50,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Gaya vintage putih bersih dengan strip pelangi yang cerah di bagian atas.'
            ],
            1677 => [
                'name' => 'Kaos Kaki Anak Karakter Lucu Set (Multi-Color)',
                'category_id' => 1, // Sekolah
                'price' => 35000,
                'stock' => 22,
                'stock_unit' => 'pcs',
                'size' => 'S-M',
                'desc' => 'Paket kaos kaki anak dengan motif kartun lucu dan warna-warni menarik.'
            ],
            1678 => [
                'name' => 'Kaos Kaki Karakter Cute Sock Single',
                'category_id' => 1, // Sekolah
                'price' => 12500,
                'stock' => 30,
                'stock_unit' => 'pcs',
                'size' => 'S-M',
                'desc' => 'Satu pasang kaos kaki anak dengan gambar karakter lucu di bagian belakang mata kaki.'
            ],
            1679 => [
                'name' => 'Kaos Kaki Kerja Polos Hitam Breathable Cotton',
                'category_id' => 3, // Kantor
                'price' => 14000,
                'stock' => 90,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki hitam formal standar untuk kerja harian. Nyaman digunakan dalam sepatu kulit.'
            ],
            1680 => [
                'name' => 'Kaos Kaki Sport Quarter Cushioned (Mix 3 Pasang)',
                'category_id' => 2, // Olahraga
                'price' => 38000,
                'stock' => 15,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Set isi 3 pasang dengan warna putih, abu, dan hitam untuk melengkapi aktivitas olahraga Anda.'
            ],
            1681 => [
                'name' => 'Kaos Kaki Kerja Katun Premium Exclusive Pack',
                'category_id' => 3, // Kantor
                'price' => 55000,
                'stock' => 12,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Edisi premium kaos kaki kerja katun murni dengan kemasan eksklusif kotak kertas.'
            ],
            1682 => [
                'name' => 'Kaos Kaki Sport Cushioning Low Cut Black',
                'category_id' => 2, // Olahraga
                'price' => 15000,
                'stock' => 70,
                'stock_unit' => 'pcs',
                'size' => 'M-L',
                'desc' => 'Potongan low cut (di bawah mata kaki) dengan pad tipis yang empuk di bagian bawah.'
            ],
            1683 => [
                'name' => 'Kaos Kaki Sport Running White Minimalist',
                'category_id' => 2, // Olahraga
                'price' => 16000,
                'stock' => 65,
                'stock_unit' => 'pcs',
                'size' => 'All Size',
                'desc' => 'Kaos kaki putih minimalis khusus untuk lari atau bersepeda dengan sirkulasi udara tinggi.'
            ],
        ];

        $importedCount = 0;

        foreach ($mappings as $num => $info) {
            $srcName = "Screenshot ({$num}).png";
            $srcPath = public_path("images/{$srcName}");

            if (!File::exists($srcPath)) {
                $this->warn("Source file not found: {$srcPath}");
                continue;
            }

            // Generate clean target filename
            $cleanName = Str::slug($info['name']);
            $targetName = "{$cleanName}.png";
            $targetSubPath = "products/{$targetName}";
            $targetPath = storage_path("app/public/{$targetSubPath}");

            // Ensure directory exists
            File::ensureDirectoryExists(dirname($targetPath));

            // Copy file
            File::copy($srcPath, $targetPath);

            // Create or update Product in Database
            \App\Models\Product::updateOrCreate(
                ['slug' => $cleanName],
                [
                    'category_id' => $info['category_id'],
                    'name' => $info['name'],
                    'price' => $info['price'],
                    'stock' => $info['stock'],
                    'stock_unit' => $info['stock_unit'],
                    'roast_level' => $info['size'],
                    'description' => $info['desc'],
                    'image' => $targetSubPath,
                    'is_available' => true,
                ]
            );

            $this->info("Imported: {$info['name']}");
            $importedCount++;
        }

        $this->info("Process finished! {$importedCount} products imported successfully.");
    }
}
