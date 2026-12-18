<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AuditLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['IdUGU', 'Action', 'Cible', 'Details', 'IpAddress'])]
class AuditLog extends Model
{
    /** @use HasFactory<AuditLogFactory> */
    use HasFactory;

    public const CREATED_AT = 'DateLog';

    public const UPDATED_AT = null;

    protected $table = 'audit_log';

    protected $primaryKey = 'IdLog';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'DateLog' => 'datetime',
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
