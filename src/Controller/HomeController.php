<?php

namespace App\Controller;

use Storyblok\Api\Domain\Value\Dto\Version;
use Storyblok\Api\Request\StoryRequest;
use Storyblok\Api\Response\StoryResponse;
use Storyblok\Api\SpacesApiInterface;
use Storyblok\Api\StoriesApi;
use Storyblok\Api\StoriesApiInterface;
use Storyblok\Api\StoryblokClientInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
#[Route('/home', name: 'homepage')]
public function __invoke(StoriesApiInterface $stories): Response
    {
        $res  = $stories->bySlug('home', new StoryRequest(version: Version::Draft));
        $page = $res->story;

        return $this->render('home.html.twig', [
            'page' => $page
        ]);
    }
}
