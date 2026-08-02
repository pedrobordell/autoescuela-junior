<?php

namespace App\Repository;

use App\Entity\Pregunta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PreguntaRepository extends ServiceEntityRepository {

    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, Pregunta::class);
    }

    public function preguntaGetById($id) {
        return $this->find($id);
    }

    public function preguntasGetAll() {
        return $this->findAll();
    }

    public function preguntasAleatorias(int $n): array {
        $preguntas = $this->findAll();
        shuffle($preguntas);
        return array_slice($preguntas, 0, $n);
    }
}
