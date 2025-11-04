# Code Preview

This repository contains a small, self‑contained slice of a Symfony application using Hexagonal Architecture. Start with:
- src/Presentation/Action/RegistrationAction.php

Architecture overview (brief)
- Presentation: thin controller/action + input DTO
- Application: orchestrates use cases and events
- Domain: entities, factory, interfaces (ports)
- Infrastructure: repository adapter and DB helpers

Key files
- src/Presentation/Action/RegistrationAction.php
- src/Presentation/Input/RegistrationActionInput.php
- src/Application/Manager/UserManager.php
- src/Domain/Service/ReferralGenerator.php
- src/Domain/Factory/UserFactory.php
- src/Domain/Entity/User.php
- src/Domain/Interface/UserRepositoryInterface.php
- src/Infrastructure/Repository/UserRepository.php
- src/Domain/Enum/UserStatus.php
- src/Infrastructure/Trait/DatabaseOperationsTrait.php
- src/Application/Event/UserRegisteredEvent.php
- src/Application/EventSubscriber/UserRegisteredEventSubscriber.php
- src/Application/Service/BadgeAssignmentService.php

Quality tools
- PHPStan level 8 (phpstan.dist.neon)
- Deptrac (deptrac.yaml)
- GrumPHP (grumphp.yaml)

Notes
- Layers keep business logic out of controllers and infrastructure out of the domain.
- Queries are parameterized and use Doctrine’s builders.
- DTOs/events keep boundaries explicit.

This code preview is part of a larger proprietary project and is provided strictly for demonstration purposes.
