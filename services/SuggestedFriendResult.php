<?php

namespace humhub\modules\suggestedfriends\services;

use humhub\modules\user\models\User;

/**
 * Value object pairing a user with their mutual friend count.
 *
 * @package humhub\modules\suggestedfriends\services
 */
class SuggestedFriendResult
{
    public User $user;
    public int $mutualCount;

    public function __construct(User $user, int $mutualCount)
    {
        $this->user = $user;
        $this->mutualCount = $mutualCount;
    }
}
