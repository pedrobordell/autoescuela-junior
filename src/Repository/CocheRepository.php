<?php

namespace App\Repository;

use App\Entity\Coche;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CocheRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Coche::class);
    }
    
    public function cocheGetById($id) {
        return $this->find($id);
    }

    public function getCocheByMatricula($matricula) {
        return $this->findOneBy(['matricula'=>$matricula]);
    }

    function cochesGetAll() {
        return $this->findAll();
    }

    public function cochesGetAllActivos() {
        return $this->findBy(['activo' => true]);
    }

    public function contarCoches() {
        return $this->createQueryBuilder('c')
            ->select('COUNT(c.idCoche)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function cocheAdd(
        $marca, $modelo, $matricula, $color, $foto
    ) {
        try {
            $coche = new Coche();
            $coche->setMarca($marca)
                  ->setModelo($modelo)
                  ->setMatricula($matricula)
                  ->setColor($color)
                  ->setFoto($foto)
                  ->setActivo(true);

            $em = $this->getEntityManager();
            $em->persist($coche);
            $em->flush();
            return $coche;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function cocheEdit(
        $marca, $modelo, $matricula, $color, $foto, $id
    ) {
        try {
            $coche = $this->find($id);
            if ($coche === null) {
                return null;
            }

            $coche->setMarca($marca)
                  ->setModelo($modelo)
                  ->setMatricula($matricula)
                  ->setColor($color)
                  ->setFoto($foto);
            
            $em = $this->getEntityManager();
            $em->flush();
            return $coche;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function cocheDarAlta($id) {
        try {
            $coche = $this->find($id);

            if ($coche === null) {
                return null;
            }

            $coche->setActivo(true);
            $em = $this->getEntityManager();
            $em->flush();
            return $coche;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function cocheDarBaja($id) {
        try {
            $coche = $this->find($id);

            if ($coche === null) {
                return null;
            }

            $coche->setActivo(false);
            $em = $this->getEntityManager();
            $em->flush();
            return $coche;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }
}