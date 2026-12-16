<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\ArticleService;
use App\Repository\ArticleRepository;

final class ArticleController extends AbstractController

{

public function __construct(
    private ArticleService $article_service,
    private ArticleRepository $article_repository,

)
{}
    #[Route('/article', name: 'app_article_liste')]
    public function listeArticles(): Response
    {
        $Articles = $this->article_service->getArticles();

        return $this->render('article/index.html.twig', [
            'articles' => $Articles,
        ]);
    }
    #[Route('/article/category/{name}', name: 'app_article_liste_par_category')]
    public function listerArticlesParCategory(string $name): Response
    {
        $ArticlesByCategory= $this->article_service->getArticleByCategoryName($name);
        return $this->render('article/articles_showByCategory.html.twig', [
            'ArticlesByCategory' => $ArticlesByCategory,
        ]);
    }
    #[Route('/article/{id}', name: 'app_article_show', requirements: ['id' => '\d+'])]
    public function detailleArticle(int $id): Response
    {
        $article= $this->article_service->getArticle($id);
        if(!$article){
            throw $this->createNotFoundException("cet article n'existe pas ");
        }
        return $this->render('article/detailleArticle.html.twig', [
            'article' => $article,
        ]);
    }

}
