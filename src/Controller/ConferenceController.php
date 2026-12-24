<?php

namespace App\Controller;

use App\Entity\Conference;
use App\Repository\CommentRepository;
use App\Repository\ConferenceRepository;
// use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;

final class ConferenceController extends AbstractController
{
    #[Route('/', name: 'homepage')]
    public function index(ConferenceRepository $conferenceRepository): Response
    // public function index(Environment $twig, ConferenceRepository $conferenceRepository): Response
    {
        return $this->render('conference/index.html.twig', [
            'conferences' => $conferenceRepository->findAll(),
        ]);

        // return new Response($twig->render('conference/index.html.twig', [
        //     'conferences' => $conferenceRepository->findAll(),
        // ]));

        // return new Response(<<<EOF
        //     <html>
        //         <body>
        //             <img src="/images/under-construction.gif" />
        //         </body>
        //     </html>
        //     EOF
        // );
    }

    // public function show(Environment $twig, #[MapEntity] Conference $conference, CommentRepository $commentRepository, #[MapQueryParameter(options: ['min_range' => 0])] int $offset = 0): Response
    // #[Route('/conference/{id}', name: 'conference')]
    // public function show(#[MapEntity] Conference $conference, CommentRepository $commentRepository, #[MapQueryParameter(options: ['min_range' => 0])] int $offset = 0): Response
    
    #[Route('/conference/{slug:conference}', name: 'conference')]
    public function show(Conference $conference, CommentRepository $commentRepository, #[MapQueryParameter(options: ['min_range' => 0])] int $offset = 0): Response
    {
        $paginator = $commentRepository->getCommentPaginator($conference, $offset);

        return $this->render('conference/show.html.twig', [
            'conference' => $conference,
            'comments' => $paginator,
            'previous' => $offset - CommentRepository::COMMENTS_PER_PAGE,
            'next' => min(count($paginator), $offset + CommentRepository::COMMENTS_PER_PAGE),
        ]);
        // return new Response($twig->render('conference/show.html.twig', [
        //     'conference' => $conference,
        //     'comments' => $paginator,
        //     'previous' => $offset - CommentRepository::COMMENTS_PER_PAGE,
        //     'next' => min(count($paginator), $offset + CommentRepository::COMMENTS_PER_PAGE),
        // ]));
    }
}
