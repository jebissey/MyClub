<?php

declare(strict_types=1);

namespace app\enums;

enum Navbar: string
{
    case Home = '';
    case Designer = 'designer';
    case EventManager = 'eventManager';
    case Games = 'games';
    case PersonManager = 'personManager';
    case Redactor = 'redactor';
    case User = 'user';
    case VisitorInsights = 'visitorInsights';
    case Webmaster = 'webmaster';

    /**
     * Path of the Latte layout associated with this navbar section.
     */
    public function layout(): string
    {
        return match ($this) {
            self::Home            => '../../Common/views/home.latte',
            self::Designer        => '../../Designer/views/designer.latte',
            self::EventManager    => '../../Event/views/eventManager.latte',
            self::Games           => '../../Games/views/gameManager.latte',
            self::PersonManager   => '../../PersonManager/views/personManager.latte',
            self::Redactor        => '../../Article/views/redactor.latte',
            self::User            => '../../User/views/user.latte',
            self::VisitorInsights => '../../VisitorInsights/views/visitorInsights.latte',
            self::Webmaster       => '../../Webmaster/views/webmaster.latte',
        };
    }
}
