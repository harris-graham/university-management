<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\NotificationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['IdUGU', 'Message', 'TypeNotif', 'Lu'])]
class Notification extends Model
{
    /** @use HasFactory<NotificationFactory> */
    use HasFactory;

    public const CREATED_AT = 'DateCreation';

    public const UPDATED_AT = null;

    protected $table = 'notification';

    protected $primaryKey = 'IdNotif';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Lu' => 'boolean',
            'DateCreation' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Utilisateur, $this>
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'IdUGU', 'IdUGU');
    }
}
