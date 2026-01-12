<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Book;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Component\HttpKernel\KernelInterface;

class BookApiTest extends ApiTestCase
{
    protected static ?bool $alwaysBootKernel = true;

    protected static function createKernel(array $options = []): KernelInterface
    {
        $env = $options['environment'] ?? $_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? 'test';
        $debug = $options['debug'] ?? $_ENV['APP_DEBUG'] ?? $_SERVER['APP_DEBUG'] ?? true;

        require_once dirname(__DIR__).'/src/Kernel.php';

        return new \App\Kernel($env, $debug);
    }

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
            'headers' => [
                'Content-Type' => 'application/ld+json',
                'Accept' => 'application/ld+json',
            ],
            'body' => json_encode([
                'title' => 'Domain-Driven Design',
                'author' => 'Eric Evans',
                'isbn' => '9780321125217',
                'description' => 'Tackling complexity in the heart of software.',
                'publishedAt' => '2003-08-30T00:00:00+00:00',
                'price' => '49.90',
            ], JSON_THROW_ON_ERROR),
        ]);

        $this->assertResponseStatusCodeSame(201);
        $this->assertJsonContains([
            'title' => 'Domain-Driven Design',
            'author' => 'Eric Evans',
            'isbn' => '9780321125217',
        ]);
        $this->assertMatchesResourceItemJsonSchema(Book::class);

        $data = $response->toArray();
        $client->request('GET', $data['@id'], [
            'headers' => [
                'Accept' => 'application/ld+json',
            ],
        ]);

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
            'headers' => [
                'Content-Type' => 'application/ld+json',
                'Accept' => 'application/ld+json',
            ],
            'body' => json_encode([
                'title' => 'Refactoring',
                'author' => 'Martin Fowler',
                'isbn' => '9780201485677',
                'publishedAt' => '1999-07-08T00:00:00+00:00',
            ], JSON_THROW_ON_ERROR),
        ]);

        $response = $client->request('GET', '/api/books', [
            'headers' => [
                'Accept' => 'application/ld+json',
            ],
        ]);

        $this->assertResponseIsSuccessful();
        $data = $response->toArray();
        $items = $data['hydra:member'] ?? $data['member'] ?? $data['items'] ?? $data['data'] ?? $data;

        $this->assertTrue(is_array($items), 'Collection response should be an array.');
        $this->assertCollectionContains($items, [
            'title' => 'Refactoring',
            'author' => 'Martin Fowler',
        ]);
    }

    private function assertCollectionContains(array $items, array $expected): void
    {
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $matches = true;
            foreach ($expected as $key => $value) {
                if (!array_key_exists($key, $item) || $item[$key] !== $value) {
                    $matches = false;
                    break;
                }
            }

            if ($matches) {
                $this->addToAssertionCount(1);

                return;
            }
        }

        $this->fail('Expected item not found in collection response.');
    }
}
