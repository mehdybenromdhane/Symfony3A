<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    //    /**
    //     * @return Book[] Returns an array of Book objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('b.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Book
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }




    public function findBookByCategory()
    {
        // 1. Accéder à l'EntityManager
        $em = $this->getEntityManager();
        // 2. Créer une Requête DQL avec createQuery
        $query = $em->createQuery("SELECT b FROM App\Entity\Book b WHERE b.category LIKE 'Romance'");
        // 4. Exécuter la Requête
        $results = $query->getResult();
        return $results;
    }


    public function updateBook($old, $new)
    {
        return $this->createQueryBuilder('b')

            ->update()->set('b.category', ':cat')
            ->setParameter('cat', $new)
            ->Where('b.category LIKE :val')
            ->setParameter('val', $old)
            ->getQuery()
            ->execute()
        ;
    }


    public function bookByAuthor($author)
    {

        return $this->createQueryBuilder('b')
            ->join('b.author', 'a')
            ->addSelect('a')
            ->where('a.username LIKE :author')
            ->setParameter('author', $author)
            ->getQuery()->getResult();
    }
}
