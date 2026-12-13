<?php

namespace App\Policies;

use App\Models\Appeal;
use App\Models\User;

class AppealPolicy
{
    // Звернення бачить автор або адміністратор (кураторка).
    public function view(User $user, Appeal $appeal): bool
    {
        return $user->id === $appeal->user_id || $user->isAdmin();
    }
}
