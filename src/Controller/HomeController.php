<?php

namespace App\Controller;

use App\Repository\DeckRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(DeckRepository $deckRepository): Response
    {
        $user = $this->getUser();
        return $this->render('home/index.html.twig', [
            'connexion' => $user,
            'decks' => $deckRepository->findBy(['published' => true], ['id' => 'ASC']),
        ]);
    }
}
