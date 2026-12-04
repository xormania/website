<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\FlashBagAwareSessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Twig\Environment;

final readonly class SiteController
{
    private const array CONTACT_TOPICS = [
        'general' => 'General inquiry',
        'starter' => 'Starter plan',
        'team' => 'Team plan',
        'enterprise' => 'Enterprise & custom',
    ];

    public function __construct(
        private Environment $twig,
        private UrlGeneratorInterface $urls,
        private CsrfTokenManagerInterface $csrf,
    ) {
    }

    #[Route('/', name: 'site_home', methods: ['GET'])]
    public function home(): Response
    {
        return new Response($this->twig->render('site/home.html.twig'));
    }

    #[Route('/features', name: 'site_features', methods: ['GET'])]
    public function features(): Response
    {
        return new Response($this->twig->render('site/features.html.twig'));
    }

    #[Route('/pricing', name: 'site_pricing', methods: ['GET'])]
    public function pricing(): Response
    {
        return new Response($this->twig->render('site/pricing.html.twig'));
    }

    #[Route('/help', name: 'site_help', methods: ['GET'])]
    public function help(): Response
    {
        return new Response($this->twig->render('site/help.html.twig'));
    }

    #[Route('/contact', name: 'site_contact', methods: ['GET', 'POST'])]
    public function contact(Request $request): Response
    {
        $requestedPlan = (string) $request->query->get('plan', 'general');
        $values = [
            'name' => '',
            'email' => '',
            'topic' => array_key_exists($requestedPlan, self::CONTACT_TOPICS) ? $requestedPlan : 'general',
            'message' => '',
            'copy' => false,
        ];
        $errors = [];

        if ($request->isMethod('POST')) {
            $values = [
                'name' => trim((string) $request->request->get('name', '')),
                'email' => trim((string) $request->request->get('email', '')),
                'topic' => (string) $request->request->get('topic', 'general'),
                'message' => trim((string) $request->request->get('message', '')),
                'copy' => $request->request->getBoolean('copy'),
            ];

            if (!array_key_exists($values['topic'], self::CONTACT_TOPICS)) {
                $values['topic'] = 'general';
            }

            $token = new CsrfToken('site_contact', (string) $request->request->get('_token', ''));
            if (!$this->csrf->isTokenValid($token)) {
                $errors['form'] = 'Your session expired. Please submit the form again.';
            }
            if ($values['name'] === '') {
                $errors['name'] = 'Enter your name so we know who to reply to.';
            }
            if ($values['email'] === '' || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
                $errors['email'] = 'Enter a valid email address.';
            }
            if (mb_strlen($values['message']) < 10) {
                $errors['message'] = 'Share a few more details (at least 10 characters).';
            }

            if ($errors === []) {
                $topicLabel = self::CONTACT_TOPICS[$values['topic']];
                $this->flash(
                    $request,
                    'success',
                    sprintf('Message received for %s. Wire Symfony Mailer in SiteController to send live emails.', $topicLabel),
                );
                $this->flash(
                    $request,
                    'contact_submitted',
                    sprintf('%s (%s) — %s', $values['name'], $values['email'], $topicLabel),
                );

                return new RedirectResponse($this->urls->generate('site_contact'), Response::HTTP_SEE_OTHER);
            }

            return new Response(
                $this->twig->render('site/contact.html.twig', [
                    'topics' => self::CONTACT_TOPICS,
                    'values' => $values,
                    'errors' => $errors,
                ]),
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new Response($this->twig->render('site/contact.html.twig', [
            'topics' => self::CONTACT_TOPICS,
            'values' => $values,
            'errors' => $errors,
        ]));
    }

    #[Route('/demo-request', name: 'site_demo_request', methods: ['POST'])]
    public function demoRequest(Request $request): RedirectResponse
    {
        $returnTo = (string) $request->request->get('return_to', '');
        $target = preg_match('#^/(?!/)[A-Za-z0-9/_-]*$#', $returnTo) === 1
            ? $returnTo
            : $this->urls->generate('site_home');

        $token = new CsrfToken('site_demo_request', (string) $request->request->get('_token', ''));
        $email = trim((string) $request->request->get('email', ''));
        $teamSize = trim((string) $request->request->get('team_size', ''));

        if (!$this->csrf->isTokenValid($token)) {
            $this->flash($request, 'danger', 'Your session expired. Open the dialog and try again.');

            return new RedirectResponse($target, Response::HTTP_SEE_OTHER);
        }

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->flash($request, 'danger', 'Enter a valid work email to request a walkthrough.');

            return new RedirectResponse($target, Response::HTTP_SEE_OTHER);
        }

        $suffix = $teamSize !== '' ? sprintf(' (%s)', $teamSize) : '';
        $this->flash($request, 'success', sprintf('Walkthrough requested for %s%s.', $email, $suffix));

        return new RedirectResponse($target, Response::HTTP_SEE_OTHER);
    }

    private function flash(Request $request, string $type, string $message): void
    {
        if (!$request->hasSession()) {
            return;
        }

        $session = $request->getSession();
        if ($session instanceof FlashBagAwareSessionInterface) {
            $session->getFlashBag()->add($type, $message);
        }
    }
}
