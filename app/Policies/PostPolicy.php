<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function delete(User $user, Post $post): bool
    {
        $thread = $post->thread;

        return $user->isAdmin()
            || $post->user_id === $user->id
            || ($thread->course && $thread->course->teacher_id === $user->id);
    }
}
