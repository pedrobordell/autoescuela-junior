<?php

namespace App\Repository;

use App\Entity\ResultadoExamen;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ResultadoExamenRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, ResultadoExamen::class);
    }

    public function guardar($alumno, int $aciertos, int $total, float $nota) {
        try {
            $resultado = new ResultadoExamen();
            $resultado->setAlumno($alumno)
                      ->setFecha(new \DateTime())
                      ->setAciertos($aciertos)
                      ->setTotal($total)
                      ->setNota($nota);

            $em = $this->getEntityManager();
            $em->persist($resultado);
            $em->flush();
            return $resultado;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function resultadosByAlumno($alumno) {
        return $this->createQueryBuilder('r')
                    ->where('r.alumno = :alumno')
                    ->setParameter('alumno', $alumno)
                    ->orderBy('r.fecha', 'DESC')
                    ->getQuery()
                    ->getResult();
    }
}
