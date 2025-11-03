<?php

namespace App\Command;

use App\Service\SkillService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'gwd:scrape:skills')]
class ScrapeSkillsCommand
{
    public function __construct(
        private SkillService $skillService,
    ) {
    }

    public function __invoke(OutputInterface $output): int
    {
        $output->writeln('Scraping du wiki Guild Wars...');

        $this->skillService->scrapSkillData();

        $output->writeln('Scraping terminé !');

        return Command::SUCCESS;
    }
}
