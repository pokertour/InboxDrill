<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Viewer = 'viewer';
    case Learner = 'learner';

    public function canEdit(): bool
    {
        return in_array($this, [self::Admin, self::Editor], true);
    }
}
