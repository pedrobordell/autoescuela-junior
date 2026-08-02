<?php

namespace App\Entity;

use App\Repository\PreguntaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PreguntaRepository::class)]
#[ORM\Table(name: 'preguntas')]
class Pregunta {

    #[ORM\Id]
    #[ORM\Column(name:'id_pregunta', type:'integer')]
    #[ORM\GeneratedValue]
    private $idPregunta;

    #[ORM\Column(name:'enunciado', type:'text')]
    private $enunciado;

    #[ORM\Column(name:'opcion_a', type:'string', length:255)]
    private $opcionA;

    #[ORM\Column(name:'opcion_b', type:'string', length:255)]
    private $opcionB;

    #[ORM\Column(name:'opcion_c', type:'string', length:255)]
    private $opcionC;

    #[ORM\Column(name:'opcion_d', type:'string', length:255)]
    private $opcionD;

    #[ORM\Column(name:'respuesta_correcta', type:'string', length:1)]
    private $respuestaCorrecta;

    // Getters
    public function getIdPregunta() { return $this->idPregunta; }
    public function getEnunciado() { return $this->enunciado; }
    public function getOpcionA() { return $this->opcionA; }
    public function getOpcionB() { return $this->opcionB; }
    public function getOpcionC() { return $this->opcionC; }
    public function getOpcionD() { return $this->opcionD; }
    public function getRespuestaCorrecta() { return $this->respuestaCorrecta; }

    // Setters
    public function setEnunciado($enunciado) {
        $this->enunciado = $enunciado;
        return $this;
    }
    public function setOpcionA($opcionA) {
        $this->opcionA = $opcionA;
        return $this;
    }
    public function setOpcionB($opcionB) {
        $this->opcionB = $opcionB;
        return $this;
    }
    public function setOpcionC($opcionC) {
        $this->opcionC = $opcionC;
        return $this;
    }
    public function setOpcionD($opcionD) {
        $this->opcionD = $opcionD;
        return $this;
    }
    public function setRespuestaCorrecta($respuestaCorrecta) {
        $this->respuestaCorrecta = $respuestaCorrecta;
        return $this;
    }
}
