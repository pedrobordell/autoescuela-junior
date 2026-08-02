<?php

namespace App\Controller;

use App\Repository\CocheRepository;
use App\Repository\PracticaRepository;
use App\Service\Foto;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CochesController extends AbstractController {

    public function __construct(
        private CocheRepository $cocheRepository,
        private PracticaRepository $practicaRepository
    ) {}


    #[Route('/dueno/coches', name: 'dueno_coches', methods: ['GET'])]
    public function listado(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        return $this->render('dueno/coches-listado.html.twig', [
            'coches' => $this->cocheRepository->cochesGetAll(),
        ]);
    }


    #[Route('/dueno/coches/{id}', name: 'coche_ficha', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function ficha(Request $request, int $id): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $coche = $this->cocheRepository->cocheGetById($id);
        if (!$coche) {
            return $this->redirectToRoute('dueno_coches');
        }

        return $this->render('dueno/coche-ficha.html.twig', [
            'coche' => $coche,
            'totalPracticas' => $this->practicaRepository->contarPracticasCoche($coche),
        ]);
    }


    #[Route('/dueno/coches/registrar', name: 'coche_registrar_form', methods: ['GET'])]
    public function registrarForm(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        return $this->render('dueno/coche-registrar.html.twig');
    }

    #[Route('/dueno/coches/registrar', name: 'coche_registrar', methods: ['POST'])]
    public function registrar(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $foto = $request->files->get('foto');
        if (!$foto) {
            return $this->redirectToRoute('coche_registrar_form', ['error'=>'foto']);
        }

        $rutaWeb = Foto::guardar($foto, 'img', $this->getParameter('kernel.project_dir'));
        if ($rutaWeb === null) {
            return $this->redirectToRoute('coche_registrar_form', ['error'=>'foto']);
        }

        $coche = $this->cocheRepository->cocheAdd(
            $request->request->get('marca'),
            $request->request->get('modelo'),
            $request->request->get('matricula'),
            $request->request->get('color'),
            $rutaWeb
        );

        if (!$coche) {
            return $this->redirectToRoute('coche_registrar_form', ['error'=>'add']);
        }
        return $this->redirectToRoute('dueno_coches');
    }


    #[Route('/dueno/coches/editar/{id}', name: 'coche_editar_form', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function editarForm(Request $request, int $id): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $coche = $this->cocheRepository->cocheGetById($id);
        if (!$coche) {
            return $this->redirectToRoute('dueno_coches');
        }

        return $this->render('dueno/coche-editar.html.twig', [
            'coche' => $coche,
        ]);
    }

    #[Route('/dueno/coches/editar', name: 'coche_editar', methods: ['POST'])]
    public function editar(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $id = $request->request->get('id');
        $coche = $this->cocheRepository->cocheGetById($id);
        if (!$coche) {
            return $this->redirectToRoute('dueno_coches');
        }

        $rutaWeb = $coche->getFoto();
        $foto = $request->files->get('foto');
        if ($foto) {
            $rutaWeb = Foto::guardar($foto, 'img', $this->getParameter('kernel.project_dir'));
            if ($rutaWeb === null) {
                return $this->redirectToRoute('coche_editar_form', ['id'=>$id, 'error'=>'foto']);
            }
        }

        $coche = $this->cocheRepository->cocheEdit(
            $request->request->get('marca'),
            $request->request->get('modelo'),
            $request->request->get('matricula'),
            $request->request->get('color'),
            $rutaWeb,
            $id
        );

        if (!$coche) {
            return $this->redirectToRoute('coche_editar_form', ['id'=>$id, 'error'=>'edit']);
        }
        return $this->redirectToRoute('dueno_coches');
    }


    #[Route('/dueno/coches/{id}/daralta', name: 'coche_daralta', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function daralta(Request $request, int $id): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $coche = $this->cocheRepository->cocheDarAlta($id);
        if (!$coche) {
            return $this->redirectToRoute('dueno_coches', ['error'=>'daralta']);
        }

        return $this->redirectToRoute('dueno_coches');
    }

    #[Route('/dueno/coches/{id}/darbaja', name: 'coche_darbaja', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function darbaja(Request $request, int $id): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $coche = $this->cocheRepository->cocheDarBaja($id);
        if (!$coche) {
            return $this->redirectToRoute('dueno_coches', ['error'=>'darbaja']);
        }

        return $this->redirectToRoute('dueno_coches');
    }
}
