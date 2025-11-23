<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ProductController extends AbstractController
{
    public function __construct(
        private HttpClientInterface $httpClient
    ) {}

    #[Route('/product/{id}', name: 'app_product_show')]
    public function show(int $id): Response
    {
        $response = $this->httpClient->request('GET', "http://nginx/api/products/{$id}");
        $product = $response->toArray();

        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }
}