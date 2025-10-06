<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentController extends AbstractController
{

    #[Route('/hi')]
    public function hello()
    {

        $classroom = 2000;

        $number1 = 20;
        $number2 = 30;



        return $this->render("student/bonjour.html.twig", ["classroom" => $classroom, "n1" => $number1, "n2" => $number2]);
    }





    #[Route('/test/{name}')]
    public function test($name)
    {

        return $this->render('student/test.html.twig', ["name" => $name]);
    }
}
