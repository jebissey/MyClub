<?php

declare(strict_types=1);

namespace app\modules\Cipher\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;

final readonly class CipherViewModel extends LayoutViewModel
{
    /**
     * @param array<string, mixed> $layoutParams
     */
    public function __construct(array $layoutParams = [])
    {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/admin',
            btnPlus: false,
        );
    }
}
