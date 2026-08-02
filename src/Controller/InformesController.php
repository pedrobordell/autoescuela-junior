<?php

namespace App\Controller;

use App\Repository\PracticaRepository;
use App\Repository\InformeRepository;
use App\Service\Foto;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InformesController extends AbstractController {

    public function __construct(
        private InformeRepository $informeRepository,
        private PracticaRepository $practicaRepository
    ) {}

    // Un profesor solo puede crear o editar el informe de sus propias prácticas.
    private function esSuPractica($practica, $idProfesor): bool {
        $profesor = $practica->getProfesor();
        return $profesor !== null && $profesor->getIdProfesor() === $idProfesor;
    }


    #[Route('/profesor/informes/crear/{id}', name: 'crear_informe', methods: ['GET'])]
    public function crearForm(Request $request, int $id): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $practica = $this->practicaRepository->practicaGetById($id);
        if (!$practica || !$this->esSuPractica($practica, $idProfesor)) {
            return $this->redirectToRoute('practicas_pasadas');
        }

        if ($this->informeRepository->existeInforme($practica)) {
            return $this->redirectToRoute('editar_informe', ['id' => $id]);
        }

        return $this->render('profesor/crear-informe.html.twig', [
            'practica' => $practica,
        ]);
    }

    #[Route('/profesor/informes/crear', name: 'informe_crear', methods: ['POST'])]
    public function crear(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $idPractica = $request->request->get('id_practica');
        $practica = $this->practicaRepository->practicaGetById($idPractica);
        if (!$practica || !$this->esSuPractica($practica, $idProfesor)) {
            return $this->redirectToRoute('practicas_pasadas');
        }

        $rutaWeb = '';
        $foto = $request->files->get('fotoInforme');
        if ($foto) {
            $rutaWeb = Foto::guardar($foto, 'files', $this->getParameter('kernel.project_dir'));
            if ($rutaWeb === null) {
                return $this->redirectToRoute('crear_informe', ['id'=>$idPractica, 'error'=>'foto']);
            }
        }

        $informe = $this->informeRepository->crearInforme(
            $request->request->get('puntuacionInforme'),
            $request->request->get('comentariosInforme'),
            $rutaWeb,
            $practica
        );
        if (!$informe) {
            return $this->redirectToRoute('crear_informe', ['id'=>$idPractica, 'error'=>'crear']);
        }

        return $this->redirectToRoute('practicas_pasadas');
    }


    #[Route('/profesor/informes/editar/{id}', name: 'editar_informe', methods: ['GET'])]
    public function editarForm(Request $request, int $id): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $practica = $this->practicaRepository->practicaGetById($id);
        if (!$practica || !$this->esSuPractica($practica, $idProfesor)) {
            return $this->redirectToRoute('practicas_pasadas');
        }

        $informe = $this->informeRepository->informeGetByPractica($practica);
        if (!$informe) {
            return $this->redirectToRoute('crear_informe', ['id' => $id]);
        }

        return $this->render('profesor/editar-informe.html.twig', [
            'practica' => $practica,
            'informe' => $informe,
        ]);
    }

    #[Route('/profesor/informes/editar', name: 'informe_editar', methods: ['POST'])]
    public function editar(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $idPractica = $request->request->get('id_practica');
        $practica = $this->practicaRepository->practicaGetById($idPractica);
        if (!$practica || !$this->esSuPractica($practica, $idProfesor)) {
            return $this->redirectToRoute('practicas_pasadas');
        }

        $informe = $this->informeRepository->informeGetByPractica($practica);
        if (!$informe) {
            return $this->redirectToRoute('editar_informe', ['id'=>$idPractica, 'error'=>'informe']);
        }

        $foto = $request->files->get('fotoInforme');
        if (!$foto) {
            $rutaWeb = $informe->getFoto();
        } else {
            $rutaWeb = Foto::guardar($foto, 'files', $this->getParameter('kernel.project_dir'));
            if ($rutaWeb === null) {
                return $this->redirectToRoute('editar_informe', ['id'=>$idPractica, 'error'=>'foto']);
            }
        }

        $informe = $this->informeRepository->informeEdit(
            $request->request->get('puntuacionInforme'),
            $request->request->get('comentariosInforme'),
            $rutaWeb,
            $practica
        );
        if ($informe === null) {
            return $this->redirectToRoute('editar_informe', ['id'=>$idPractica, 'error'=>'edit']);
        }

        return $this->redirectToRoute('practicas_pasadas');
    }
}
