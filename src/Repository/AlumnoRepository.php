<?php 

namespace App\Repository;

use App\Entity\Alumno;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class AlumnoRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Alumno::class);
    }

    public function alumnoGet($email) {
        return $this->findOneBy(['email'=>$email]);
    }

    public function alumnoGetById($id) {
        return $this->find($id);
    }

    public function contarAlumnos() {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.idAlumno)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function alumnoValidate($email, $password) {
        $alumno = $this->findOneBy(['email'=>$email]);

        if ($alumno && password_verify($password, $alumno->getPassword())) {
            return $alumno;
        }
        return null;
    }

    public function alumnoGetNombre($id) {
        $alumno = $this->find($id);
        return ($alumno->getNombre() . " " . $alumno->getPrimerApellido() . " " . $alumno->getSegundoApellido());
    }
    
    function alumnosGetAll() {
        return $this->findAll();
    }

    function alumnoAdd(
        $nombre, $primerApellido, $segundoApellido, $email, 
        $telefono, $password
    ) {
        try {
            $alumno = new Alumno();
            $alumno->setNombre($nombre)
                   ->setPrimerApellido($primerApellido)
                   ->setSegundoApellido($segundoApellido)
                   ->setEmail($email)
                   ->setTelefono($telefono)
                   ->setDireccion('')
                   ->setFoto('')
                   ->setPassword(password_hash($password, PASSWORD_DEFAULT));
            
            $em = $this->getEntityManager();
            $em->persist($alumno);
            $em->flush();
            return $alumno;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }
    
    function alumnoEdit(
        $nombre, $primerApellido, $segundoApellido, $email, 
        $telefono, $direccion, $foto, $password, $id
    ) {
        try {
            $alumno = $this->find($id);

            if ($alumno === null) {
                return null;
            }

            $alumno->setNombre($nombre)
                   ->setPrimerApellido($primerApellido)
                   ->setSegundoApellido($segundoApellido)
                   ->setEmail($email)
                   ->setTelefono($telefono)
                   ->setDireccion($direccion)
                   ->setFoto($foto);
                   
            if (!empty($password)) {
                $alumno->setPassword(password_hash($password, PASSWORD_DEFAULT));
            }

            $em = $this->getEntityManager();
            $em->flush();
            return $alumno;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }
}
