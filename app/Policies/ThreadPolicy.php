<?php

namespace App\Policies;

use App\Models\Thread;
use App\Models\User;

class ThreadPolicy
{
    public function update(User $user, Thread $thread): bool
    {
        return $user->isAdmin()
            || $thread->user_id === $user->id
            || ($thread->course && $thread->course->teacher_id === $user->id);
    }

    public function delete(User $user, Thread $thread): bool
    {
        return $this->update($user, $thread);
    }

    public function markBest(User $user, Thread $thread): bool
    {
        return $this->update($user, $thread);
    }

    public function moderate(User $user, Thread $thread): bool
    {
        return $user->isAdmin() || ($thread->course && $thread->course->teacher_id === $user->id);
    }
}
