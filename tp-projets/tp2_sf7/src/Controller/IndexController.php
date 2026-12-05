<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
class IndexController extends AbstractController
{
    #[Route('/' , name:'homepage')]
    public function home() : Response {
        return new Response('<h1>Ma premiere page Symfony</h1>');
    }
    #[Route('/acc' , name:'homepage1')]
    public function home1() : Response {
        return $this->render('index.html.twig');
    }
    #[Route('/acc/{name}' , name:'homepage2')]
    public function home2($name) : Response {
        return $this->render('index1.html.twig',['prenom'=> $name]);
    }
}