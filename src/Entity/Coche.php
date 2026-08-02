<?php

namespace App\Entity;

use App\Repository\CocheRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: CocheRepository::class)]
#[ORM\Table(name:'coches')]
class Coche {

    #[ORM\Id]
    #[ORM\Column(name:'id_coche', type: 'integer')]
    #[ORM\GeneratedValue]
    private $idCoche;

    #[ORM\Column(name:'matricula', type: 'string', length:10, unique:true)]
    private $matricula;

    #[ORM\Column(name:'marca', type: 'string', length:50)]
    private $marca;

    #[ORM\Column(name:'modelo', type: 'string', length:50)]
    private $modelo;

    #[ORM\Column(name:'color', type: 'string', length:30)]
    private $color;

    #[ORM\Column(name:'foto', type: 'string', length:255)]
    private $foto;

    #[ORM\OneToMany(targetEntity: Practica::class, mappedBy:'coche')]
    private Collection $practicas;

    #[ORM\Column(name:'activo', type: 'boolean')]
    private $activo;

    public function __construct() {
        $this->practicas = new ArrayCollection();
    }

    // Getters
    public function getIdCoche() { return $this->idCoche; }
    public function getMatricula() { return $this->matricula; }
    public function getMarca() { return $this->marca; }
    public function getModelo() { return $this->modelo; }
    public function getColor() { return $this->color; }
    public function getFoto() { return $this->foto; }
    public function getPracticas() { return $this->practicas; }
    public function isActivo() { return $this->activo; }

    // Setters
    public function setMatricula($matricula) {
        $this->matricula = $matricula;
        return $this;
    }
    public function setMarca($marca) {
        $this->marca = $marca;
        return $this;
    }
    public function setModelo($modelo) {
        $this->modelo = $modelo;
        return $this;
    }
    public function setColor($color) {
        $this->color = $color;
        return $this;
    }
    public function setFoto($foto) {
        $this->foto = $foto;
        return $this;
    }
    public function setActivo($activo) {
        $this->activo = $activo;
        return $this;
    }
}