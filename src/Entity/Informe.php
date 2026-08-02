<?php

namespace App\Entity;

use App\Repository\InformeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InformeRepository::class)]
#[ORM\Table(name: 'informes')]
class Informe {

    #[ORM\Id]
    #[ORM\Column(name:'id_informe', type:'integer')]
    #[ORM\GeneratedValue]
    private $idInforme;

    #[ORM\OneToOne(targetEntity: Practica::class, inversedBy: 'informe')]
    #[ORM\JoinColumn(name:'id_practica', referencedColumnName:'id_practica', nullable: false)]
    private $practica;

    #[ORM\Column(name:'valoracion', type:'float')]
    private $valoracion;

    #[ORM\Column(name:'comentarios', type:'text')]
    private $comentarios;

    #[ORM\Column(name:'foto', type:'string', length:255)]
    private $foto;

    // Getters
    public function getIdInforme() { return $this->idInforme; }
    public function getPractica() { return $this->practica; }
    public function getValoracion() { return $this->valoracion; }
    public function getComentarios() { return $this->comentarios; }
    public function getFoto() { return $this->foto; }

    // Setters
    public function setPractica(Practica $practica) { 
        $this->practica = $practica; 
        return $this;
    }
    public function setValoracion($valoracion) { 
        $this->valoracion = $valoracion; 
        return $this;
    }
    public function setComentarios($comentarios) { 
        $this->comentarios = $comentarios; 
        return $this;
    }
    public function setFoto($foto) { 
        $this->foto = $foto; 
        return $this;
    }
}