<?php

namespace App\MessageHandler;

use App\Message\SendNotify;
use App\Service\NotificationService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class SendNotifyHandler
{
    public function __construct(private NotificationService $service)
    {
    }

    public function __invoke(SendNotify $message): void
    {
        $this->service->insert($message->companyOrUser, $message->type, $message->params);
    }
}
