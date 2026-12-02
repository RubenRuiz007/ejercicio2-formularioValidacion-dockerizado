<?php

namespace App\Controller;

use App\Form\ContactoType;
use App\Dto\Contacto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ContactoController extends AbstractController
{
    #[Route('/contacto', name: 'app_contacto')]
    public function index(Request $request): Response
    {
        // 1. Creamos un objeto vacío y el formulario
        $contacto = new Contacto();
        $form = $this->createForm(ContactoType::class, $contacto);

        // 2. Le pasamos al formulario los datos que ha enviado el usuario
        $form->handleRequest($request);

        // 3. Si se ha enviado y cumple todas las validaciones...
        if ($form->isSubmitted() && $form->isValid()) {
            // ...guardamos un mensaje flash de éxito
            $this->addFlash('success', 'Mensaje enviado correctamente');

            // ...y redirigimos a la misma página (patrón Post-Redirect-Get)
            return $this->redirectToRoute('app_contacto');
        }

        // 4. Si no se ha enviado o tiene errores, mostramos el formulario
        return $this->render('contacto/index.html.twig', [
            'formulario' => $form->createView(),
        ]);
    }
}
