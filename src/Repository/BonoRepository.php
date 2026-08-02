<?php

namespace App\Repository;

use App\Entity\Bono;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class BonoRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Bono::class);
    }

    public function bonoGetById($id) {
        return $this->find($id);
    }
}