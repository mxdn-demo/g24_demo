<?php

namespace App\Command;

use App\Service\IntegrationService;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:monitoring-sync',
    description: 'Запуск выгрузки по интеграциям',
)]
class SyncMonitoringCommand extends Command
{
    public function __construct(private Security $security, private IntegrationService $integrationService)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
      /*  $this
            //->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
            ->addOption('day', null, InputOption::VALUE_OPTIONAL, 'День в формате YYYY-MM-DD')
        ;*/
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $this->integrationService->runSync();


        return Command::SUCCESS;
    }
}
