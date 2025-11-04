<?php

declare(strict_types=1);

namespace App\Presentation\Action;

use App\Application\Event\UserRegisteredEvent;
use App\Application\Manager\UserManager;
use App\Domain\Factory\UserFactory;
use App\Presentation\Input\RegistrationActionInput;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use FOS\RestBundle\Controller\Annotations as Rest;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

final readonly class RegistrationAction extends AbstractFOSRestController
{
    public function __construct(
        private UserFactory $userFactory,
        private UserManager $userManager,
        private EventDispatcherInterface $eventDispatcher,
    ) {
    }

    #[Rest\Post('/api/v1/user/register', name: 'api_user_register', format: 'json')]
    public function __invoke(
        #[MapRequestPayload] RegistrationActionInput $input,
    ): Response {
        $view = $this->view(
            null,
            Response::HTTP_CREATED
        );

        $user = $this->userFactory->create(
            $input->name,
            $input->email,
            $input->referral,
            $input->quiz,
        );

        $this->userManager->save($user);

        $event = new UserRegisteredEvent($user, $input->referral);
        $this->eventDispatcher->dispatch($event, UserRegisteredEvent::NAME);

        return $this->handleView($view);
    }
}
