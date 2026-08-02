<?php

namespace App\Entity;

use App\Repository\TarjetaRepository;
use App\Service\Crypto;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TarjetaRepository::class)]
#[ORM\Table(name:'tarjetas')]
class Tarjeta {

    #[ORM\Id]
    #[ORM\Column(name:'id_tarjeta', type:'integer')]
    #[ORM\GeneratedValue]
    private $idTarjeta;

    #[ORM\ManyToOne(targetEntity: Alumno::class, inversedBy: 'tarjetas')]
    #[ORM\JoinColumn(name:'id_alumno', referencedColumnName:'id_alumno', nullable:false)]
    private $alumno;

    #[ORM\Column(name:'numero_tarjeta', type:'string', length:255)]
    private $numeroTarjeta;

    #[ORM\Column(name:'caducidad', type:'string', length:255)]
    private $caducidad;

    #[ORM\Column(name:'cvv', type:'string', length:255)]
    private $cvv;
    
    #[ORM\Column(name:'saldo', type: 'decimal', precision: 10, scale: 2)]
    private $saldo;

    #[ORM\Column(name:'activa', type: 'boolean')]
    private $activa;

    // Getters
    public function getIdTarjeta() { return $this->idTarjeta; }
    public function getAlumno() { return $this->alumno; }
    public function getNumeroTarjeta() { return $this->numeroTarjeta; }
    public function getCaducidad() { return $this->caducidad; }
    public function getCvv() { return $this->cvv; }
    public function getSaldo() { return $this->saldo; }
    public function isActiva() { return $this->activa; }
    
    public function getUltimosCuatro(): string {
        $numero = Crypto::desencriptar($this->getNumeroTarjeta());
        return $numero === null ? '????' : substr($numero, -4);
    }

    // Setters
    public function setAlumno(Alumno $alumno) {
        $this->alumno = $alumno;
        return $this;
    }
    public function setNumeroTarjeta($numeroTarjeta) {
        $this->numeroTarjeta = $numeroTarjeta;
        return $this;
    }
    public function setCaducidad($caducidad) {
        $this->caducidad = $caducidad;
        return $this;
    }
    public function setCvv($cvv) {
        $this->cvv = $cvv;
        return $this;
    }
    public function setSaldo($saldo) {
        $this->saldo = $saldo;
        return $this;
    }
    public function setActiva($activa) {
        $this->activa = $activa;
        return $this;
    }
}
