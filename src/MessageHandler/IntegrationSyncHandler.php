<?php

namespace App\MessageHandler;

use App\Message\IntegrationSync;
use App\Service\IntervalMonitoringAnalyzer;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class IntegrationSyncHandler
{
    public function __construct(private IntervalMonitoringAnalyzer $analyzer)
    {
    }

    public function __invoke(IntegrationSync $message): void
    {
        $this->analyzer->runIntegration($message->integration);
    }
}
