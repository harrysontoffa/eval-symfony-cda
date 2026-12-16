<?php

namespace App\Service;
use App\Entity\Article;
use App\Repository\ArticleRepository;

class ArticleService {
    public function __construct(
        private readonly ArticleRepository $article_repository
    )
    {}
    public function getArticles():array{
        return $this->article_repository->findAllOrderedByDate()?? [];
    }

    public function getArticle(int $id): ?Article{
        return $this->article_repository->find($id) ?? null;
    }



    public function getArticleByCategoryName(string $categoryName):array{
        return $this->article_repository->findByCategory($categoryName)?? [];
    }

}
