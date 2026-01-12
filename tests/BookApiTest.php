<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Book;
use Doctrine\ORM\Tools\SchemaTool;

class BookApiTest extends ApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        self::ensureKernelShutdown();
        static::createClient();

        $manager = static::getContainer()->get('doctrine')->getManager();
        $metadata = $manager->getMetadataFactory()->getAllMetadata();

        if (!$metadata) {
            return;
        }

        $tool = new SchemaTool($manager);
        $tool->dropSchema($metadata);
        $tool->createSchema($metadata);
    }

    public function testCreateAndGetBook(): void
    {
        $client = static::createClient();

        $response = $client->request('POST', '/api/books', [
            'json' => [
                'title' => 'Domain-Driven Design',
                'author' => 'Eric Evans',
                'isbn' => '9780321125217',
                'description' => 'Tackling complexity in the heart of software.',
                'publishedAt' => '2003-08-30T00:00:00+00:00',
                'price' => '49.90',
            ],
        ]);

        $this->assertResponseStatusCodeSame(201);
        $this->assertJsonContains([
            'title' => 'Domain-Driven Design',
            'author' => 'Eric Evans',
            'isbn' => '9780321125217',
        ]);
        $this->assertMatchesResourceItemJsonSchema(Book::class);

        $data = $response->toArray();
        $client->request('GET', $data['@id']);

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            'title' => 'Domain-Driven Design',
            'author' => 'Eric Evans',
        ]);
    }

    public function testGetBookCollection(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/books', [
            'json' => [
                'title' => 'Refactoring',
                'author' => 'Martin Fowler',
                'isbn' => '9780201485677',
                'publishedAt' => '1999-07-08T00:00:00+00:00',
            ],
        ]);

        $client->request('GET', '/api/books');

        $this->assertResponseIsSuccessful();
        $this->assertMatchesResourceCollectionJsonSchema(Book::class);
        $this->assertJsonContains([
            'hydra:member' => [
                [
                    'title' => 'Refactoring',
                    'author' => 'Martin Fowler',
                ],
            ],
        ]);
    }
}
