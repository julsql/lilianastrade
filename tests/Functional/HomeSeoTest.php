<?php

namespace App\Tests\Functional;

class HomeSeoTest extends DatabaseWebTestCase
{
    public function testHomeLinksToPublishedDecksOnly(): void
    {
        $owner = $this->createMerchant('owner');
        $card = $this->createCard($this->createCollection($owner));
        $public = $this->createDeck($owner, true, $card);
        $private = $this->createDeck($owner, false);

        $crawler = $this->client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertCount(1, $crawler->filter('h1'));
        $this->assertCount(1, $crawler->filter('a[href="/deck/'.$public->getId().'"]'));
        $this->assertCount(0, $crawler->filter('a[href="/deck/'.$private->getId().'"]'));
        $this->assertSelectorTextContains('.home-decks', 'deck de owner (1 carte)');
    }

    public function testHomeWithoutPublishedDeck(): void
    {
        $this->client->request('GET', '/');

        $this->assertSelectorTextContains('.home-decks', 'Aucun deck publié');
    }

    public function testDeckAndCardPagesHaveTheirOwnSeoTags(): void
    {
        $owner = $this->createMerchant('owner');
        $card = $this->createCard($this->createCollection($owner), 'Llanowar Elves');
        $deck = $this->createDeck($owner, true, $card);
        $deckPath = '/deck/'.$deck->getId();

        foreach ([$deckPath => 'Deck – Deck Magic de owner', $deckPath.'/card/'.$card->getId() => 'Llanowar Elves'] as $path => $title) {
            $crawler = $this->client->request('GET', $path);

            $this->assertStringStartsWith($title, $crawler->filter('title')->text());
            $this->assertStringContainsString('Magic', (string) $crawler->filter('meta[name="description"]')->attr('content'));
            $this->assertSame('https://lilianastrade.julsql.fr'.$path, $crawler->filter('link[rel="canonical"]')->attr('href'));
        }
    }
}
