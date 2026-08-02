<?php

namespace App\Entity;

use App\Repository\DuenoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DuenoRepository::class)]
#[ORM\Table(name: 'duenos')]
class Dueno {

    #[ORM\Id]
    #[ORM\Column(name:'id_dueno', type:'integer')]
    #[ORM\GeneratedValue]
    private $idDueno;
    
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
    
    // Getters
    public function getIdDueno() { return $this->idDueno; }
    public function getNombre() { return $this->nombre; }
    public function getPrimerApellido() { return $this->primerApellido; }
    public function getSegundoApellido() { return $this->segundoApellido; }
    public function getEmail() { return $this->email; }
    public function getTelefono() { return $this->telefono; }
    public function getPassword() { return $this->password; }
    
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
}