<?php

declare(strict_types=1);

namespace App\Application\EventSubscriber;

use App\Application\Event\UserRegisteredEvent;
use App\Application\Service\BadgeAssignmentService;
use App\Domain\Entity\Badge;
use App\Domain\Entity\User;
use App\Domain\Interface\MailerInterface;
use App\Domain\Interface\UserRepositoryInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final readonly class UserRegisteredEventSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private MailerInterface $mailer,
        private UserRepositoryInterface $userRepository,
        private BadgeAssignmentService $badgeAssignmentService,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            UserRegisteredEvent::NAME => 'onUserRegistered',
        ];
    }

    public function onUserRegistered(UserRegisteredEvent $event): void
    {
        $user = $event->getUser();
        $referralCode = $event->getReferralCode();

        $this->sendEmails($user);

        $this->assignBadges($referralCode, $user);
    }

    private function sendEmails(User $user): void
    {
        $this->mailer->send([
            "template_id" => 'abc',
            "from" => [
                "name" => "abc.com",
                "email" => "info@abc.com"
            ],
            "personalizations" => [
                [
                    "to" => [
                        [
                            "email" => $user->getEmail()
                        ],
                    ],
                    "bcc" => [
                        [
                            "email" => "abc@gmail.com"
                        ]
                    ],
                    "dynamic_template_data" => [
                        "name" => $user->getUsername(),
                        "email" => $user->getEmail(),
                        "quiz" => $user->getQuiz(),
                    ],

                ]
            ]
        ]);

        $this->mailer->send([
            "list_ids" => ["abc"],
            "contacts" => [
                [
                    "first_name" => $user->getUsername(),
                    "email" => $user->getEmail(),
                ]
            ],
        ],
        CURLOPT_PUT,
        "sendgrid_api");
    }

    private function assignBadges(string|null $referralCode, User $registeredUser): void
    {
        $this->badgeAssignmentService->assignBadge($registeredUser, Badge::BITCOINER);

        if ($referralCode) {
            $user = $this->userRepository->findOneBy(['referral' => $referralCode]);
            if ($user) {
                $referredUsers = $this->userRepository->countReferredUsers($referralCode);
                $this->badgeAssignmentService->assignBadgeForReferredUsers($user, $referredUsers);
            }
        }
    }
}
