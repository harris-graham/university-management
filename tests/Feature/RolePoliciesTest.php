<?php

declare(strict_types=1);

use App\Domain\Identity\Enums\Role;
use App\Models\AnneeUniv;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Model;

function userWithRole(Role $role, ?string $mention = null): Utilisateur
{
    return (new Utilisateur)->forceFill([
        'AbrRole' => $role->value,
        'CodeMention' => $mention,
    ]);
}

/**
 * @param  class-string<Model>  $class
 */
function modelInMention(string $class, string $mention): Model
{
    return (new $class)->forceFill(['CodeMention' => $mention]);
}

function gradeInMention(string $mention): Controle
{
    return (new Controle)->setRelation('examen', modelInMention(Examen::class, $mention));
}

it('lets every role read students, restricting a Responsable to their mention', function (): void {
    $etudiant = modelInMention(Etudiant::class, 'IG');

    expect(userWithRole(Role::Scolarite)->can('view', $etudiant))->toBeTrue()
        ->and(userWithRole(Role::Secretaire)->can('view', $etudiant))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('view', $etudiant))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'GC')->can('view', $etudiant))->toBeFalse()
        ->and(userWithRole(Role::RespMention, 'GC')->can('viewAny', Etudiant::class))->toBeTrue();
});

it('lets only Scolarité and Secrétaire enrol, edit and expel students', function (Role $role, bool $allowed): void {
    $user = userWithRole($role, $role === Role::RespMention ? 'IG' : null);
    $etudiant = modelInMention(Etudiant::class, 'IG');

    expect($user->can('create', Etudiant::class))->toBe($allowed)
        ->and($user->can('update', $etudiant))->toBe($allowed)
        ->and($user->can('delete', $etudiant))->toBe($allowed);
})->with([
    [Role::Scolarite, true],
    [Role::Secretaire, true],
    [Role::RespMention, false],
]);

it('scopes subject and exam writes by role and mention', function (Model $model): void {
    $class = $model::class;

    expect(userWithRole(Role::Scolarite)->can('update', $model))->toBeTrue()
        ->and(userWithRole(Role::Scolarite)->can('create', [$class, 'GC']))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('update', $model))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('delete', $model))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('create', [$class, 'IG']))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('create', [$class, 'GC']))->toBeFalse()
        ->and(userWithRole(Role::RespMention, 'GC')->can('update', $model))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('update', $model))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('create', [$class, 'IG']))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('delete', $model))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('view', $model))->toBeTrue()
        ->and(userWithRole(Role::Secretaire)->can('viewAny', $class))->toBeTrue();
})->with([
    'Matiere' => [fn (): Model => modelInMention(Matiere::class, 'IG')],
    'Examen' => [fn (): Model => modelInMention(Examen::class, 'IG')],
]);

it('scopes grade writes by role and mention but lets everyone read', function (): void {
    $examen = modelInMention(Examen::class, 'IG');
    $controle = gradeInMention('IG');

    expect(userWithRole(Role::Scolarite)->can('update', $controle))->toBeTrue()
        ->and(userWithRole(Role::Scolarite)->can('create', [Controle::class, $examen]))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('update', $controle))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('delete', $controle))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'IG')->can('create', [Controle::class, $examen]))->toBeTrue()
        ->and(userWithRole(Role::RespMention, 'GC')->can('update', $controle))->toBeFalse()
        ->and(userWithRole(Role::RespMention, 'GC')->can('create', [Controle::class, $examen]))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('update', $controle))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('delete', $controle))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('create', [Controle::class, $examen]))->toBeFalse()
        ->and(userWithRole(Role::Secretaire)->can('view', $controle))->toBeTrue()
        ->and(userWithRole(Role::Secretaire)->can('viewAny', Controle::class))->toBeTrue();
});

it('lets only Scolarité open an academic year', function (Role $role, bool $allowed): void {
    expect(userWithRole($role)->can('create', AnneeUniv::class))->toBe($allowed);
})->with([
    [Role::Scolarite, true],
    [Role::Secretaire, false],
    [Role::RespMention, false],
]);
