<?php

namespace App\Repository;

use App\Entity\Informe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class InformeRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Informe::class);
    }
    
    public function informeGetByPractica($practica) {
        return $this->findOneBy(['practica' => $practica]);
    }
    
    public function existeInforme($practica) {
        $informe = $this->findOneBy(['practica' => $practica]);
        return $informe !== null;
    }

    public function crearInforme($valoracion, $comentarios, $foto, $practica) {
        try {
            $informe = new Informe();
            $informe->setPractica($practica)
                    ->setValoracion($valoracion)
                    ->setComentarios($comentarios)
                    ->setFoto($foto);
            $em = $this->getEntityManager();
            $em->persist($informe);
            $em->flush();
            return $informe;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function informeEdit($valoracion, $comentarios, $foto, $practica) {
        try {
            $informe = $this->findOneBy(['practica' => $practica]);

            if ($informe === null) {
                return null;
            }

            $informe->setValoracion($valoracion)
                    ->setComentarios($comentarios)
                    ->setFoto($foto);
            $em = $this->getEntityManager();
            $em->flush();

            return $informe;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }
}