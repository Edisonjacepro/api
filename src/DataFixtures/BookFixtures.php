<?php

namespace App\DataFixtures;

use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BookFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $books = [
            ['Clean Code', 'Robert C. Martin', '9780132350884', 'A handbook of agile software craftsmanship.', '2008-08-01', '34.90'],
            ['Design Patterns', 'Erich Gamma', '9780201633610', 'Elements of reusable object-oriented software.', '1994-10-31', '44.50'],
            ['The Pragmatic Programmer', 'Andrew Hunt', '9780201616224', 'Your journey to mastery.', '1999-10-20', '39.00'],
        ];

        foreach ($books as [$title, $author, $isbn, $description, $publishedAt, $price]) {
            $book = new Book();
            $book->setTitle($title)
                ->setAuthor($author)
                ->setIsbn($isbn)
                ->setDescription($description)
                ->setPublishedAt(new \DateTimeImmutable($publishedAt))
                ->setPrice($price);

            $manager->persist($book);
        }

        $manager->flush();
    }
}
