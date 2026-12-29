<?php

declare(strict_types=1);

namespace app\apis;

use RuntimeException;
use Throwable;
use app\enums\ApplicationError;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\MemberCustomFields;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\modules\PersonManager\services\MemberOdsImporter;
use app\modules\PersonManager\valueObjects\CsvHeadersPayload;
use app\modules\PersonManager\valueObjects\OdsImportPayload;

final class ImportApi extends AbstractApi
{
    private const MAX_ODS_BYTES = 10 * 1024 * 1024;

    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        PersonDataHelper $personDataHelper,
        LanguagesDataHelper $languagesDataHelper,
        private readonly MemberOdsImporter $memberOdsImporter,
        private readonly MemberCustomFields $memberCustomFields
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function getHeadersFromCSV(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isPersonManager(), __FILE__, __LINE__)) {
            return;
        }

        $result = $this->doGetHeadersFromCSV($this->getFormInt('headerRow', 1));
        if (is_string($result)) {
            $this->renderJsonResult(null, false, ApplicationError::Ok->value, $result);
            return;
        }
        $this->renderJsonPayload(new CsvHeadersPayload($result));
    }

    /**
     * POST /api/import/ods (fields: odsFile, dryRun)
     * Responds with {success, message?, data?} as expected by exportForm.js.
     */
    public function importOds(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isPersonManager(), __FILE__, __LINE__)) {
            return;
        }

        $path = $this->uploadedOdsPath();
        if ($path === null) {
            $this->renderJsonBadRequest(($this->t)('import.error.invalid_file'), __FILE__, __LINE__);
            return;
        }

        $dryRun = $this->getFormString('dryRun', '0') === '1';

        try {
            $data = $this->memberOdsImporter->import(
                $path,
                $this->memberCustomFields->loadCustomDefinitions(),
                $this->t,
                dryRun: $dryRun
            );
            $this->renderJsonPayload(new OdsImportPayload(...$data));
        } catch (RuntimeException $e) {
            // Unreadable or invalid file (not an ODS, too many rows, ...)
            $this->renderJsonResult(
                null,
                false,
                ApplicationError::UnprocessableEntity->value,
                ($this->t)('export.import.error.wrong_type')
            );
        } catch (Throwable $e) {
            $this->renderJsonError(($this->t)('export.import.error.generic'), __FILE__, __LINE__);
        }
    }

    #region Private functions

    /**
     * @return array<int, string|null>|string the headers, or the reason they cannot be read
     */
    private function doGetHeadersFromCSV(int $headerRow): array|string
    {
        /** @var array{name: string, type: string, tmp_name: string, error: int, size: int}|null $csvFile */
        $csvFile = $_FILES['csvFile'] ?? null;

        if ($csvFile === null || $csvFile['error'] !== UPLOAD_ERR_OK) {
            return 'Fichier non valide';
        }

        $headers = [];

        $file = fopen($csvFile['tmp_name'], 'r');

        if ($file === false) {
            return 'Impossible d\'ouvrir le fichier';
        }

        $currentRow = 0;

        while (
            ($data = fgetcsv($file, 0, ',', '"', '\\')) !== false
            && $currentRow <= $headerRow
        ) {
            $currentRow++;

            if ($currentRow === $headerRow) {
                $headers = $data;
                break;
            }
        }

        fclose($file);

        return $headers;
    }

    /** Returns the temporary path of a valid uploaded .ods file, or null. */
    private function uploadedOdsPath(): ?string
    {
        $file = $_FILES['odsFile'] ?? null;
        if (!is_array($file)) {
            return null;
        }

        $name = $file['name'] ?? null;
        $tmpName = $file['tmp_name'] ?? null;
        $error = $file['error'] ?? null;
        $size = $file['size'] ?? null;

        if (
            !is_string($name) || !is_string($tmpName) || $tmpName === ''
            || $error !== UPLOAD_ERR_OK
            || !is_int($size) || $size > self::MAX_ODS_BYTES
            || strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'ods'
        ) {
            return null;
        }

        return $tmpName;
    }
    #endregion
}
