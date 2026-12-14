<?php

namespace App\Services;

/**
 * Balasan cadangan saat OpenRouter sedang tidak bisa dihubungi,
 * supaya mahasiswa tidak pernah dibiarkan menunggu tanpa jawaban.
 */
class FallbackResponder
{
    public function reply(string $message, int $turn): string
    {
        $m = mb_strtolower($message);

        $buckets = [
            'cemas' => [['cemas', 'takut', 'panik', 'deg-degan', 'deg degan', 'overthinking', 'khawatir', 'gelisah'],
                "Kedengarannya pikiranmu lagi riuh banget ya. Coba tarik napas pelan: hirup 4 hitungan, tahan 4, hembus 6. Kalau sudah, ceritakan satu hal yang paling bikin kamu cemas sekarang — kita urai bareng-bareng, satu per satu."],
            'sedih' => [['sedih', 'nangis', 'menangis', 'kecewa', 'sendirian', 'kesepian', 'hampa', 'patah hati', 'down'],
                "Terima kasih sudah mau cerita. Rasa sedih itu valid, kamu nggak perlu buru-buru merasa baik-baik saja. Aku di sini dan mendengarkan. Mau cerita apa yang paling berat hari ini?"],
            'lelah' => [['capek', 'lelah', 'burnout', 'kewalahan', 'tugas', 'skripsi', 'deadline', 'ujian', 'stres', 'stress'],
                "Beban kuliah memang bisa terasa menumpuk. Kamu sudah bertahan sejauh ini, itu bukan hal kecil. Coba pilah dulu: mana yang mendesak, mana yang bisa menunggu? Kalau mau, tulis semuanya di sini dan kita susun prioritasnya."],
            'marah' => [['marah', 'kesal', 'benci', 'jengkel', 'emosi', 'sebel'],
                "Wajar banget kalau kamu kesal. Emosi itu sinyal bahwa ada yang penting buatmu. Ceritakan apa yang terjadi, tanpa perlu disaring — aku dengerin."],
            'senang' => [['senang', 'bahagia', 'lega', 'bersyukur', 'seneng'],
                "Wah, senang dengernya! Momen baik layak dirayakan walau kecil. Apa yang bikin harimu terasa ringan?"],
        ];

        foreach ($buckets as [$words, $text]) {
            foreach ($words as $w) {
                if (str_contains($m, $w)) {
                    return $text;
                }
            }
        }

        $generic = [
            "Aku dengerin kok. Boleh ceritakan lebih banyak? Apa yang kamu rasakan saat ini, dan sejak kapan perasaan itu muncul?",
            "Terima kasih sudah terbuka. Dari ceritamu, sepertinya ini cukup berarti buat kamu. Apa yang paling kamu butuhkan sekarang: didengarkan, saran, atau sekadar ditemani?",
            "Pelan-pelan saja, nggak ada yang salah dengan caramu bercerita. Kalau mau ngobrol dengan manusia, kamu bisa pilih Konselor Sebaya di Feelora kapan saja.",
        ];

        return $generic[$turn % count($generic)];
    }
}
