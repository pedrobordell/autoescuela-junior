<?php

namespace App\Entity;

use App\Repository\CompraBonoRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: CompraBonoRepository::class)]
#[ORM\Table(name:'compras_bonos')]
class CompraBono {

    #[ORM\Id]
    #[ORM\Column(name:'id_compra', type:'integer')]
    #[ORM\GeneratedValue]
    private $idCompra;

    #[ORM\ManyToOne(targetEntity: Alumno::class, inversedBy: 'comprasBonos')]
    #[ORM\JoinColumn(name:'id_alumno', referencedColumnName:'id_alumno')]
    private $alumno;

    #[ORM\ManyToOne(targetEntity: Bono::class, inversedBy: 'comprasBonos')]
    #[ORM\JoinColumn(name:'id_bono', referencedColumnName: 'id_bono')]
    private $bono;

    #[ORM\Column(name:'fecha_compra', type:'datetime')]
    private $fechaCompra;

    #[ORM\Column(name:'practicas_restantes', type:'integer')]
    private $practicasRestantes;

    #[ORM\Column(name:'comprado', type:'boolean')]
    private $comprado;

    // Getters
    public function getIdCompra() { return $this->idCompra; }
    public function getAlumno() { return $this->alumno; }
    public function getBono() { return $this->bono; }
    public function getFechaCompra() { return $this->fechaCompra; }
    public function getPracticasRestantes() { return $this->practicasRestantes; }
    public function getComprado() { return $this->comprado; }

    // Setters
    public function setAlumno(Alumno $alumno) {
        $this->alumno = $alumno;
        return $this;
    }
    public function setBono(Bono $bono) {
        $this->bono = $bono;
        return $this;
    }
    public function setFechaCompra($fechaCompra) {
        $this->fechaCompra = $fechaCompra;
        return $this;
    }
    public function setPracticasRestantes($practicasRestantes) {
        $this->practicasRestantes = $practicasRestantes;
        return $this;
    }
    public function setComprado($comprado) {
        $this->comprado = $comprado;
        return $this;
    }
}