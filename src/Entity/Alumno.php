<?php

namespace App\Entity;

use App\Repository\AlumnoRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: AlumnoRepository::class)]
#[ORM\Table(name:'alumnos')]
class Alumno {

    #[ORM\Id]
    #[ORM\Column(name:'id_alumno', type:'integer')]
    #[ORM\GeneratedValue]
    private $idAlumno;
    
    #[ORM\Column(name:'nombre', type:'string', length:50)]
    private $nombre;

    #[ORM\Column(name:'primerApellido', type:'string', length:50)]
    private $primerApellido;

    #[ORM\Column(name:'segundoApellido', type:'string', length:50)]
    private $segundoApellido;

    #[ORM\Column(name:'email', type:'string', length:100, unique:true)]
    private $email;

    #[ORM\Column(name:'telefono', type:'string', length:15)]
    private $telefono;

    #[ORM\Column(name:'direccion', type:'string', length:255)]
    private $direccion;

    #[ORM\Column(name:'foto', type:'string', length:255)]
    private $foto;

    #[ORM\OneToMany(targetEntity: Tarjeta::class, mappedBy: 'alumno')]
    private Collection $tarjetas;

    #[ORM\Column(name:'password', type:'string', length:255)]
    private $password;

    #[ORM\OneToMany(targetEntity: Practica::class, mappedBy:'alumno')]
    private Collection $practicas;

    #[ORM\OneToMany(targetEntity: CompraBono::class, mappedBy:'alumno')]
    private Collection $comprasBonos;

    public function __construct() {
        $this->tarjetas = new ArrayCollection();
        $this->practicas = new ArrayCollection();
        $this->comprasBonos = new ArrayCollection();
    }
    
    // Getters
    public function getIdAlumno() { return $this->idAlumno; }
    public function getNombre() { return $this->nombre; }
    public function getPrimerApellido() { return $this->primerApellido; }
    public function getSegundoApellido() { return $this->segundoApellido; }
    public function getEmail() { return $this->email; }
    public function getTelefono() { return $this->telefono; }
    public function getDireccion() { return $this->direccion; }
    public function getFoto() { return $this->foto; }
    public function getTarjetas() { return $this->tarjetas; }
    public function getPassword() { return $this->password; }
    public function getPracticas() { return $this->practicas; }
    
    // Setters
    public function setNombre($nombre) { 
        $this->nombre = $nombre;
        return $this;
    }
    public function setPrimerApellido($primerApellido) { 
        $this->primerApellido = $primerApellido;
        return $this;
    }
    public function setSegundoApellido($segundoApellido) { 
        $this->segundoApellido = $segundoApellido;
        return $this;
    }
    public function setEmail($email) { 
        $this->email = $email;
        return $this;
    }
    public function setTelefono($telefono) { 
        $this->telefono = $telefono;
        return $this;
    }
    public function setDireccion($direccion) { 
        $this->direccion = $direccion;
        return $this;
    }
    public function setFoto($foto) { 
        $this->foto = $foto;
        return $this;
    }
    public function setPassword($password) { 
        $this->password = $password;
        return $this;
    }
}