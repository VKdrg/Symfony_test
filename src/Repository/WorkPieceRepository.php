<?php

namespace App\Repository;

use App\Entity\WorkPiece;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<WorkPiece>
 */
class WorkPieceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WorkPiece::class);
    }

    public function searchTitle(string $title): array
    {
        return $this-> createQueryBuilder('o')
            ->andWhere('o.title LIKE :title')               // LIKE pour autoriser la recherche partielle
            ->setParameter('title', '%' . $title . '%')     // pour le LIKE (c'est SQL)
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return WorkPiece[] Returns an array of WorkPiece objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('w')
//            ->andWhere('w.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('w.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?WorkPiece
//    {
//        return $this->createQueryBuilder('w')
//            ->andWhere('w.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
