<?php

namespace App\Entity;

use App\Repository\ResultadoExamenRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ResultadoExamenRepository::class)]
#[ORM\Table(name: 'resultados_examenes')]
class ResultadoExamen {

    #[ORM\Id]
    #[ORM\Column(name:'id_resultado', type:'integer')]
    #[ORM\GeneratedValue]
    private $idResultado;

    #[ORM\ManyToOne(targetEntity: Alumno::class)]
    #[ORM\JoinColumn(name:'id_alumno', referencedColumnName:'id_alumno', nullable: false)]
    private $alumno;

    #[ORM\Column(name:'fecha', type:'datetime')]
    private $fecha;

    #[ORM\Column(name:'aciertos', type:'integer')]
    private $aciertos;

    #[ORM\Column(name:'total', type:'integer')]
    private $total;

    #[ORM\Column(name:'nota', type:'float')]
    private $nota;

    // Getters
    public function getIdResultado() { return $this->idResultado; }
    public function getAlumno() { return $this->alumno; }
    public function getFecha() { return $this->fecha; }
    public function getAciertos() { return $this->aciertos; }
    public function getTotal() { return $this->total; }
    public function getNota() { return $this->nota; }

    // Setters
    public function setAlumno(Alumno $alumno) {
        $this->alumno = $alumno;
        return $this;
    }
    public function setFecha($fecha) {
        $this->fecha = $fecha;
        return $this;
    }
    public function setAciertos($aciertos) {
        $this->aciertos = $aciertos;
        return $this;
    }
    public function setTotal($total) {
        $this->total = $total;
        return $this;
    }
    public function setNota($nota) {
        $this->nota = $nota;
        return $this;
    }
}
