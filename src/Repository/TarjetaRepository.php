<?php

namespace App\Repository;

use App\Entity\Tarjeta;
use App\Service\Crypto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TarjetaRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Tarjeta::class);
    }

    public function tarjetaGetById($id) {
        return $this->find($id);
    }

    public function addTarjeta(
        $alumno, $numeroTarjeta, $caducidad, $cvv, $saldo
    ) {
        try {
            $tarjeta = new Tarjeta();
            $tarjeta->setAlumno($alumno)
                    ->setNumeroTarjeta(Crypto::encriptar($numeroTarjeta))
                    ->setCaducidad(Crypto::encriptar($caducidad))
                    ->setCvv(Crypto::encriptar($cvv))
                    ->setSaldo($saldo)
                    ->setActiva(true);
            $em = $this->getEntityManager();
            $em->persist($tarjeta);
            $em->flush();
            return $tarjeta;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    // Busca la tarjeta solo si pertenece al alumno indicado, para que nadie pueda
    // operar sobre las tarjetas de otro enviando un id cualquiera en el formulario.
    public function tarjetaGetDelAlumno($id, $alumno) {
        return $this->findOneBy(['idTarjeta' => $id, 'alumno' => $alumno]);
    }

    public function recargarTarjeta($saldo, $id, $alumno) {
        try {
            $tarjeta = $this->tarjetaGetDelAlumno($id, $alumno);

            if ($tarjeta === null) {
                return null;
            }

            $tarjeta->setSaldo($tarjeta->getSaldo() + $saldo);

            $em = $this->getEntityManager();
            $em->flush();
            return $tarjeta;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function getTarjetasActivas($alumno) {
        return $this->findBy([
            'alumno' => $alumno,
            'activa' => true
        ]);
    }

    public function darBajaTarjeta($id, $alumno) {
        try {
            $tarjeta = $this->tarjetaGetDelAlumno($id, $alumno);

            if ($tarjeta === null) {
                return null;
            }

            $tarjeta->setActiva(false);

            $em = $this->getEntityManager();
            $em->flush();
            return $tarjeta;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }
}