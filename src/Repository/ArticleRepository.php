<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    public function findByCategory(string $categoryName):array{
        return $this->createQueryBuilder('a')
        ->innerJoin('a.categories', 'categories')
        ->where('categories.name = :category')
        ->setParameter('category', $categoryName)
        ->orderBy('a.createdAt', 'DESC')
        ->getQuery()
        ->getResult();

    }
    public function findAllOrderedByDate():array{
        return $this->createQueryBuilder('a')
        ->leftJoin('a.categories', 'categories')
        ->addSelect('categories')
        ->innerJoin('a.author', 'user')
        ->addSelect('user')
        ->orderBy('a.createdAt', 'DESC')
        ->getQuery()
        ->getResult();
    }

//    /**
//     * @return Article[] Returns an array of Article objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Article
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
