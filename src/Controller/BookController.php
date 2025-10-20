<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use App\Service\MessageGenerator;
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

            $nb = $newBook->getAuthor()->getNbBooks();

            $newBook->getAuthor()->setNbBooks($nb + 1);
            $em->persist($newBook);
            $em->flush();
            return $this->redirectToRoute('listbooks');
        }

        return $this->render('book/addBook.html.twig', ['f' => $form]);
    }



    #[Route('/listbooks', name: "listbooks")]
    public function listBooks(BookRepository $repo, MessageGenerator $msg)
    {

        $message =  $msg->getHappyMessage();


        return $this->render('book/list.html.twig', ['list' => $repo->findAll(), 'msg' => $message]);
    }

    #[Route('/authorBooks', name: "authorBooks")]
    public function authorBooks(BookRepository $repo, Request $req)
    {



        $username = $req->get('author');

        return $this->render('book/list.html.twig', ['list' => $repo->bookByAuthor($username)]);
    }


    #[Route('/updateCat', name: "updateCat")]
    public function updateCat(BookRepository $repo, Request $req)
    {

        $old = $req->get('old');

        $new = $req->get('new');
        $repo->updateBook($old, $new);

        return $this->redirectToRoute('listbooks');
    }
}
