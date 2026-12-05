<?php
namespace App\Controller;
use App\Entity\Article;
use App\Entity\Categorie;
use App\Form\ArticleType;
use App\Form\CategorieType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class IndexController extends AbstractController
{
    #[Route('/', name: 'article_list')]
    public function index(EntityManagerInterface $em): Response
    {
        $articles = $em->getRepository(Article::class)->findAll();
        return $this->render('articles/index.html.twig', [
            'articles' => $articles,
        ]);
    }
    #[Route('/article/new', name: 'new_article', methods: ['GET', 'POST'])]
    public function newArticle(Request $req, EntityManagerInterface $em): Response
    {
        $article = new Article();
        $form    = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($req);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($article);
            $em->flush();
            return $this->redirectToRoute('article_list');
        }
        return $this->render('articles/newArticle.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/article/{id}', name: 'article_show', methods: ['GET'])]
    public function showArticle(int $id, EntityManagerInterface $em): Response
    {
        $article = $em->getRepository(Article::class)->find($id);
        if (!$article) {
            throw $this->createNotFoundException('Article introuvable.');
        }
        return $this->render('articles/show.html.twig', [
            'article' => $article,
        ]);
    }
    #[Route('/article/edit/{id}', name: 'article_edit', methods: ['GET', 'POST'])]
    public function editArticle(int $id, Request $req, EntityManagerInterface $em): Response
    {
        $article = $em->getRepository(Article::class)->find($id);
        if (!$article) {
            throw $this->createNotFoundException('Article introuvable.');
        }
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($req);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('article_list');
        }
        return $this->render('articles/editArticle.html.twig', [
            'form'    => $form->createView(),
            'article' => $article,
        ]);
    }
    #[Route('/article/delete/{id}', name: 'article_delete', methods: ['GET'])]
    public function deleteArticle(int $id, EntityManagerInterface $em): Response
    {
        $article = $em->getRepository(Article::class)->find($id);
        if ($article) {
            $em->remove($article);
            $em->flush();
        }
        return $this->redirectToRoute('article_list');
    }
    #[Route('/categorie/new', name: 'new_categorie', methods: ['GET', 'POST'])]
    public function newCategorie(Request $req, EntityManagerInterface $em): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($req);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->getRepository(Categorie::class);
            $em->persist($categorie);
            $em->flush();
            return $this->redirectToRoute('article_list');
        }
        return $this->render('articles/newCategorie.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
