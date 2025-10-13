<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{



    #[Route('/addBook', name: "addBook")]
    public function addBook(ManagerRegistry $manager, Request $request)
    {
        $em = $manager->getManager();
        $newBook = new Book();
        $form = $this->createForm(BookType::class, $newBook);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $em->persist($newBook);
            $em->flush();
            return $this->redirectToRoute('display');
        }

        return $this->render('book/addBook.html.twig', ['f' => $form]);
    }



    #[Route('/listbooks', name: "listbooks")]
    public function listBooks(BookRepository $repo)
    {

        return $this->render('book/list.html.twig', ['list' => $repo->findBookByCategory()]);
    }
}
