<?php 

namespace App\Repository;

use App\Entity\Profesor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProfesorRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Profesor::class);
    }

    public function profesorGet($email) {
        return $this->findOneBy(['email' => $email]);
    }

    public function profesorGetById($id) {
        return $this->find($id);
    }

    public function profesorValidate($email, $password) {
        $profesor = $this->findOneBy(['email' => $email]);

        if ($profesor && password_verify($password, $profesor->getPassword())) {
            return $profesor;
        }
        return null;
    }
    
    public function profesoresGetAll() {
        return $this->findAll();
    }

    public function contarProfesores() {
        return $this->createQueryBuilder('p')
                    ->select('COUNT(p.idProfesor)')
                    ->getQuery()
                    ->getSingleScalarResult();
    }

    public function profesorAdd(
        $nombre, $primerApellido, $segundoApellido, $email, 
        $telefono, $password
    ) {
        try {
            $profesor = new Profesor();
            $profesor->setNombre($nombre)
                     ->setPrimerApellido($primerApellido)
                     ->setSegundoApellido($segundoApellido)
                     ->setEmail($email)
                     ->setTelefono($telefono)
                     ->setPassword(password_hash($password, PASSWORD_DEFAULT))
                     ->setActivo(true);
            
            $em = $this->getEntityManager();
            $em->persist($profesor);
            $em->flush();
            return $profesor;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function profesorEdit(
        $nombre, $primerApellido, $segundoApellido, $email, 
        $telefono, $password, $id
    ) {
        try {
            $profesor = $this->find($id);

            if ($profesor === null) {
                return null;
            }

            $profesor->setNombre($nombre)
                     ->setPrimerApellido($primerApellido)
                     ->setSegundoApellido($segundoApellido)
                     ->setEmail($email)
                     ->setTelefono($telefono);
                     
            if (!empty($password)) {
                $profesor->setPassword(password_hash($password, PASSWORD_DEFAULT));
            }
        
            $em = $this->getEntityManager();
            $em->flush();
            return $profesor;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function profesorDarBaja($id) {
        try {
            $profesor = $this->find($id);

            if($profesor === null) {
                return null;
            }

            $profesor->setActivo(false);
            $em = $this->getEntityManager();
            $em->flush();
            return $profesor;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function profesorDarAlta($id) {
        try {
            $profesor = $this->find($id);

            if($profesor === null) {
                return null;
            }

            $profesor->setActivo(true);
            $em = $this->getEntityManager();
            $em->flush();
            return $profesor;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function profesorGetNombre($id) {
        $profesor = $this->find($id);
        return ($profesor->getNombre() . " " . $profesor->getPrimerApellido());
    }

    public function profesoresGetAllConPracticas() {
        $result = $this->createQueryBuilder('p')
            ->select('p AS profesor', 'COUNT(pr.idPractica) AS totalPracticas')
            ->leftJoin('p.practicas', 'pr')
            ->groupBy('p.idProfesor')
            ->orderBy('p.primerApellido', 'ASC')
            ->getQuery()
            ->getResult();
    
        return $result;
    }
}