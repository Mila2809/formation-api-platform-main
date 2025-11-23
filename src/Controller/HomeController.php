<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class HomeController extends AbstractController
{
    public function __construct(
        private HttpClientInterface $httpClient
    ) {}

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $response = $this->httpClient->request('GET', 'http://nginx/api/products');
        $productsData = $response->toArray();
        $products = $productsData['hydra:member'] ?? $productsData;

        $categoriesResponse = $this->httpClient->request('GET', 'http://nginx/api/categories');
        $categoriesData = $categoriesResponse->toArray();
        $categories = $categoriesData['hydra:member'] ?? $categoriesData;

        return $this->render('home/index.html.twig', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    #[Route('/category/{id}', name: 'app_category')]
    public function category(int $id): Response
    {
        $categoryResponse = $this->httpClient->request('GET', "http://nginx/api/categories/{$id}");
        $category = $categoryResponse->toArray();

        $productsResponse = $this->httpClient->request('GET', "http://nginx/api/products?category={$id}");
        $productsData = $productsResponse->toArray();
        $products = $productsData['hydra:member'] ?? $productsData;

        $categoriesResponse = $this->httpClient->request('GET', 'http://nginx/api/categories');
        $categoriesData = $categoriesResponse->toArray();
        $categories = $categoriesData['hydra:member'] ?? $categoriesData;

        return $this->render('home/index.html.twig', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $category,
        ]);
    }
}