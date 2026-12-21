<?php

namespace App\Models;

use App\Enums\Perfil;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'ativo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * O perfil do usuário como Enum, ou null se ainda não tiver um.
     * Regra: cada usuário tem um único perfil.
     */
    public function perfil(): ?Perfil
    {
        $nome = $this->getRoleNames()->first();

        return $nome ? Perfil::tryFrom($nome) : null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Perfis que o ADMINISTRADOR pode atribuir na tela de usuários.
     * O Candidato fica de fora: ele se cadastra sozinho (Etapa 4).
     *
     * @return list<Perfil>
     */
    public static function perfisInternos(): array
    {
        return [Perfil::Administrador, Perfil::Coordenacao, Perfil::Avaliador];
    }

    /** Procura no nome ou no e-mail. */
    public function scopeBusca(Builder $query, ?string $termo): void
    {
        $termo = trim((string) $termo);

        if ($termo === '') {
            return;
        }

        $query->where(function (Builder $q) use ($termo) {
            $q->where('name', 'like', "%{$termo}%")
                ->orWhere('email', 'like', "%{$termo}%");
        });
    }
}
