<?php

namespace humhub\modules\suggestedfriends\services;

use humhub\modules\friendship\models\Friendship;
use humhub\modules\user\models\User;

/**
 * Computes friend suggestions for the current user.
 *
 * Algorithm:
 *  1. Collect all accepted friends of the current user.
 *  2. For each friend, collect their friends (2nd-degree connections).
 *  3. Exclude the current user, existing friends, and any pending requests.
 *  4. Rank by mutual friend count descending.
 *
 * @package humhub\modules\suggestedfriends\services
 */
class SuggestedFriendsService
{
    private User $currentUser;

    public function __construct(User $user)
    {
        $this->currentUser = $user;
    }

    /**
     * Returns ranked SuggestedFriendResult objects up to $limit entries.
     *
     * @param int $limit
     * @return SuggestedFriendResult[]
     */
    public function getSuggestions(int $limit = 5): array
    {
        $currentUserId = $this->currentUser->id;

        $friendIds = $this->getFriendIds($currentUserId);

        if (empty($friendIds)) {
            return [];
        }

        $mutualCounts = [];

        foreach ($friendIds as $friendId) {
            $secondDegree = $this->getFriendIds($friendId);

            foreach ($secondDegree as $candidateId) {
                if ($candidateId === $currentUserId || in_array($candidateId, $friendIds, true)) {
                    continue;
                }

                if (!isset($mutualCounts[$candidateId])) {
                    $mutualCounts[$candidateId] = 0;
                }
                $mutualCounts[$candidateId]++;
            }
        }

        if (empty($mutualCounts)) {
            return [];
        }

        arsort($mutualCounts);

        foreach ($this->getPendingRequestIds($currentUserId) as $excludedId) {
            unset($mutualCounts[$excludedId]);
        }

        $topIds = array_slice(array_keys($mutualCounts), 0, $limit, true);

        if (empty($topIds)) {
            return [];
        }

        $users = User::find()
            ->where(['id' => $topIds])
            ->andWhere(['status' => User::STATUS_ENABLED])
            ->indexBy('id')
            ->all();

        $results = [];

        foreach ($topIds as $userId) {
            if (isset($users[$userId])) {
                $results[] = new SuggestedFriendResult($users[$userId], $mutualCounts[$userId]);
            }
        }

        return $results;
    }

    /**
     * @param int $userId
     * @return int[]
     */
    private function getFriendIds(int $userId): array
    {
        return (array) Friendship::find()
            ->select('user_id')
            ->where(['friend_user_id' => $userId])
            ->column();
    }

    /**
     * @param int $userId
     * @return int[]
     */
    private function getPendingRequestIds(int $userId): array
    {
        $sent = (array) Friendship::find()
            ->select('friend_user_id')
            ->where(['user_id' => $userId])
            ->column();

        $received = (array) Friendship::find()
            ->select('user_id')
            ->where(['friend_user_id' => $userId])
            ->column();

        return array_unique(array_merge($sent, $received));
    }
}
