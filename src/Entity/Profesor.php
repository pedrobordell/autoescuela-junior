<?php

namespace App\Entity;

use App\Repository\ProfesorRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: ProfesorRepository::class)]
#[ORM\Table(name: 'profesores')]
class Profesor {

    #[ORM\Id]
    #[ORM\Column(name:'id_profesor', type:'integer')]
    #[ORM\GeneratedValue]
    private $idProfesor;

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

    #[ORM\Column(name:'password', type:'string', length:255)]
    private $password;

    #[ORM\OneToMany(targetEntity: Practica::class, mappedBy:'profesor')]
    private Collection $practicas;

    #[ORM\Column(name:'activo', type: 'boolean')]
    private $activo;

    public function __construct() {
        $this->practicas = new ArrayCollection();
    }
    
    // Getters
    public function getIdProfesor() { return $this->idProfesor; }
    public function getNombre() { return $this->nombre; }
    public function getPrimerApellido() { return $this->primerApellido; }
    public function getSegundoApellido() { return $this->segundoApellido; }
    public function getEmail() { return $this->email; }
    public function getTelefono() { return $this->telefono; }
    public function getPassword() { return $this->password; }
    public function getPracticas() { return $this->practicas; }
    public function isActivo() { return $this->activo; }
    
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
    public function setPassword($password) {
        $this->password = $password; 
        return $this;
    }
    public function setActivo($activo) {
        $this->activo = $activo; 
        return $this;
    }
}