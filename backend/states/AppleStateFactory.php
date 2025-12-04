<?php

namespace backend\states;

use backend\models\Apple;
use backend\interfaces\AppleStateInterface;
use backend\enums\AppleStatus;

class AppleStateFactory
{
    public static function create(Apple $apple): AppleStateInterface
    {
        $status = $apple->getStatusEnum();

        return match($status) {
            AppleStatus::ON_TREE => new OnTreeState($apple),
            AppleStatus::ON_GROUND => new OnGroundState($apple),
            AppleStatus::ROTTEN => new RottenState($apple),
        };
    }
}