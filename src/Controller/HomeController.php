<?php

namespace App\Controller;

use App\Data\PortfolioData;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    /** Accueil en anglais (par défaut). */
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        return $this->accueilDansLaLangue('en');
    }

    /** Accueil en français. */
    #[Route('/fr', name: 'accueil_fr')]
    public function accueilFr(): Response
    {
        return $this->accueilDansLaLangue('fr');
    }

    private function accueilDansLaLangue(string $langue): Response
    {
        return $this->page('home/index.html.twig', [
            'langue' => $langue,
            'txt' => PortfolioData::accueil($langue),
            'competences' => PortfolioData::competences(),
        ]);
    }

    #[Route('/a-propos', name: 'a_propos')]
    public function aPropos(): Response
    {
        return $this->page('home/a_propos.html.twig', [
            'formations' => PortfolioData::formations(),
            'experiences' => PortfolioData::experiences(),
            'competences_cles' => PortfolioData::competencesCles(),
            'langues' => PortfolioData::langues(),
            'outils' => PortfolioData::outils(),
        ]);
    }

    #[Route('/e-portfolio', name: 'e_portfolio')]
    public function ePortfolio(): Response
    {
        return $this->page('home/e_portfolio.html.twig', [
            'competences' => PortfolioData::competences(),
        ]);
    }

    #[Route('/loisirs', name: 'loisirs')]
    public function loisirs(): Response
    {
        return $this->page('home/loisirs.html.twig', [
            'loisirs' => PortfolioData::loisirs(),
        ]);
    }

    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->page('home/contact.html.twig');
    }

    #[Route('/cv', name: 'cv')]
    public function cv(): Response
    {
        return $this->page('home/cv.html.twig', [
            'formations' => PortfolioData::formations(),
            'experiences' => PortfolioData::experiences(),
            'competences_cles' => PortfolioData::competencesCles(),
            'langues' => PortfolioData::langues(),
            'outils' => PortfolioData::outils(),
            'loisirs' => PortfolioData::loisirs(),
        ]);
    }

    /** Ajoute à chaque page le profil et la photo (si public/images/profil.jpg existe). */
    private function page(string $template, array $variables = []): Response
    {
        $photo = is_file($this->getParameter('kernel.project_dir').'/public/images/profil.jpg')
            ? 'images/profil.jpg'
            : null;

        return $this->render($template, $variables + [
            'langue' => 'fr',
            'profil' => PortfolioData::profil(),
            'photo' => $photo,
        ]);
    }
}
