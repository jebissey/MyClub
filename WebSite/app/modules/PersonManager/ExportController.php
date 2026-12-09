<?php

declare(strict_types=1);

namespace app\modules\PersonManager;

use app\enums\Navbar;
use app\helpers\Application;
use app\helpers\MemberCustomFields;
use app\helpers\OdsWriter;
use app\models\PersonDataHelper;
use app\modules\Common\AbstractController;
use app\modules\Common\valueObjects\OdsSheetOptions;
use app\modules\PersonManager\valueObjects\CustomFieldDefinition;
use app\modules\PersonManager\viewModels\UsersExportViewModel;

final class ExportController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly PersonDataHelper $personDataHelper,
        private readonly MemberCustomFields $memberCustomFields
    ) {
        parent::__construct($application);
    }

    public function download(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isPersonManager(), __FILE__, __LINE__)) {
            return;
        }

        $definitions = $this->memberCustomFields->loadCustomDefinitions();

        $header = [
            'Id',
            ($this->t)('export.column.active'),
            ($this->t)('import.form.email'),
            ($this->t)('import.form.firstname'),
            ($this->t)('import.form.lastname'),
            ($this->t)('import.form.phone'),
            ...array_map(static fn(CustomFieldDefinition $d) => $d->label, $definitions),
        ];

        $rows = [];
        foreach ($this->personDataHelper->getMembersForExport() as $member) {
            $rows[] = [
                (int)$member->id,
                !(bool)$member->inactivated,
                $member->email,
                $member->firstName,
                $member->lastName,
                $member->phone,
                ...MemberCustomFields::toExportCells($definitions, MemberCustomFields::decodeValues($member->customFields)),
            ];
        }

        $content = OdsWriter::build(
            $header,
            $rows,
            ($this->t)('export.sheet_name'),
            new OdsSheetOptions(hiddenLeadingColumns: 1, freezeHeader: false),
        );
        $this->downloads->ods($content, $this->defaultFileName() . '.ods');
    }

    public function showExportForm(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isPersonManager(), __FILE__, __LINE__)) {
            return;
        }

        $viewModel = new UsersExportViewModel(
            defaultFileName: $this->defaultFileName(),
            layout: $this->getLayout(Navbar::PersonManager),
            layoutParams: $this->getAllParams([
                'page' => $this->application->getConnectedUser()->getPage(),
            ]),
        );

        $this->views->render('PersonManager/views/users_export.latte', $viewModel);
    }

    public function showExportFormHelp(): void
    {
        $this->renderHelp('Help_ShowExportForm', fn($u) => $u->isPersonManager(), __FILE__, __LINE__);
    }

    #region Private functions
    private function defaultFileName(): string
    {
        return ($this->t)('export.default_file_name') . '-' . date('Y-m-d');
    }
    #endregion
}
