<?php

namespace App\Repository;

use App\Entity\Loan;
use App\Entity\User;
use App\Entity\WorkPiece;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Loan>
 */
class LoanRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Loan::class);
    }

    // fonction pour éviter qu'un utilisateur ré-emprunte un même ouvrage
    public function findByWorkAndUser(User $user, WorkPiece $workPiece): ?Loan
    {
        return $this->createQueryBuilder('loan')
            ->join('loan.copy', 'l')
            // ⮤ jointure  ⮤ table ⮤ alias
            ->andWhere('loan.user = :user')
            ->andWhere('l.workpiece = :workpiece')
            ->setParameter('user', $user)
            ->setParameter('workpiece', $workPiece)
            ->getQuery()// -> SQL query
            ->getResult();
    }

//    /**
//     * @return Loan[] Returns an array of Loan objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('l.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Loan
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
