<?php

namespace App\Support;

class Jalisa
{
    /**
     * Membangun tautan WhatsApp (wa.me) dengan pesan otomatis.
     */
    public static function waLink(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) config('jalisa.whatsapp'));
        $text = $message ?: config('jalisa.whatsapp_default_text');

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
    }

    /**
     * Pesan WhatsApp khusus untuk sebuah layanan.
     */
    public static function waService(string $service): string
    {
        return self::waLink("Halo Jalisa Trans, saya tertarik dengan layanan {$service}. Mohon informasi detail dan harga yang tersedia.");
    }

    /**
     * Pesan WhatsApp khusus untuk sebuah rute.
     */
    public static function waRoute(string $asal, string $tujuan): string
    {
        return self::waLink("Halo Jalisa Trans, saya ingin memesan rute {$asal} - {$tujuan}. Mohon informasi jadwal dan harga yang tersedia.");
    }

    /**
     * Pesan WhatsApp khusus untuk armada.
     */
    public static function waFleet(string $nama): string
    {
        return self::waLink("Halo Jalisa Trans, saya ingin menyewa {$nama}. Mohon informasi ketersediaan dan harga.");
    }

    /**
     * Format harga rupiah.
     */
    public static function rupiah($value): string
    {
        if ($value === null || $value === '') {
            return 'Hubungi Kami';
        }

        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}
