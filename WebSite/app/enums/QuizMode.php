<?php

declare(strict_types=1);

namespace app\enums;

enum QuizMode: string
{
    case Deferred = 'deferred';
    case Live = 'live';
}
