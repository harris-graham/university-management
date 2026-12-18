<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UtilisateurFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['NomCGU', 'MdpCGU', 'RoleUGU', 'AbrRole', 'Email'])]
#[Hidden(['MdpCGU'])]
class Utilisateur extends Model
{
    /** @use HasFactory<UtilisateurFactory> */
    use HasFactory;

    public const CREATED_AT = 'DateCreation';

    public const UPDATED_AT = null;

    protected $table = 'utilisateur';

    protected $primaryKey = 'IdUGU';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'DateCreation' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Notification, $this>
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'IdUGU', 'IdUGU');
    }

    /**
     * @return HasMany<AuditLog, $this>
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'IdUGU', 'IdUGU');
    }
}
