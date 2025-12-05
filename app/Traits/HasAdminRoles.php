<?php

namespace App\Traits;

trait HasAdminRoles
{
    /**
     * Check if the admin has a specific role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if the admin is an admin
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if the admin is a moderator
     */
    public function isModerator()
    {
        return $this->hasRole('moderator');
    }

    /**
     * Check if admin has any of the given roles
     */
    public function hasAnyRole(...$roles)
    {
        return in_array($this->role, $roles);
    }
}
