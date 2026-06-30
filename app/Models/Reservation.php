<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'nail_art_design_id',
        'consultation_id',
        'reservation_date',
        'reservation_time',
        'status',
        'notes',
    ];

    protected static function booted()
    {
        static::updated(function ($reservation) {
            if ($reservation->isDirty('status')) {
                if ($reservation->status === 'confirmed') {
                    if ($reservation->customer_phone) {
                        $fonnteService = new \App\Services\FonnteService();
                        $message = "Halo {$reservation->customer_name}, reservasi Nail Art Anda untuk tanggal {$reservation->reservation_date} jam {$reservation->reservation_time} telah DISETUJUI. Terima kasih dan sampai jumpa!";
                        $fonnteService->sendMessage($reservation->customer_phone, $message);
                    }
                } elseif ($reservation->status === 'cancelled') {
                    if ($reservation->customer_phone) {
                        $fonnteService = new \App\Services\FonnteService();
                        $message = "Halo {$reservation->customer_name}, mohon maaf, reservasi Nail Art Anda untuk tanggal {$reservation->reservation_date} jam {$reservation->reservation_time} telah DIBATALKAN. Silakan hubungi kami atau buat jadwal baru.";
                        $fonnteService->sendMessage($reservation->customer_phone, $message);
                    }
                }
            }
        });
    }

    public function design()
    {
        return $this->belongsTo(NailArtDesign::class, 'nail_art_design_id');
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }
}
