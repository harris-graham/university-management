<?php

declare(strict_types=1);

namespace App\Models;

use App\Domain\Identity\Enums\Role;
use Database\Factories\UtilisateurFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @property int $IdUGU
 * @property string $NomCGU
 * @property string $MdpCGU
 * @property string $RoleUGU
 * @property string $AbrRole
 * @property string|null $Email
 * @property string|null $CodeMention
 */
#[Fillable(['NomCGU', 'MdpCGU', 'RoleUGU', 'AbrRole', 'Email', 'CodeMention'])]
#[Hidden(['MdpCGU'])]
class Utilisateur extends Authenticatable
{
    /** @use HasFactory<UtilisateurFactory> */
    use HasFactory;

    public const CREATED_AT = 'DateCreation';

    public const UPDATED_AT = null;

    protected $table = 'utilisateur';

    protected $primaryKey = 'IdUGU';

    public function getAuthPasswordName(): string
    {
        return 'MdpCGU';
    }

    /**
     * Remember-me is not supported: the legacy table has no token column.
     */
    public function getRememberTokenName(): string
    {
        return '';
    }

    public function role(): Role
    {
        return Role::from($this->AbrRole);
    }

    /**
     * A user without a mention (Scolarité, Secrétaire) reaches every mention;
     * a scoped user (Responsable de mention) only their own.
     */
    public function managesMention(?string $codeMention): bool
    {
        return $this->CodeMention === null || $this->CodeMention === $codeMention;
    }

    /**
     * @return BelongsTo<Mention, $this>
     */
    public function mention(): BelongsTo
    {
        return $this->belongsTo(Mention::class, 'CodeMention', 'CodeMention');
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

    protected function casts(): array
    {
        return [
            'DateCreation' => 'datetime',
            'MdpCGU' => 'hashed',
        ];
    }
}
