<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Batik; 
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\DB; // Tambahkan ini

class BatikInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Nonaktifkan pemeriksaan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Hapus semua data yang ada di tabel batik sebelum diisi ulang
        // Ini tidak akan menghasilkan error karena pemeriksaan foreign key sudah dimatikan
        Batik::truncate();
        
        // Aktifkan kembali pemeriksaan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Data motif batik yang Anda miliki
        $batikInfo = [
            'MOTIF BATIK AKA BAJELO' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif aka bajelo mengandung arti bahwa tanaman yang memiliki akar yang saling menjalar dan menyatu. Hal ini mencerminkan adanya keselarasan dan kerja sama antar tiga tungku sajarangan pada figur di lingkungan sosial dan masyarakat adatMinangkabau, yaitu alim ulama, cerdik pandai, dan ninik mamak. Ketiga unsur ini saling terhubung dalam satu kesatuan yang harmonis, yang menciptakan kerukunan dalam nagari.',
            ],
            'MOTIF BATIK AYAM KUKUAK BALENGGEK' => [
                'origin' => 'Solok, Sumatera Barat',
                'philosophy' => 'Motif ini diciptakan oleh pemilik batik Salingka Tabek seorang entrepreneur muda generasi Milenial yaitu , Yusrizal karena terinspirasi melihat kokoh dan megahnya patung ayam yang berada di pusat Kabupaten yaitu dekat dari kantor Bupati Kabupaten Solok. Kemegahan ini mencerminkan kuatnya peran pemimpin dalam melindungi masyarakat nya.',
            ],
            'MOTIF BATIK BUNGA SAWIT' => [
                'origin' => 'Sumatera Barat',
                'philosophy' => 'Motif bunga sawit melambangkan kemakmuran dan kekayaan alam Sumatera Barat. Motif ini menggambarkan pentingnya komoditas kelapa sawit dalam perekonomian lokal dan menjadi simbol keberlimpahan serta harapan untuk masa depan yang lebih baik.',
            ],
            'MOTIF BATIK BURUNG HONG' => [
                'origin' => 'Tanah Datar dan Dharmasraya',
                'philosophy' => 'Motif Burung Hong melambangkan keanggunan, kecantikan, dan keindahan yang sempurna. Motif ini merupakan hasil akulturasi budaya Tionghoa yang melambangkan keseimbangan, harmoni, serta dipercaya membawa kemakmuran dan keberuntungan bagi pemakainya.',
            ],
            'MOTIF BATIK BURUNG KUAUW' => [
                'origin' => 'Hutan tropis Sumatera Barat',
                'philosophy' => 'Burung kuaw termasuk jenis burung langka yang hanya ada di Sumatera Barat. Burung yang memiliki bulu yang indah dan tidak kalah indah dengan burung merak. Keindahan bulu burung kuaw ini menginsiprasi pemilik rumah batik Salingka Tabek menuangkan nya dalam motif batik jenis batik tulis yang di tulis di atas secarik kain dengan bentuk yang indah. Keindahan tersebut mencerminkan filosofi bahwa keindahan akan memancarkan kebaikan, keluhuran budi dan manfaat bagi orang banyak. Keindahan akan memancarkan semangat untuk memberikan yang terbaik bagi orang banyak',
            ],
            'MOTIF BATIK BURUNG MAKAN PADI' => [
                'origin' => 'Solok, Sumatera barat',
                'philosophy' => 'Motif burung makan padi ini mendeskripsikan burung yang menggambarkan kegembiraannya memakan padi di sawah. Buliran padi yang bernas menjadi hal yang menyenangkan bagi burung pemakan padi. Padi yang mengguning dihamparan sawah petani yang luas di deskripsikan oleh pemilik batik Salingka Tabek menjadi kekuatan hubungan antar makluk yang saling memiliki ketergantungan satu sama lain..',
            ],
            'MOTIF BATIK ITIAK PULANG PATANG' => [
                'origin' => 'Minangkabau, Sumatera Barat',
                'philosophy' => 'Motif itiak pulang patang mendeskripsikan bahwa masyarakat Minang Kabau merupakan komunitas yang kental dengan toleransi. Ada nya toleransi yang baik ditandai dengan barisan panjang itik yang selaras dan segaris dalam mengikuti barisan yang teratur dan terpola. Hal ini juga menggambarkan bahwa dalam adat Minang Kabau pemimpin didahulukan selangkah dan ditinggikan seranting. Barisan itik juga memberikan filosofi bahwa pemimpin yang amanah akan diikuti oleh anggotanya baik dalam sikap maupun dalam perbuatan',
            ],
            'MOTIF BATIK KIAMBANG BATUIK LERENG' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif kiambang batauik lereng melambangkan perpaduan antara alam dan adat. Kiambang yang bertautan (batauit) dan melereng atau miring mencerminkan hubungan yang saling menguatkan antar anggota masyarakat meskipun dalam kondisi yang tidak selalu ideal, menanamkan nilai kerja sama dan gotong royong.',
            ],
            'MOTIF BATIK KIAMBANG BATAUIK' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif kiambang batauik melambangkan eratnya persaudaraan dan persatuan dalam masyarakat Minangkabau. Kiambang, sejenis tumbuhan air yang saling bertautan, mencerminkan ikatan kekerabatan yang kuat serta pentingnya musyawarah untuk mufakat.',
            ],
            'MOTIF BATIK MALABUIK PADI (TULIS)' => [
                'origin' => 'Solok, Sumatera barat',
                'philosophy' => 'Motif batik tulis ini mendeskripsikan setelah panen padi di sawah, di lanjutkan dengan kegiatan melambuik padi (Bahasa Indonesia: memukul padi ke suatu objek untuk merontokkan padi dari tangkai/ batang padi) atau memisahkan padi dari tangkai/ batangnya dengan cara memukulkannya pada ke sebuah wadah (objek). Kegiatan ini mengedepankan nilai-nilai gotong-royong dalam hubungan masyarakat yang sama-sama memiliki Lokasi persawahan yang berdekatan. Budaya malambuik padi memiliki local wisdom yang unik dan lestari sampai saat ini khususnya masyarakat yang berada di kabupaten di provinsi Sumatera Barat. Kekuatan dari kearifan lokal ini lah yang diusung oleh pemilik sekaligus pencipta motif.',
            ],
            'MOTIF BATIK POHON KARET' => [
                'origin' => 'Sumatera Barat',
                'philosophy' => 'Motif pohon karet melambangkan ketahanan, pertumbuhan ekonomi, dan kerja keras. Pohon karet yang kuat dan menghasilkan getah yang berharga mencerminkan semangat masyarakat dalam mengolah sumber daya alam untuk kesejahteraan bersama.',
            ],
            'MOTIF BATIK POHON SAWIT' => [
                'origin' => 'Sumatera Barat',
                'philosophy' => 'Sama seperti bunga sawit, motif pohon sawit melambangkan kemakmuran dan vitalitas ekonomi. Motif ini menggambarkan pohon sawit secara utuh, menekankan siklus kehidupan dan manfaatnya yang berkelanjutan bagi masyarakat.',
            ],
            'MOTIF BATIK RANCAK KABUPATEN SOLOK' => [
                'origin' => 'Solok, Sumatera barat',
                'philosophy' => 'Keindahan alam di kabupaten Solok menginsprasi pemilik batik Salingka Tabek mendeskripsikannya dalam sentuhan tangan yang indah di atas kain polos yang berkualitas. Keindahan alam di kabupaten Solok memberikan rasa syukur dan dimanifestasikan dalam motif batik yang menggambarkan keindahan kabupaten Solok dengan kehadiran gunung Talang, Danau Di Atas dan Danau di Bawah ,Danau Singkarak serta keindahan alam lainnya yang dimiliki oleh Kabupaten Solok.',
            ],
            'MOTIF BATIK RANGKIANG' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif rangkiang, lumbung padi khas Minangkabau, melambangkan kemakmuran, kekayaan, dan kebijaksanaan dalam mengelola sumber daya. Motif ini mencerminkan filosofi bahwa kekayaan tidak hanya untuk dinikmati, tetapi juga untuk disimpan dan dibagikan saat dibutuhkan, terutama kepada anggota keluarga yang membutuhkan.',
            ],
            'MOTIF BATIK RUMAH GADANG' => [
                'origin' => 'Sumatera Barat',
                'philosophy' => 'Motif Rumah Gadang melambangkan kebersamaan, kekerabatan, dan nilai musyawarah dalam adat Minangkabau. Rumah Gadang tidak hanya sebagai tempat tinggal, tapi juga pusat kehidupan sosial dan adat. Dalam batik, motif ini mencerminkan jati diri, struktur matrilineial, dan penghormatan terhadap leluhur dan nilai tradisional. Setiap lekukan dan susunan motifnya menggambarkan kerukunan antar keluarga besar yang tinggal dalam satu rumah gadang serta tingginya kedudukan perempuan dalam struktur adat Minang.',
            ],
            'MOTIF BATIK RUMAH GADANG DAN BAMBU' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif ini menggabungkan dua simbol penting: Rumah Gadang yang melambangkan identitas dan kekerabatan, serta bambu yang melambangkan kerukunan, kelenturan, dan manfaat bagi banyak orang. Motif ini mencerminkan filosofi hidup yang harmonis antara adat dan alam.',
            ],
            'MOTIF BATIK RUMAH GADANG URANG KOTO BARU' => [
                'origin' => 'Solok Selatan, Sumatera Barat',
                'philosophy' => 'Motif batik ini menggambarkan kekhasan rumah gadang bagonjong yang dimiliki oleh nagari Koto Tuo yang dikenal dengan Nagari Seribu Rumah Gadang yang berada di Kabupaten Solok Selatan, yaitu bertetanggaan dengan Kabupaten Solok. Nagari ini memiliki rumah gadang bagonjong yang relatif banyak jumlahnya dibanding dengan daerah/ kabupaten lain. Sehingga motif ini menjadi inspirasi baru bagi pemilik sekaligus pencipta motif ini yaitu Yusrizal.',
            ],
            'MOTIF BATIK RUMAH GADANG USANG' => [
                'origin' => 'Solok,Sumatera Barat',
                'philosophy' => 'Motif rumah gadang usang ini mencerminkan bahwa dalam kehidupan ini akan selalu ada regenerasi. Kehadiran rumah gadang usang menjadi sejarah yang menggambarkan prototype, kehidupan dari generasi sebelumnya. Dimana menggambarkan kehidupan generasi sebelumnya yang sangat bersahaja dan ramah dengan alam sekitarnya. Rumah gadang using juga menggambarkan sebuah bukti bahwa kehidupan pernah ada di rumah tersebut yang sudah berlangsung lama dari satu generasi ke generasi berikutnya. Karena itu rumah gadang using perlu tetap di jaga dengan tetap melestarikannya menjadi asset yang bernilai filosofi tinggi.',
            ],
            'MOTIF BATIK TAPAK KUDO' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif tapak kudo (jejak kuda) melambangkan kekuatan, keberanian, dan semangat dalam menempuh perjalanan hidup. Motif ini mengajarkan pentingnya ketekunan, meninggalkan jejak kebaikan, dan selalu melangkah maju dengan pasti.',
            ],
            'MOTIF BATIK TUMBUHAN LAUIK' => [
                'origin' => 'Pesisir Sumatera Barat',
                'philosophy' => 'Motif tumbuhan lauik (tumbuhan laut) mencerminkan kekayaan dan keindahan alam pesisir Minangkabau. Motif ini mengajarkan nilai-nilai adaptasi dan kelenturan, seperti tumbuhan laut yang mampu bertahan dalam arus kehidupan, serta pentingnya menjaga kelestarian alam.',
            ],
            'MOTIF KALUAK PAKU DAN PADI' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif kaluak paku (pakis) dan padi melambangkan kehidupan yang terus tumbuh, rezeki yang melimpah, dan keberlanjutan. Kaluak paku yang terus berkembang mencerminkan generasi yang tumbuh, sementara padi melambangkan kemakmuran dan sumber kehidupan yang tak pernah habis.',
            ],
            'Sumatera_Barat_Rumah_Minang' => [
                'origin' => 'Minangkabau (Sumatera Barat)',
                'philosophy' => 'Motif ini secara spesifik menggambarkan Rumah Gadang sebagai identitas budaya utama Minangkabau. Pola yang terinspirasi dari arsitektur rumah adat ini melambangkan kekerabatan, persatuan, dan nilai-nilai luhur yang diwariskan secara turun-temurun, menjadi simbol kebanggaan dan jati diri.',
            ],
        ];

        foreach ($batikInfo as $name => $info) {
            $existingBatik = Batik::where('batik_name', $name)->first();

            if (!$existingBatik) {
                Batik::create([
                    'user_id' => null, 
                    'filename' => null, 
                    'path' => null,
                    'original_name' => null,
                    'is_minangkabau_batik' => true,
                    'batik_name' => $name,
                    'description' => $info['philosophy'],
                    'origin' => $info['origin'],
                ]);
                Log::info("Batik '$name' berhasil ditambahkan.");
            } else {
                Log::info("Batik '$name' sudah ada, dilewati.");
            }
        }
    }
}