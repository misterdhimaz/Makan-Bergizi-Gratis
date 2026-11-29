<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryDocument extends Model
{
    public const TYPE_SURAT_JALAN = 'surat_jalan';

    public const TYPE_BAST = 'bast';

    public const TYPE_BERITA_ACARA_KEJADIAN = 'berita_acara_kejadian';

    protected $fillable = [
        'delivery_route_id',
        'document_type',
        'path',
        'original_name',
        'mime',
        'size',
        'uploaded_by',
    ];

    public function typeLabel(): string
    {
        return match ($this->document_type) {
            self::TYPE_BAST => 'Berita Acara Serah Terima (BAST)',
            self::TYPE_BERITA_ACARA_KEJADIAN => 'Berita Acara Kejadian',
            default => 'Surat Jalan',
        };
    }

    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    public function deliveryRoute(): BelongsTo
    {
        return $this->belongsTo(DeliveryRoute::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
