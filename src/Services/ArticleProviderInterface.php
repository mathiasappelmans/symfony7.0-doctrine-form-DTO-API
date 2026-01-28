<?php

namespace App\Services;

interface ArticleProviderInterface
{
    public function getArticles(): iterable;
    
}    