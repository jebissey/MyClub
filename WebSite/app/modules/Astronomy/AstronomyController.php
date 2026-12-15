<?php

declare(strict_types=1);

namespace app\modules\Astronomy;

use DateTimeImmutable;
use app\enums\FilterInputRule;
use app\helpers\Application;
use app\helpers\To;
use app\helpers\WebApp;
use app\modules\Astronomy\viewModels\AstronomyViewModel;
use app\modules\Common\AbstractController;

final class AstronomyController extends AbstractController
{
    private const COOKIE_NAME = 'astro_location';
    private const COOKIE_TTL  = 60 * 60 * 24 * 365; // 1 year

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    public function showHelp(): void
    {
        $this->renderContextualHelp(fn($u) => $u->isAnybody(), __FILE__, __LINE__);
    }

    public function show(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $saved = filter_input(INPUT_GET, 'saved', FILTER_VALIDATE_INT);
        $locationSaved = $saved === false || $saved === null ? null : ($saved === 1);

        $dateParam = filter_input(INPUT_GET, 'date', FILTER_UNSAFE_RAW);
        $currentDate = $this->parseDateOrToday(is_string($dateParam) ? $dateParam : null);

        $location = $this->getLocationFromCookieOrDefault();
        $viewModel = new AstronomyViewModel(
            latitude: $location['lat'],
            longitude: $location['lng'],
            locationName: $location['name'],
            locationSaved: $locationSaved,
            currentDate: $currentDate->format('Y-m-d'),
            navItems: $this->getNavItems($this->application->getConnectedUser()->person?->email),
            layoutParams: $this->getAllParams([
                'page' => $this->application->getConnectedUser()->getPage(),
            ]),
        );

        $this->views->render('Astronomy/views/astronomy.latte', $viewModel);
    }

    private function parseDateOrToday(?string $date): DateTimeImmutable
    {
        if ($date !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1) {
            $parsed = DateTimeImmutable::createFromFormat('Y-m-d', $date);
            if ($parsed !== false) {
                return $parsed->setTime(0, 0);
            }
        }
        return new DateTimeImmutable('today');
    }

    public function saveLocation(): void
    {
        if (WebApp::getRequestMethod() !== 'POST') {
            $this->errors->methodNotAllowed(__FILE__, __LINE__);
            return;
        }

        $schema = [
            'lat'  => FilterInputRule::Float->value,
            'lng'  => FilterInputRule::Float->value,
            'name' => FilterInputRule::HtmlSafeName->value,
        ];
        $filterValues = WebApp::filterInput($schema, $this->flight->request()->data->getData());

        $lat = $filterValues['lat'] ?? null;
        $lng = $filterValues['lng'] ?? null;

        $valid = is_numeric($lat) && is_numeric($lng)
            && (float) $lat >= -90 && (float) $lat <= 90
            && (float) $lng >= -180 && (float) $lng <= 180;

        if ($valid) {
            $payload = json_encode([
                'lat'  => round((float) $lat, 5),
                'lng'  => round((float) $lng, 5),
                'name' => mb_substr(To::str($filterValues['name'] ?? '', ''), 0, 100),
            ]);

            if ($payload !== false) {
                setcookie(
                    self::COOKIE_NAME,
                    $payload,
                    [
                        'expires'  => time() + self::COOKIE_TTL,
                        'path'     => '/',
                        'secure'   => true,
                        'httponly' => false, // readable by JavaScript
                        'samesite' => 'Lax',
                    ]
                );
            }
        }

        $this->redirect('/astronomy?saved=' . ($valid ? '1' : '0'));
    }

    /**
     * @return array{lat: float, lng: float, name: string}
     */
    private function getLocationFromCookieOrDefault(): array
    {
        $default = [
            'lat'  => 48.8566,
            'lng'  => 2.3522,
            'name' => 'Paris',
        ];

        $cookie = $this->input->cookie(self::COOKIE_NAME);
        if ($cookie === null || $cookie === '') {
            return $default;
        }

        $data = json_decode($cookie, true);
        if (!is_array($data) || !isset($data['lat'], $data['lng'])) {
            return $default;
        }

        return [
            'lat'  => To::float($data['lat']),
            'lng'  => To::float($data['lng']),
            'name' => To::str($data['name'] ?? '', ''),
        ];
    }
}
