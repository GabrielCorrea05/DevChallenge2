<?php

namespace App\Policies;

use App\Models\ShoppingList;
use App\Models\User;

/**
 * Quién puede hacer qué con una lista.
 *
 * - view/update (contenido: categorías, productos, etiquetas): propietario y
 *   cualquier miembro añadido con "Compartir".
 * - share: propietario y miembros (una lista compartida es editable por todos).
 * - delete: solo el propietario, para que un invitado no pueda borrar el trabajo
 *   de los demás.
 */
class ShoppingListPolicy
{
    public function view(User $user, ShoppingList $list): bool
    {
        return $this->isMember($user, $list);
    }

    public function update(User $user, ShoppingList $list): bool
    {
        return $this->isMember($user, $list);
    }

    public function share(User $user, ShoppingList $list): bool
    {
        return $this->isMember($user, $list);
    }

    public function delete(User $user, ShoppingList $list): bool
    {
        return $list->owner_id === $user->id;
    }

    private function isMember(User $user, ShoppingList $list): bool
    {
        if ($list->owner_id === $user->id) {
            return true;
        }

        return $list->members()->whereKey($user->id)->exists();
    }
}
