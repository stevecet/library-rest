<?php

namespace App\Controller;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
//cqrs + ddd
final class AuthorController extends AbstractController
{
    #[Route("/api/author/{id}", 'get_an_author', methods: ['GET'])]
    public function getAuthor(int $id, AuthorRepository $authorRepository): JsonResponse
    {
        $author = $authorRepository->find($id);
        if ($author) {
            return $this->json(
                $author,
                200,
                [],
                ['groups' => ["getBooks"]]
            );
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
    #[Route("/api/author", "get_all_authors", methods: ['GET'])]
    public function getAllAuthors(AuthorRepository $authorRepository): JsonResponse
    {
        $authorList = $authorRepository->findAll();
        return $this->json(
            $authorList,
            200,
            [],
            ['groups' => ['getBooks']]
        );
    }
    #[Route("/api/author", name: "create_author", methods: ['POST'])]
    public function createAuthor(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return $this->json(['message' => 'invalid payload'], 400);
        }
        $author = new Author();
        $author->setFirstName($data['firstName']);
        $author->setLastName($data['lastName']);
        $em->persist($author);
        $em->flush();
        return $this->json(
            [$author, 'message' => 'user updated successfully'],
            201,
            [],
            ['groups' => ["getBooks"]]
        );
    }
    #[Route("/api/author/{id}", "update_author", methods: ['PUT'])]
    public function updateAuthor(Request $request, EntityManagerInterface $em, AuthorRepository $authorRepository, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['message' => 'Please provide valid data'], Response::HTTP_BAD_REQUEST);
        }
        $author = $authorRepository->find($id);
        if ($author) {
            $author->setFirstName($data['firstName']);
            $author->setLastName($data['lastName']);
            $em->persist($author);
            $em->flush();
            return $this->json(
                [$author, 'message' => 'user updated successfully'],
                201,
                [],
                ['groups' => ["getBooks"]]
            );
        }
        return new JsonResponse($author, Response::HTTP_NOT_FOUND);
    }

    #[Route("/api/author/{id}", "delete_author", methods: ['DELETE'])]
    public function deleteAuthor(Author $author, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($author);
        $em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
