<?php

namespace App\Controller;

use App\Repository\AlumnoRepository;
use App\Repository\TarjetaRepository;
use App\Repository\BonoRepository;
use App\Repository\CompraBonoRepository;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BonosController extends AbstractController {

    public function __construct(
        private AlumnoRepository $alumnoRepository,
        private TarjetaRepository $tarjetaRepository,
        private BonoRepository $bonoRepository,
        private CompraBonoRepository $compraBonoRepository,
        private EntityManagerInterface $em
    ) {}

    #[Route('/alumno/comprar', name: 'alumno_comprar', methods: ['GET'])]
    public function comprar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        return $this->render('alumno/comprar.html.twig', [
            'bonosActivos' => $this->bonoRepository->findBy(['activo' => true]),
        ]);
    }

    #[Route('/alumno/agregar', name: 'alumno_agregar', methods: ['POST'])]
    public function agregar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);
        $bono = $this->bonoRepository->bonoGetById($request->request->get('idBono'));
        if (!$bono) {
            return $this->redirectToRoute('alumno_comprar', ['error'=>'comprar']);
        }

        $compraBono = $this->compraBonoRepository->addCompraBono($alumno, $bono);
        if (!$compraBono) {
            return $this->redirectToRoute('alumno_comprar', ['error'=>'comprar']);
        }

        return $this->redirectToRoute('alumno_carrito');
    }

    #[Route('/alumno/carrito', name: 'alumno_carrito', methods: ['GET'])]
    public function carrito(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $itemsCarrito = $this->compraBonoRepository->findBy([
            'alumno' => $alumno,
            'comprado' => false,
        ]);

        $total = 0;
        foreach ($itemsCarrito as $item) {
            $total += $item->getBono()->getPrecio();
        }

        return $this->render('alumno/carrito.html.twig', [
            'itemsCarrito' => $itemsCarrito,
            'total' => $total,
        ]);
    }

    #[Route('/alumno/eliminar', name: 'alumno_eliminar', methods: ['POST'])]
    public function eliminar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        // Solo se puede borrar un item que esté en el carrito propio y sin pagar.
        $compraBono = $this->compraBonoRepository->findOneBy([
            'idCompra' => $request->request->get('idCompra'),
            'alumno' => $alumno,
            'comprado' => false,
        ]);
        if (!$compraBono) {
            return $this->redirectToRoute('alumno_carrito', ['error'=>'noBono']);
        }

        if (!$this->compraBonoRepository->deleteCompraBono($compraBono)) {
            return $this->redirectToRoute('alumno_carrito', ['error'=>'borrarBono']);
        }

        return $this->redirectToRoute('alumno_carrito');
    }

    #[Route('/alumno/proceder', name: 'alumno_proceder', methods: ['GET'])]
    public function proceder(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $tarjetas = $this->tarjetaRepository->getTarjetasActivas($alumno);
        if (empty($tarjetas)) {
            return $this->redirectToRoute('alumno_carrito', ['error'=>'noTarjetas']);
        }

        $itemsCarrito = $this->compraBonoRepository->findBy([
            'alumno' => $alumno,
            'comprado' => false,
        ]);
        if (empty($itemsCarrito)) {
            return $this->redirectToRoute('alumno_carrito', ['error'=>'noCarrito']);
        }

        $total = 0;
        foreach ($itemsCarrito as $item) {
            $total += $item->getBono()->getPrecio();
        }

        return $this->render('alumno/pagos-proceder.html.twig', [
            'tarjetas' => $tarjetas,
            'itemsCarrito' => $itemsCarrito,
            'total' => $total,
        ]);
    }

    #[Route('/alumno/pagar', name: 'alumno_pagar', methods: ['POST'])]
    public function pagar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $tarjeta = $this->tarjetaRepository->find($request->request->get('id_tarjeta'));
        if (!$tarjeta || $tarjeta->getAlumno()->getIdAlumno() !== $idAlumno) {
            return $this->redirectToRoute('alumno_carrito', ['error'=>'noTarjetas']);
        }

        $itemsCarrito = $this->compraBonoRepository->findBy([
            'alumno' => $alumno,
            'comprado' => false,
        ]);
        if (empty($itemsCarrito)) {
            return $this->redirectToRoute('alumno_carrito', ['error'=>'noCarrito']);
        }

        $total = 0;
        foreach ($itemsCarrito as $item) {
            $total += $item->getBono()->getPrecio();
        }

        if ($tarjeta->getSaldo() < $total) {
            return $this->redirectToRoute('alumno_proceder', ['error'=>'saldo']);
        }

        try {
            $tarjeta->setSaldo($tarjeta->getSaldo() - $total);

            $hoy = new \DateTime();
            foreach ($itemsCarrito as $item) {
                $item->setComprado(true)
                     ->setFechaCompra($hoy);
            }

            $this->em->flush();

            return $this->redirectToRoute('alumno_dashboard');
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return $this->redirectToRoute('alumno_proceder', ['error'=>'excepcion']);
        }
    }
}
