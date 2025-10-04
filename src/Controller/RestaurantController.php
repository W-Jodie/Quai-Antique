<?php

namespace App\Controller;

use App\Entity\Restaurant;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
#[Route('api/restaurant', name: 'app_api_restaurant_')]
class RestaurantController extends AbstractController
{
    public function __construct(private EntityManagerInterface $manager, private RestaurantRepository $repository)
    {
    }
    #[Route(name: 'new', methods: 'POST')]
    public function new(): Response
    {
        $restaurant = new Restaurant();
        $restaurant->setName(name: 'Quai Antique');
        $restaurant->setDescription(description: 'Cette qualité et ce goût par le chef Aranud MICHANT.');
        $restaurant->setCreatedAt(new \DateTimeImmutable());

        $this->manager->persist($restaurant);
        $this->manager->flush();
        //a stocker en base de données

        return $this->json(
            ['message' => "Restaurant resource created with {$restaurant->getId()} id"],
            Response::HTTP_CREATED
        );

    }

    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): Response
    {
        $restaurant = $this->repository->findOneBy(['id' => $id]);
        //chercher restaurant ID= 1
        if (!$restaurant) {
            throw new \Exeption('No restaurant found for {$id} id');
        }
       return $this->json (
        ['message' => 'A Restaurant was found : {$restaurant->getName()] for {$restaurant->getId()} id']
    );
    }

    #[Route('/{id}', name: 'edit', methods: 'PUT')]
    public function edit(int $id): Response
    {
        $restaurant = $this->repository->findOneBy(['id' => $id]);

         if (!$restaurant) {
            throw new \Exeption('No restaurant found for {$id} id');
        }
        
        $restaurant->setName;('Restaurant name uptated');

        $this->manager->flush();

        return $this->redirectToRoute('app_api_restaurant_show', ['id' => $restaurant->getId()];
    }
    
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id): Response
    {
        $restaurant = $this->repository->findOneBy(['id' => $id]);

        if (!$restaurant) {
            throw new \Exeption('No restaurant found for {$id} id');
        }

        $this->manager->remove($restaurant);
        $this->manager->flush();
        return $this->json (['message' => 'Restaurant resource deleted' ]);
;
    }
}