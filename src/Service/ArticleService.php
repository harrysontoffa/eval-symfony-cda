<?php

namespace App\Service;
use App\Entity\Article;
use App\Entity\User;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\Exception as DBALException;

class ArticleService {
    public function __construct(
        private readonly ArticleRepository $article_repository,
        private readonly EntityManagerInterface $em


    )
    {}
    public function getArticles():array{
        return $this->article_repository->findAllOrderedByDate()?? [];
    }

    public function getArticle(int $id): ?Article{
        return $this->article_repository->find($id) ?? null;
    }
    public function getArticleByAuthor(User  $user): ?array{
        return $this->article_repository->findByAuthor($user)?? null;
    }



    public function getArticleByCategoryName(string $categoryName):array{
        return $this->article_repository->findByCategory($categoryName)?? [];
    }

    public function createArticle(Article $article ,User $author ):array{
            try {
                $article->setAuthor($author);
                $this->em->persist($article);
                $this->em->flush();
            } catch (DBALException $or) {
                return ['type'=>'danger', 'message'=>"Erreur lors de la création de l'article"];

            }
            return ['type'=>"success", 'message'=>"Article publiée avec succès !"];



    }

}
