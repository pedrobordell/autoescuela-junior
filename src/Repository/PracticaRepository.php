<?php 
    
namespace App\Repository;

use App\Entity\Practica;
use App\Entity\Alumno;
use App\Entity\Profesor;
use App\Entity\Coche;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PracticaRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Practica::class);
    }

    public function addPractica($alumno, $dia, $hora) {
        try {
            $practica = new Practica();
            $practica->setAlumno($alumno)
                        ->setDia($dia)
                        ->setHora($hora);
            
            $em = $this->getEntityManager();
            $em->persist($practica);
            $em->flush();
            return $practica;   
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function practicaGet($alumno, $dia, $hora) {
        return $this->createQueryBuilder('p')
                    ->where('p.alumno = :alumno')
                    ->andWhere('p.dia = :dia')
                    ->andWhere('p.hora = :hora')
                    ->setParameter('alumno', $alumno)
                    ->setParameter('dia', $dia->format('Y-m-d'))
                    ->setParameter('hora', $hora->format('H:i'))
                    ->getQuery()
                    ->getOneOrNullResult();
    }

    function practicaGetProfesor($profesor, $dia, $hora) {
        return $this->createQueryBuilder('p')
                    ->where('p.profesor = :profesor')
                    ->andWhere('p.dia = :dia')
                    ->andWhere('p.hora = :hora')
                    ->setParameter('profesor', $profesor)
                    ->setParameter('dia', $dia->format('Y-m-d'))
                    ->setParameter('hora', $hora->format('H:i'))
                    ->getQuery()
                    ->getOneOrNullResult();
    }

    function practicaGetCoche($coche, $dia, $hora) {
        return $this->createQueryBuilder('p')
                    ->where('p.coche = :coche')
                    ->andWhere('p.dia = :dia')
                    ->andWhere('p.hora = :hora')
                    ->setParameter('coche', $coche)
                    ->setParameter('dia', $dia->format('Y-m-d'))
                    ->setParameter('hora', $hora->format('H:i'))
                    ->getQuery()
                    ->getOneOrNullResult();
    }

    public function practicaGetById($id) {
        return $this->find($id);
    }
    
    public function getPracticas($lunes, $domingo) {
        return $this->createQueryBuilder('p')
                    ->where('p.dia BETWEEN :lunes AND :domingo')
                    ->setParameter('lunes', $lunes)
                    ->setParameter('domingo', $domingo)
                    ->orderBy('p.dia', 'ASC')
                    ->addOrderBy('p.hora', 'ASC')
                    ->getQuery()
                    ->getResult();
    }

    public function getPracticasAlumno($id_alumno, $lunes, $domingo) {
        return $this->createQueryBuilder('p')
                    ->where('p.alumno = :id_alumno')
                    ->andWhere('p.dia BETWEEN :lunes AND :domingo')
                    ->setParameter('id_alumno', $id_alumno)
                    ->setParameter('lunes', $lunes)
                    ->setParameter('domingo', $domingo)
                    ->orderBy('p.dia', 'ASC')
                    ->addOrderBy('p.hora', 'ASC')
                    ->getQuery()
                    ->getResult();
    }                

    public function getPracticasProfesor($id_profesor, $lunes, $domingo) {
        return $this->createQueryBuilder('p')
                    ->where('p.profesor = :id_profesor')
                    ->andWhere('p.dia BETWEEN :lunes AND :domingo')
                    ->setParameter('id_profesor', $id_profesor)
                    ->setParameter('lunes', $lunes)
                    ->setParameter('domingo', $domingo)
                    ->orderBy('p.dia', 'ASC')
                    ->addOrderBy('p.hora', 'ASC')
                    ->getQuery()
                    ->getResult();
    }                
    
    public function getPracticasCoche($id_coche, $lunes, $domingo) {
        return $this->createQueryBuilder('p')
                    ->where('p.coche = :id_coche')
                    ->andWhere('p.dia BETWEEN :lunes AND :domingo')
                    ->setParameter('id_coche', $id_coche)
                    ->setParameter('lunes', $lunes)
                    ->setParameter('domingo', $domingo)
                    ->orderBy('p.dia', 'ASC')
                    ->addOrderBy('p.hora', 'ASC')
                    ->getQuery()
                    ->getResult();
    }

    public function hayHuecoAlumno($alumno, $dia, $hora) {
        $practica = $this->practicaGet($alumno, $dia, $hora);
        return $practica === null;  // true->hay hueco, false->no hay hueco
    }

    public function hayHuecoAlumnoExcluyendo($alumno, $dia, $hora, $idPractica) {
        $practica = $this->createQueryBuilder('p')
                    ->where('p.alumno = :alumno')
                    ->andWhere('p.dia = :dia')
                    ->andWhere('p.hora = :hora')
                    ->andWhere('p.idPractica != :id')
                    ->setParameter('alumno', $alumno)
                    ->setParameter('dia', $dia->format('Y-m-d'))
                    ->setParameter('hora', $hora->format('H:i'))
                    ->setParameter('id', $idPractica)
                    ->getQuery()
                    ->getOneOrNullResult();
        return $practica === null;
    }

    public function hayHuecoProfesor($profesor, $dia, $hora) {
        $practica = $this->practicaGetProfesor($profesor, $dia, $hora);
        return $practica === null;
    }

    public function hayHuecoCoche($coche, $dia, $hora) {
        $practica = $this->practicaGetCoche($coche, $dia, $hora);
        return $practica === null;
    }

    public function practicaEdit($practica, $dia, $hora) {
        try {
            $practica->setDia($dia)
                     ->setHora($hora);

            $em = $this->getEntityManager();
            $em->flush();
            return $practica;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function practicasNoAsignadas() {
        return $this->createQueryBuilder('p')
                    ->where('p.profesor IS NULL')
                    ->getQuery()
                    ->getResult();
    }

    public function setProfesor($id_practica, $id_profesor) {
        try {
            $practica = $this->find($id_practica);

            if ($practica === null) {
                return null;
            }

            $profesor = $this->getEntityManager()
                             ->getRepository(Profesor::class)
                             ->find($id_profesor);

            if ($profesor === null) {
                return null;
            }

            $practica->setProfesor($profesor);
            $em = $this->getEntityManager();
            $em->flush();

            return $practica;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function setCoche($id_practica, $matricula) {
        try {
            $practica = $this->find($id_practica);            
            if ($practica === null) {
                return null;
            }

            $coche = $this->getEntityManager()
                          ->getRepository(Coche::class)
                          ->getCocheByMatricula($matricula);
            if ($coche === null) {
                return null;
            }

            $practica->setCoche($coche);
            $em = $this->getEntityManager();
            $em->flush();

            return $practica;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function contarPracticasCoche($coche) {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.idPractica)')
            ->where('p.coche = :coche')
            ->setParameter('coche', $coche)
            ->getQuery()
            ->getSingleScalarResult();
    }
}