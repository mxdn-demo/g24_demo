<?php

namespace App\MessageHandler;

use App\Message\ReportGenerateMessage;
use App\Service\ReportService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ReportGenerateMessageHandler
{
    public function __construct(private ReportService $reportService)
    {
    }

    public function __invoke(ReportGenerateMessage $message): void
    {
        $this->reportService->generateFiles($message->report);
    }
}
