<?php

namespace App\Controller;
use App\Entity\Article;
use App\Form\ArticleType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\ArticleService;
use App\Repository\ArticleRepository;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;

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

    #[Route('/article/new', name:'app_article_new')]
    #[IsGranted('ROLE_USER')]
    public function createArticle(Request $request):Response{
        $article = new Article();
        $form= $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $user = $this->getUser();
            $flash = $this->article_service->createArticle($article, $user);
            $this->addFlash($flash['type'], $flash['message']);
            if($flash['type']==='success'){
                return $this->redirectToRoute('app_mes_articles');
            }
        }
        return $this->render('article/new.html.twig', ['newArticleform'=>$form]);
    }

    #[Route('/article/Mes-articles', name:'app_mes_articles')]
    #[IsGranted('ROLE_USER')]
    public function mesArticles():Response{
        $user = $this->getUser();

    $articlesByAuthor= $this->article_service->getArticleByAuthor($user);
    return $this->render('article/mes_articles.html.twig', [
            'articlesByAuthor' => $articlesByAuthor,
        ]);

    }

}
