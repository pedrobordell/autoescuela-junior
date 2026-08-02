<?php

namespace App\Entity;

use App\Repository\PracticaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PracticaRepository::class)]
#[ORM\Table(name: 'practicas')]
class Practica {

    #[ORM\Id]
    #[ORM\Column(name:'id_practica', type:'integer')]
    #[ORM\GeneratedValue]
    private $idPractica;

    #[ORM\ManyToOne(targetEntity: Alumno::class, inversedBy:'practicas')]
    #[ORM\JoinColumn(name:'id_alumno', referencedColumnName:'id_alumno')]
    private $alumno;

    #[ORM\ManyToOne(targetEntity: Profesor::class, inversedBy:'practicas')]
    #[ORM\JoinColumn(name:'id_profesor', referencedColumnName:'id_profesor')]
    private $profesor;

    #[ORM\Column(name:'dia', type:'date')]
    private $dia;

    #[ORM\Column(name:'hora', type:'time')]
    private $hora;

    #[ORM\ManyToOne(targetEntity: Coche::class, inversedBy: 'practicas')]
    #[ORM\JoinColumn(name:'id_coche', referencedColumnName: 'id_coche')]
    private $coche;

    #[ORM\OneToOne(targetEntity:Informe::class, mappedBy:'practica')]
    private $informe;

    // Getters
    public function getIdPractica() { return $this->idPractica; }
    public function getAlumno() { return $this->alumno; }
    public function getProfesor() { return $this->profesor; }
    public function getDia() { return $this->dia; }
    public function getHora() { return $this->hora; }
    public function getCoche() { return $this->coche; }
    public function getInforme() { return $this->informe; }

    // Setters
    public function setAlumno(Alumno $alumno) { 
        $this->alumno = $alumno; 
        return $this;
    }
    public function setProfesor(?Profesor $profesor) { 
        $this->profesor = $profesor; 
        return $this;
    }
    public function setDia($dia) { 
        $this->dia = $dia; 
        return $this;
    }
    public function setHora($hora) { 
        $this->hora = $hora; 
        return $this;
    }
    public function setCoche(?Coche $coche) { 
        $this->coche = $coche; 
        return $this;
    }
}