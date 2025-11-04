<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\Badge;
use App\Domain\Entity\BadgeUser;
use App\Domain\Entity\User;
use App\Domain\Factory\BadgeUserFactory;
use App\Domain\Interface\BadgeRepositoryInterface;
use App\Domain\Interface\BadgeUserRepositoryInterface;

final readonly class BadgeAssignmentService
{
    public function __construct(
        private BadgeRepositoryInterface $badgeRepository,
        private BadgeUserRepositoryInterface $badgeUserRepository,
        private BadgeUserFactory $badgeUserFactory,
    ) {
    }

    public function assignBadgeForReferredUsers(
        User $user,
        int $numberOfReferredUsers,
    ): void {
        $referredBadgesCodes = [
            Badge::ORANGE_PILL_STARTER,
            Badge::ORANGE_PILL_MASTER,
            Badge::ORANGE_PILL_LEGEND,
        ];

        $badges = $this->badgeRepository->findByCodes($referredBadgesCodes);

        /** @var Badge $badge */
        foreach ($badges as $badge) {
            $badgeUser = $this->badgeUserRepository->findOneBy([
                BadgeUser::USER => $user,
                BadgeUser::BADGE => $badge,
            ]);

            if (!$badgeUser && $numberOfReferredUsers >= 21) {
                if ($badge->getCode() !== Badge::ORANGE_PILL_LEGEND) {
                    continue;
                }

                $this->createBadgeUser($user, $badge);
                return;
            }

            if (!$badgeUser && $numberOfReferredUsers >= 10) {
                if ($badge->getCode() !== Badge::ORANGE_PILL_MASTER) {
                    continue;
                }

                $this->createBadgeUser($user, $badge);
                return;
            }

            if (!$badgeUser && $numberOfReferredUsers >= 3) {
                if ($badge->getCode() !== Badge::ORANGE_PILL_STARTER) {
                    continue;
                }

                $this->createBadgeUser($user, $badge);
                return;
            }
        }
    }

    public function assignBadge(User $user, string $badgeCode): void
    {
        $badge = $this->badgeRepository->findOneBy([Badge::CODE => $badgeCode]);
        if ($badge === null) {
            return;
        }

        $existing = $this->badgeUserRepository->findOneBy([
            BadgeUser::USER => $user,
            BadgeUser::BADGE => $badge,
        ]);

        if ($existing === null) {
            $this->createBadgeUser($user, $badge);
        }
    }

    private function createBadgeUser(User $user, Badge $badge): void
    {
        $badgeUser = $this->badgeUserFactory->create($user, $badge);
        $this->badgeUserRepository->save($badgeUser);
    }
}
