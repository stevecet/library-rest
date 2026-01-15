<?php

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    #[Route('/api/books', name: 'app_book', methods: ['GET'])]
    public function getBookList(BookRepository $bookRepository): JsonResponse
    {
        $bookList = $bookRepository->findAll();
        return $this->json(
            $bookList,
            200,
            [],
            ['groups' => ["getBooks"]]
        );
    }

    #[Route('/api/books/{id}', name: 'detailBook', methods: ['GET'])]
    public function getDetailBook(int $id, BookRepository $bookRepository): JsonResponse
    {

        $book = $bookRepository->find($id);
        if ($book) {
            return $this->json(
                $book,
                200,
                [],
                ['groups' => ["getBooks"]]
            );
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
    #[Route('/api/books/{id}', name: 'update_book', methods: ['PUT'])]
    public function updateBook(Request $request, int $id, BookRepository $bookRepository, EntityManagerInterface $entity): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json(['message'   => 'Invalid JSON'], 400);
        }

        $book = $bookRepository->find($id);

        if ($book) {
            $book->setTitle($data['title']);
            $book->setCoverText($data['coverText']);
            $entity->persist($book);
            $entity->flush();
            return $this->json($book, 201);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
    #[Route('/api/books', name: 'create_book', methods: ['POST'])]
    public function createBook(Request $request,  EntityManagerInterface $entity): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json(['message'   => 'Invalid JSON'], 400);
        }
        $book = new Book();
        $book->setTitle($data['title']);
        $book->setCoverText($data['coverText']);
        $entity->persist($book);
        $entity->flush();
        return $this->json($book, 201);
    }

    #[Route('/api/books/{id}', name: 'deleteBook', methods: ['DELETE'])]
    public function deleteBook(Book $book, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($book);
        $em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
