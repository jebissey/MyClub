<?php

declare(strict_types=1);

namespace app\modules\Event\viewModels;

use app\modules\Common\viewModels\LayoutViewModel;
use app\modules\Common\valueObjects\MemberMapMarker;
use app\modules\Common\valueObjects\EventAttributeRow;
use app\modules\Common\valueObjects\EventDetailRow;
use app\modules\Event\valueObjects\EventParticipantRow;
use app\modules\Event\valueObjects\EventNeedRow;
use app\modules\Event\valueObjects\UserSupplyRow;
use app\modules\Event\valueObjects\ParticipantSupplyRow;

final readonly class EventDetailViewModel extends LayoutViewModel
{
    /**
     * NOTE: $userEmail is intentionally NOT redeclared here — LayoutViewModel already
     * owns that property (populated from layoutParams by baseArgsFrom), and re-declaring
     * it in a child promoted constructor causes a "readonly property already assigned"
     * error since both assignments target the same underlying property.
     *
     * NOTE: participants stays untyped — ParticipantDataHelper::getEventParticipants()
     * returns raw rows with Email/NickName/FirstName/LastName/PersonId/
     * InPresentationDirectory/ContactId, while app\modules\Event\valueObjects\EventParticipant only
     * models PersonId+Email (and drops rows with no Email). Mapping through it here
     * would silently discard fields the template likely needs for display.
     *
     * @param list<EventAttributeRow> $attributes
     * @param list<EventParticipantRow> $participants
     * @param list<EventNeedRow> $eventNeeds No matching VO exists yet for this Need/EventNeed aggregate shape.
     * @param list<ParticipantSupplyRow> $participantSupplies No matching VO exists yet for this shape.
     * @param list<UserSupplyRow> $userSupplies No matching VO exists yet for this shape.
     * @param list<MemberMapMarker> $carpoolData Map markers of the registered members who can be located
     *  (empty if the user is not registered).
     * @param array<string, mixed> $layoutParams Full output of Params::getAll().
     */
    public function __construct(
        public int $eventId,
        public EventDetailRow $event,
        public array $attributes,
        public array $participants,
        public bool $isRegistered,
        public int $countOfMessages,
        public array $eventNeeds,
        public array $participantSupplies,
        public array $userSupplies,
        public string|false $token,
        public array $carpoolData,
        public int $carpoolMaxZoom,
        public string $message,
        public string $messageType,
        array $layoutParams = []
    ) {
        parent::__construct(
            ...self::baseArgsFrom($layoutParams),
            btnHistoryBack: true,
            btnParent: '/nextEvents',
            btnPlus: false,
        );
    }
}
