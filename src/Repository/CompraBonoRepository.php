<?php

namespace App\Repository;

use App\Entity\CompraBono;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CompraBonoRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, CompraBono::class);
    }

    public function compraBonoGetById($id) {
        return $this->find($id);
    }

    public function save($compraBono, bool $flush = false): void {
        $em = $this->getEntityManager();
        $em->persist($compraBono);
        if ($flush) {
            $em->flush();
        }
    }

    public function compraBonoByAlumno($alumno) {
        return $this->createQueryBuilder('cb')
                    ->where('cb.alumno = :alumno')
                    ->andWhere('cb.practicasRestantes > 0')
                    ->andWhere('cb.comprado = true')
                    ->setParameter('alumno', $alumno)
                    ->orderBy('cb.fechaCompra', 'ASC') 
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getOneOrNullResult();
    }

    public function totalPracticasRestantes($alumno) {
        return (int) $this->createQueryBuilder('cb')
                    ->select('COALESCE(SUM(cb.practicasRestantes), 0)')
                    ->where('cb.alumno = :alumno')
                    ->andWhere('cb.comprado = true')
                    ->setParameter('alumno', $alumno)
                    ->getQuery()
                    ->getSingleScalarResult();
    }

    public function addCompraBono($alumno, $bono) {
        try {
            $compraBono = new CompraBono();
            $compraBono->setAlumno($alumno)
                       ->setBono($bono)
                       ->setFechaCompra(new \DateTime())
                       ->setPracticasRestantes($bono->getNumPracticas())
                       ->setComprado(false);
            $em = $this->getEntityManager();
            $em->persist($compraBono);
            $em->flush();
            return $compraBono;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function deleteCompraBono($compraBono) {
        try {
            $em = $this->getEntityManager();
            $em->remove($compraBono);
            $em->flush();
            return true;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function comprasRealizadas() {
        return $this->createQueryBuilder('cb')
            ->join('cb.alumno', 'a')->addSelect('a')
            ->join('cb.bono', 'b')->addSelect('b')
            ->where('cb.comprado = true')
            ->orderBy('cb.fechaCompra', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function ingresosMes() {
        $hoy = new \DateTime();
        $primerDia = new \DateTime('first day of this month 00:00:00');
        $ultimoDia = new \DateTime('last day of this month 23:59:59');

        return $this->createQueryBuilder('cb')
            ->select('SUM(b.precio)')
            ->join('cb.bono', 'b')
            ->where('cb.comprado = true')
            ->andWhere('cb.fechaCompra BETWEEN :primerDia AND :ultimoDia')
            ->setParameter('primerDia', $primerDia)
            ->setParameter('ultimoDia', $ultimoDia)
            ->getQuery()
            ->getSingleScalarResult() ?? 0;
    }
}