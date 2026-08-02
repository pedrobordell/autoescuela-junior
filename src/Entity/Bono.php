<?php

namespace App\Entity;

use App\Repository\BonoRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: BonoRepository::class)]
#[ORM\Table(name:'bonos')]
class Bono {

    #[ORM\Id]
    #[ORM\Column(name:'id_bono', type:'integer')]
    #[ORM\GeneratedValue]
    private $idBono;

    #[ORM\Column(name:'nombre', type:'string', length:100)]
    private $nombre;

    #[ORM\Column(name:'num_practicas', type:'integer')]
    private $numPracticas;

    #[ORM\Column(name:'precio', type:'float')]
    private $precio;

    #[ORM\Column(name:'descripcion', type:'text')]
    private $descripcion;

    #[ORM\Column(name:'activo', type:'boolean')]
    private $activo;

    #[ORM\OneToMany(targetEntity: CompraBono::class, mappedBy: 'bono')]
    private Collection $comprasBonos;

    public function __construct() {
        $this->comprasBonos = new ArrayCollection();
    }

    // Getters
    public function getIdBono() { return $this->idBono; }
    public function getNombre() { return $this->nombre; }
    public function getNumPracticas() { return $this->numPracticas; }
    public function getPrecio() { return $this->precio; }
    public function getDescripcion() { return $this->descripcion; }
    public function getActivo() { return $this->activo; }
    public function getComprasBonos() { return $this->comprasBonos; }

    // Setters
    public function setNombre($nombre) {
        $this->nombre = $nombre;
        return $this;
    }
    public function setNumPracticas($numPracticas) {
        $this->numPracticas = $numPracticas;
        return $this;
    }
    public function setPrecio($precio) {
        $this->precio = $precio;
        return $this;
    }
    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;
        return $this;
    }
    public function setActivo($activo) {
        $this->activo = $activo;
        return $this;
    }
}