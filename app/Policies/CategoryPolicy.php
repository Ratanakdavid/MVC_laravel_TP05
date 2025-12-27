<?php

namespace App\Policies;

use App\Models\Categories;
use App\Models\User;

class CategoryPolicy
{
    public function view(User $user, Categories $category): bool
    {
        if ($user->hasRole('manager')) return $category->user_id === $user->id;
        if ($user->hasRole('staff')) return $category->assigned_to === $user->id;
        return false;
    }

    public function updateStatus(User $user, Categories $category): bool
    {
        return $user->hasRole('staff') && $category->assigned_to === $user->id;
    }
}