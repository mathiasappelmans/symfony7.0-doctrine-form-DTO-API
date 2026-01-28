<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ArticleApiProvider implements ArticleProviderInterface
{

    public function __construct(
        private HttpClientInterface $client,
        #[Autowire('%newsapi_key%')]
        private string $apikey
    ) {
    }

    public function getArticles(): Iterable
    {        

        $start = date('Y-m-d',strtotime("-1 days"));
        $end = date("Y-m-d");
        // api key: e072e539652d42e08007065da1056123
        $response = $this->client->request(
            'GET',
            'https://newsapi.org/v2/everything?q=apple&from=$start&to=$end&sortBy=popularity&apiKey='.$this->apikey
        );

        return $response->toArray();
    }
}