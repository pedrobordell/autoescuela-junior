<?php 
    
namespace App\Repository;

use App\Entity\Dueno;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class DuenoRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Dueno::class);
    }

    public function duenoGet($email) {
        return $this->findOneBy(['email' => $email]);
    }

    public function duenoGetById($id) {
        return $this->find($id);
    }

    public function duenoValidate($email, $password) {
        $dueno = $this->findOneBy(['email' => $email]);

        if ($dueno && password_verify($password, $dueno->getPassword())) {
            return $dueno;
        }
        return null;
    }

    public function duenoEdit(
        $nombre, $primerApellido, $segundoApellido, $email,
        $telefono, $password, $id
    ) {
        try {
            $dueno = $this->find($id);

            if ($dueno === null) {
                return null;
            }

            $dueno->setNombre($nombre)
                  ->setPrimerApellido($primerApellido)
                  ->setSegundoApellido($segundoApellido)
                  ->setEmail($email)
                  ->setTelefono($telefono);

            if (!empty($password)) {
                $dueno->setPassword(password_hash($password, PASSWORD_DEFAULT));
            }

            $em = $this->getEntityManager();
            $em->flush();
            return $dueno;
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }
}