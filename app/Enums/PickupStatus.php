<?php

namespace App\Enums;

enum PickupStatus: string
{
    case Waiting = 'Menunggu penjemputan';
    case Assigned = 'Teknisi ditugaskan';
    case Departed = 'Menuju lokasi pelanggan';
    case Collected = 'Perangkat dijemput';
    case Received = 'Tiba di workshop';

    public function description(): string
    {
        return match ($this) {
            self::Waiting => 'Admin akan memilih teknisi untuk menjemput perangkat Anda.',
            self::Assigned => 'Teknisi akan menghubungi Anda sebelum berangkat.',
            self::Departed => 'Siapkan perangkat dan aksesori yang akan diserahkan. Periksa nama teknisi saat tiba.',
            self::Collected => 'Teknisi telah mengambil perangkat. Pemeriksaan dimulai setelah perangkat tiba di workshop.',
            self::Received => 'Workshop telah menerima perangkat Anda. Ikuti perkembangan servis di bawah ini.',
        };
    }
}
