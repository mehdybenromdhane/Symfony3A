<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{


    public      $authors = array(
        array('id' => 1, 'picture' => '/images/images.webp', 'username' => 'Victor Hugo', 'email' =>
        'victor.hugo@gmail.com ', 'nb_books' => 2000),
        array('id' => 2, 'picture' => '/images/images.jpeg', 'username' => ' William Shakespeare', 'email' =>
        ' william.shakespeare@gmail.com', 'nb_books' => 200),
        array('id' => 3, 'picture' => '/images/hussein_2_article.webp', 'username' => 'Taha Hussein', 'email' =>
        'taha.hussein@gmail.com', 'nb_books' => 1000),

    );


    #[Route('/hi')]
    public function hello()
    {


        $test = "hello";


        return $this->render('hello.html.twig', ['test' => $test]);
    }











    #[Route('/show/{name}')]
    public function showAuthor($name)
    {


        return $this->render("author/show.html.twig", ["name" => $name]);
    }



    #[Route('/list')]
    public function listAuthors()
    {




        return $this->render('author/list.html.twig', ['list' => $this->authors]);
    }



    public function searchAuthor($ide)
    {

        foreach ($this->authors as $a) {

            if ($a['id'] == $ide) {

                return  $a;
            }
        }
        return null;
    }

    #[Route('/details/{ide}', name: "authorDetails")]
    public function authorDetails($ide, AuthorRepository $repo)
    {
        return $this->render("author/detailsFromDb.html.twig", ['id' => $ide, "author" => $repo->find($ide)]);
    }







    #[Route('/affiche', name: "display")]
    public function listAuthorsFromDB(AuthorRepository $repo)
    {



        return $this->render('author/listFromDb.html.twig', ['list' =>  $repo->findAll()]);
    }




    #[Route('/add', name: "addAuthor")]
    public function addAuthor(ManagerRegistry $manager, Request $request)
    {
        $em = $manager->getManager();
        $newAuthor = new Author();
        $form = $this->createForm(AuthorType::class, $newAuthor);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $em->persist($newAuthor);
            $em->flush();
            return $this->redirectToRoute('display');
        }

        return $this->render('author/add.html.twig', ['f' => $form]);
    }

    #[Route('/delete/{id}', name: "delete")]
    public function delete($id, ManagerRegistry $manager, AuthorRepository $repo)
    {
        $em = $manager->getManager();
        $author = $repo->find($id);
        $em->remove($author);
        $em->flush();
        return $this->redirectToRoute('display');
    }



    #[Route('/update/{idA}', name: "updateAuthor")]
    public function updateAuthor($idA, AuthorRepository $repo, ManagerRegistry $manager, Request $request)
    {
        $em = $manager->getManager();
        $newAuthor = $repo->find($idA);
        $form = $this->createForm(AuthorType::class, $newAuthor);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $em->persist($newAuthor);
            $em->flush();
            return $this->redirectToRoute('display');
        }

        return $this->render('author/add.html.twig', ['formAuthor' => $form]);
    }




    #[Route('/minMax', name: "searchByNumberOfBooks")]
    public function minMax(AuthorRepository $repo, Request $req)
    {

        $min = $req->get('min');
        $max = $req->get('max');

        return $this->render('author/minMax.html.twig', ['list' => $repo->findAuthorByMinMax($min, $max)]);
    }


    #[Route('/search', name: "search")]
    public function search(AuthorRepository $repo, Request $req)
    {


        $username = $req->get('username');

        return $this->render('author/listFromDb.html.twig', ['list' => $repo->search($username)]);
    }
}
