<?php

declare(strict_types=1);

namespace app\apis;

use Throwable;
use app\enums\ApplicationError;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\MediaManager;
use app\helpers\To;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\modules\Common\valueObjects\MediaOperationResult;
use app\modules\Common\valueObjects\MediaUploadPayload;
use app\modules\Common\valueObjects\UploadedFileInput;

final class MediaApi extends AbstractApi
{
    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper,
        private readonly MediaManager $mediaManager
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function deleteFile(int $year, int $month, string $filename): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            $result = $this->mediaManager->deleteFile($year, $month, $filename);

            if ($result->success) {
                $this->renderJsonOk();
            } else {
                $this->renderJsonBadRequest(
                    $result->message ?? '',
                    $result->file ?? '',
                    $result->line ?? 0
                );
            }
        }
    }

    public function editImage(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            $data = $this->getJsonInput();
            $path      = To::str($data['path'] ?? '');
            $imageData = To::str($data['imageData'] ?? '');  // data:image/jpeg;base64,...
            $maxSize   = min(To::int($data['maxSize'] ?? 1200), 1200);

            if (!preg_match('#^[\w/-]+\.(jpg|jpeg|png|gif)$#i', $path)) {
                $this->renderJsonBadRequest(
                    'Invalid path',
                    __FILE__,
                    __LINE__
                );
                return;
            }

            $fullPath = MediaManager::getMediaPath() . '/' . $path;
            if (!file_exists($fullPath)) {
                $this->renderJsonBadRequest(
                    'File not found',
                    __FILE__,
                    __LINE__
                );
                return;
            }

            if (!preg_match('#^data:image/(\w+);base64,#', $imageData, $m)) {
                $this->renderJsonBadRequest(
                    'Invalid image data',
                    __FILE__,
                    __LINE__
                );
                return;
            }
            $binary = base64_decode(preg_replace('#^data:image/\w+;base64,#', '', $imageData) ?? '');
            $img    = imagecreatefromstring($binary);
            if (!$img) {
                $this->renderJsonBadRequest(
                    'Cannot decode image',
                    __FILE__,
                    __LINE__
                );
                return;
            }

            // Sécurité : redimensionner côté serveur si nécessaire
            $w = imagesx($img);
            $h = imagesy($img);
            if ($w > $maxSize || $h > $maxSize) {
                $ratio  = min($maxSize / $w, $maxSize / $h);
                $newW   = max(1, (int)round($w * $ratio));
                $newH   = max(1, (int)round($h * $ratio));
                $resized = imagecreatetruecolor($newW, $newH);
                imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);
                unset($img);
                $img = $resized;
            }

            // Sauvegarder en écrasant l'original
            $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
            match ($ext) {
                'png'         => imagepng($img, $fullPath, 8),
                'gif'         => imagegif($img, $fullPath),
                default       => imagejpeg($img, $fullPath, 92),
            };
            unset($img);

            $this->renderJsonOk();
        }
    }

    public function isShared(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            $filePath = trim(To::str($this->input->query()['path'] ?? ''));
            if (!$filePath) {
                $this->renderJsonBadRequest('Fichier manquant', __FILE__, __LINE__);
                return;
            }
            $this->renderJsonPayload($this->mediaManager->isShared($filePath));
        }
    }

    public function removeFileShare(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            $data = $this->getJsonInput();
            $filePath = trim(To::str($data['path'] ?? ''));
            if (!$filePath) {
                $this->renderJsonBadRequest('Missing path', __FILE__, __LINE__);
                return;
            }
            $response = $this->mediaManager->removeFileShare($filePath);
            $this->renderJsonResult(
                null,
                $response->success,
                $response->success ? ApplicationError::Ok->value : ApplicationError::BadRequest->value,
                $response->message ?? ''
            );
        }
    }

    public function shareFile(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor(), __FILE__, __LINE__)) {
            $data = $this->getJsonInput();

            $path = To::str($data['path'] ?? '');
            if ($path === '') {
                $this->renderJsonBadRequest('Missing path', __FILE__, __LINE__);
                return;
            }
            $parts = explode('/', $path);
            if (count($parts) !== 3) {
                $this->renderJsonBadRequest('Invalid path format', __FILE__, __LINE__);
                return;
            }
            [$year, $month, $filename] = $parts;

            $idGroupRaw = $data['idGroup'] ?? null;
            $idGroup    = is_scalar($idGroupRaw) ? (int)$idGroupRaw : null;

            $response = $this->mediaManager->shareFile(
                (int)$year,
                (int)$month,
                $filename,
                $idGroup,
                To::int($data['membersOnly'] ?? 0)
            );

            if ($response instanceof MediaOperationResult) {
                $this->renderJsonResult(null, false, ApplicationError::Ok->value, $response->message ?? '');
                return;
            }
            $this->renderJsonPayload($response);
        }
    }

    public function uploadFile(): void
    {
        if ($this->userIsAllowedAndMethodIsGood('POST', fn($u) => $u->isRedactor() || $u->isExerciseDesigner(), __FILE__, __LINE__)) {
            if (empty($_FILES['file']) || !is_array($_FILES['file'])) {
                $this->renderJsonResult(null, false, ApplicationError::Ok->value, 'Aucun fichier sélectionné');
                return;
            }

            /** @var array{name: mixed, tmp_name: mixed, error: mixed, size: mixed, type: mixed} $raw */
            $raw = $_FILES['file'];

            if (is_array($raw['name'])) {
                $names    = $raw['name'];
                $tmpNames = is_array($raw['tmp_name']) ? $raw['tmp_name'] : [];
                $errors   = is_array($raw['error']) ? $raw['error'] : [];
                $sizes    = is_array($raw['size']) ? $raw['size'] : [];
                $types    = is_array($raw['type']) ? $raw['type'] : [];

                $files = array_map(
                    fn($i) => [
                        'name'     => To::str($names[$i] ?? ''),
                        'tmp_name' => To::str($tmpNames[$i] ?? ''),
                        'error'    => To::int($errors[$i] ?? UPLOAD_ERR_NO_FILE),
                        'size'     => To::int($sizes[$i] ?? 0),
                        'type'     => To::str($types[$i] ?? ''),
                    ],
                    array_keys($names)
                );
            } else {
                $files = [[
                    'name'     => To::str($raw['name'] ?? ''),
                    'tmp_name' => To::str($raw['tmp_name'] ?? ''),
                    'error'    => To::int($raw['error'] ?? UPLOAD_ERR_NO_FILE),
                    'size'     => To::int($raw['size'] ?? 0),
                    'type'     => To::str($raw['type'] ?? ''),
                ]];
            }

            foreach ($files as $file) {
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $message = "Erreur lors de l'upload: " . $this->getUploadErrorMessage($file['error']);
                    $this->renderJsonResult(null, false, ApplicationError::Ok->value, $message);
                    return;
                }
            }

            try {
                $uploaded = array_map(
                    fn($file) => $this->mediaManager->uploadFile(UploadedFileInput::fromArray($file)),
                    $files
                );
                $this->renderJsonPayload(
                    new MediaUploadPayload(array_column($uploaded, 'file')),
                    'Fichier(s) uploadé(s) avec succès'
                );
            } catch (Throwable $e) {
                $this->renderJsonResult(null, false, ApplicationError::Error->value, $e->getMessage());
            }
        }
    }

    #region private methods
    private function getUploadErrorMessage(int $error): string
    {
        switch ($error) {
            case UPLOAD_ERR_INI_SIZE:
                return 'Le fichier dépasse la taille maximale autorisée par PHP';
            case UPLOAD_ERR_FORM_SIZE:
                return 'Le fichier dépasse la taille maximale autorisée par le formulaire';
            case UPLOAD_ERR_PARTIAL:
                return 'Le fichier n\'a été que partiellement uploadé';
            case UPLOAD_ERR_NO_FILE:
                return 'Aucun fichier n\'a été uploadé';
            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Dossier temporaire manquant';
            case UPLOAD_ERR_CANT_WRITE:
                return 'Échec d\'écriture du fichier sur le disque';
            case UPLOAD_ERR_EXTENSION:
                return 'Upload arrêté par extension';
            default:
                return 'Erreur inconnue';
        }
    }
    #endregion
}
