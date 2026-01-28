<?php

namespace App\Controller;

use App\DTO\ContactDTO;
use App\Entity\Category;
use App\Entity\Post;
use App\Form\ContactType;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use App\Services\ArticleApiProvider;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

class ArticleController extends AbstractController
{
	public function __construct(private ArticleApiProvider $provider) // CPP  constructor property promotion
	{}

	#[Route('/', name: 'app_articles')]
	public function index(
		Request $request,
		EntityManagerInterface $manager,
		PostRepository $repository,
		CategoryRepository $categoryRepository
	): Response {
		// moke fixture
		/* $post = new Post();
        $post->setTitle('un nouvel article');
        $post->setSlug('un-nouvel-article');
        $post->setContent('avec du contenu ici ...');
        $post->setCreatedAt(new \DateTimeImmutable());
        $post->setUpdatedAt(new \DateTimeImmutable());

        $manager->persist($post);
        $manager->flush(); */


		// ENTITY MANAGER way
		$post = $manager->getRepository(Post::class)->findOrfailByTitle('un nouvel article');

		// REPOSITORY way
		$post = $repository->findOrfailByTitle('un nouvel article');

		$post2 = $repository->findOrfailByTitle('un nouvel article');
		//$post->setSlug('mon-nouveau-slug');
		//$manager->flush();

		// Create 3 categories in flush
		/* $category = new Category(name: 'categorie #1');
        $category2 = new Category(name: 'categorie #2');
        $category3 = new Category(name: 'categorie #3');
        $manager->persist($category);
        $manager->persist($category2);
        $manager->persist($category3); */
		//$post->setCategory($category);
		//$manager->flush();

		$countCategories = count($categoryRepository->findAll());
		$posts = $repository->findAll();

		// set a category to all posts
		foreach ($posts as $post) {
			$category = $categoryRepository->find(random_int(1, $countCategories));

			$post->setCategory($category);
		}

		// update
		$manager->flush();

		// One to many (lazy loading)
		$posts = $repository->findAllWithCategory();

		// API news articles
		$articles = $this->provider->getArticles();


		// Form
		$data = new ContactDTO();

		$form = $this->createForm(ContactType::class, $data);

		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			dd($form->getData(), $data);
		}

		// render
		return $this->render('article/index.html.twig', [
			'articles' => $articles['articles'],
			'form' => $form,
			'posts' => $posts
		]);
	}


	#[Route('/hello/{slug}', name: 'hello', requirements: ['slug' => Requirement::ASCII_SLUG])]
	public function hello(Request $request, string $slug): Response
	{
		return new Response($slug);
	}
}
