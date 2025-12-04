<?php

namespace backend\states;

use backend\enums\AppleStatus;

class OnTreeState extends AbstractAppleState
{
    public function canFall(): bool
    {
        return true;
    }

    public function fall(): void
    {
        $this->apple->fell_at = time();
        $this->apple->setStatusEnum(AppleStatus::ON_GROUND);
    }

    public function getStatusName(): string
    {
        return 'На дереве';
    }
}