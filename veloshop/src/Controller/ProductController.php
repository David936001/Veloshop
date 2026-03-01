<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/', name: 'products')]
    public function index(EntityManagerInterface $em): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$this->getUser()) {
            // Si pas connecté, rediriger vers la page de connexion
            return $this->redirectToRoute('app_login');
        }
        
        // Si connecté, afficher les produits
        $products = $em->getRepository(Product::class)->findAll();
        return $this->render('product/index.html.twig', [
            'products' => $products
        ]);
    }

    #[Route('/product/{id}', name: 'product_detail')]
    public function show(Product $product): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }
        
        return $this->render('product/index1.html.twig', [
            'product' => $product
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add')]
    public function addToCart(Product $product, RequestStack $requestStack): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }
        
        $session = $requestStack->getSession();
        $cart = $session->get('cart', []);
        
        // Éviter les doublons
        if (!in_array($product->getId(), $cart)) {
            $cart[] = $product->getId();
            $this->addFlash('success', 'Produit ajouté au panier');
        } else {
            $this->addFlash('info', 'Ce produit est déjà dans votre panier');
        }
        
        $session->set('cart', $cart);
        
        return $this->redirectToRoute('products');
    }

    #[Route('/cart', name: 'cart')]
    public function cart(RequestStack $requestStack, EntityManagerInterface $em): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }
        
        $session = $requestStack->getSession();
        $cart = $session->get('cart', []);
        
        $products = [];
        foreach ($cart as $id) {
            $product = $em->getRepository(Product::class)->find($id);
            if ($product) {
                $products[] = $product;
            }
        }
        
        return $this->render('product/cart.html.twig', [
            'products' => $products
        ]);
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function removeFromCart($id, RequestStack $requestStack): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }
        
        $session = $requestStack->getSession();
        $cart = $session->get('cart', []);
        
        $key = array_search($id, $cart);
        if ($key !== false) {
            unset($cart[$key]);
            // Réindexer le tableau
            $cart = array_values($cart);
            $this->addFlash('success', 'Produit retiré du panier');
        }
        
        $session->set('cart', $cart);
        
        return $this->redirectToRoute('cart');
    }

    #[Route('/cart/clear', name: 'cart_clear')]
    public function clearCart(RequestStack $requestStack): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }
        
        $session = $requestStack->getSession();
        $session->remove('cart');
        
        $this->addFlash('success', 'Panier vidé avec succès');
        
        return $this->redirectToRoute('cart');
    }
}