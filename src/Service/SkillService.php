<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DomCrawler\Crawler;
use App\Entity\Skill;
use Symfony\Component\HttpClient\HttpClient;

class SkillService
{
    // Base wiki url
    private string $baseUrl = 'https://wiki.guildwars.com';

    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    /**
     * Scrap all skills data from the wiki
     *
     * Return all scraped skills
     */
    public function scrapSkillData(): array
    {
        $skills = [];
        foreach ($this->getUrlsToCrawl() as $prof => $url) {
            $crawler = $this->crawlUrl($url);
            $professionSkills = $this->extractSkills($crawler);

            $skills[$prof] = $professionSkills;
        }

        return $skills;
    }

    /**
     * Extract all skills data from the crawled page
     *
     * New skills are persisted and changes flushed.
     */
    public function extractSkills(Crawler $crawler): array
    {
        $skills = [];
        $crawler->filter('table.sortable tbody tr')->each(function (Crawler $row) use (&$skills) {
            // Ignore the first row (header)
            if ($row->text() === 'IconNameDescriptionAttributeCampaign') {
                return;
            }

            $skills[] = $this->extractSkill($row);
        });

        $this->em->flush();

        return $skills;
    }

    /**
     * Extract skill data from the crawled row (from the skill table)
     */
    private function extractSkill(Crawler $row): Skill
    {
        $thNodes = $row->filter('th');
        $tdNodes = $row->filter('td');

        $skill = new Skill();
        $skill->setName($thNodes->filterXPath('.//a[not(img)]')->text());
        $skill->setImage($this->baseUrl . $thNodes->filterXPath('.//a/img')->attr('src'));
        $skill->setDescription($tdNodes->eq(0)->text());
        $skill->setAdrenaline((int) $tdNodes->eq(1)->text());
        $skill->setEnergy((int) $tdNodes->eq(2)->filterXPath('.//text()')->text());
        $skill->setActivation((float) $tdNodes->eq(3)->text());
        $skill->setRecharge((int) $tdNodes->eq(4)->filterXPath('.//text()')->text());
        $skill->setAttribute($tdNodes->eq(6)->filterXPath('.//text()')->text());
        $skill->setCampaign($tdNodes->eq(7)->filterXPath('.//a')->text());

        $this->em->persist($skill);

        return $skill;
    }

    /**
     * Return a crawler for the given URL
     */
    private function crawlUrl(string $url): Crawler
    {
        $client = HttpClient::create();
        $response = $client->request('GET', $this->baseUrl . $url);
        $html = $response->getContent();
        return new Crawler($html);
    }

    /**
     * Return all pages to scrap
     *
     * List of all skills by profession
     */
    private function getUrlsToCrawl(): array
    {
        return [
            'warrior' => '/wiki/List_of_warrior_skills',
            'ranger' => '/wiki/List_of_ranger_skills',
            'monk' => '/wiki/List_of_monk_skills',
            'necromancer' => '/wiki/List_of_necromancer_skills',
            'mesmer' => '/wiki/List_of_mesmer_skills',
            'elementalist' => '/wiki/List_of_elementalist_skills',
            'assassin' => '/wiki/List_of_assassin_skills',
            'ritualist' => '/wiki/List_of_ritualist_skills',
            'paragon' => '/wiki/List_of_paragon_skills',
            'dervish' => '/wiki/List_of_dervish_skills',
            'common' => '/wiki/List_of_common_skills',
        ];
    }
}
