<?php

namespace App\Controller;

use App\Form\AddToCartType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
   #[Route('/product', name: 'product_show')]
public function index(Request $request): Response
{
    $form = $this->createForm(AddToCartType::class);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $this->addFlash('success', 'Produit ajouté au panier !');

        // 🔁 REDIRECTION OBLIGATOIRE
        return $this->redirectToRoute('product_show');
    }

    return $this->render('product/index.html.twig', [
        'form' => $form->createView(),
    ]);
}

}
