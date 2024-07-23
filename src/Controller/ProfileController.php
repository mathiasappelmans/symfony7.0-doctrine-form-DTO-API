<?php

namespace App\Controller;

use App\Demo;
use App\Entity\Profile;
use App\Form\ProfileType;
use App\Repository\ProfileRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProfileController extends AbstractController
{
    // note: check this doc, "Constructor property promotion"
    public function __construct(private ProfileRepository $repository) // injection de dpdce par le constructeur
    {

    }

    #[Route('/', name: 'profiles')]
    public function iindex(Request $request): Response
    // public function index(Request $request ProfileRepository $repository): Response  // injecion de dpdce par une méthode (aka action)
    {
        // Autre manière d'accéder à un service que via l'injection de dpdce: via le container et son alias (donc pas par injection) , cf. debug:autowiring form et debug:autowiring validator pour voir leurs alias.
        $serviceForm = $this->container->get('form.factory'); // ok car le service est public, on peut y accéder par le container de Sf
        // $serviceValid = $this->container->get('validator');   // Error! car le service n'est pas public, on doit l'injecter par construction: soit dans la méthode (aka action), soit dans le constructeur

        // Attention: nota bene, l'instance retournée par le container est un singleton.
        // donc si on modifie une prop de l'instance dans une classe, cette prop est modifiée aussi dans les autres classes.

        $page = $request->query->getInt('page', 1);
        $limit = 8;
        $profiles = $this->repository->paginateProfiles($page, $limit);
        $maxPage = ceil($profiles->getTotalItemCount() / $limit);
        return $this->render('profile/index.html.twig', [
            'profiles' => $profiles,
            'maxPage' => $maxPage,
            'page' => $page
        ]);
    }



    #[Route('/profiles/{id}/edit', name:'profile.edit')]
    public function edit(Profile $profile, Request $request, EntityManagerInterface $em) {
    // Sf fait le find de manière implicite avec l'$id si on lui passe un type Profile en param
        $form = $this->createForm(ProfileType::class, $profile);
        $form->handleRequest($request);
        
        if($form->isSubmitted()){
            $em->flush();
            $this->addFlash('success', 'update ok!');
            return $this->redirectToRoute('profiles');
        }

        return $this->render('profile/edit.html.twig', [
            'profile' => $profile,
            'form' => $form
        ]);
    }


    #[Route('/profiles/create', name:'profile.create')]
    public function create(Request $request, EntityManagerInterface $em) {
        $profile = new Profile();
        $form = $this->createForm(ProfileType::class, $profile);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {

            $em->persist($profile);
            $em->flush();
            $this->addFlash('success', 'profile créé !');
            return $this->redirectToRoute('profiles');
        }

        return $this->render('profile/create.html.twig', [
            'form' => $form
        ]);
    }


    #[Route('/profiles/{id}/delete', name:'profile.delete')]
    public function delete(Profile $profile, Request $request, EntityManagerInterface $em) {
    
        $em->remove($profile);
        $em->flush();
        $this->addFlash('success', 'profile supprimé');

        return $this->redirectToRoute('profiles');
    }



    #[Route('/demo')]
    public function demo(Demo $demo) // appel de Service (voir dans services.yaml)
    {
        dd($demo);
    }
}
