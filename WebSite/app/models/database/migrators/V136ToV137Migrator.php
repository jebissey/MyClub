<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V136ToV137Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
INSERT INTO "Authorization" VALUES (17, 'CipherManager');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('navbar.admin.cipher_manager',
 'Cipher manager',
 'Gestionnaire de chiffrement',
 'Menedżer szyfrowania'),

('cipher.title',
 'Substitution cipher',
 'Chiffrement par substitution',
 'Szyfr podstawieniowy'),

('cipher.help',
 'Encrypt or decrypt short texts (especially passwords) with a 64-character '
 || 'substitution grid. The grid is the secret key — keep it private.',
 'Chiffrez ou déchiffrez des textes courts (notamment des mots de passe) avec '
 || 'une grille de substitution de 64 caractères. La grille est la clé secrète '
 || '— gardez-la privée.',
 'Szyfruj lub deszyfruj krótkie teksty (zwłaszcza hasła) za pomocą siatki '
 || 'podstawień 64 znaków. Siatka jest tajnym kluczem — trzymaj ją w tajemnicy.'),

('cipher.grid.title',
 'Substitution grid',
 'Grille de substitution',
 'Siatka podstawień'),

('cipher.grid.shuffle',
 'Shuffle',
 'Mélanger',
 'Przetasuj'),

('cipher.grid.hint',
 'Click Shuffle to generate a new random permutation. Share this exact grid '
 || 'with the person who needs to decrypt.',
 'Cliquez sur Mélanger pour générer une nouvelle permutation aléatoire. '
 || 'Partagez exactement cette grille avec la personne qui doit déchiffrer.',
 'Kliknij Przetasuj, aby wygenerować nową losową permutację. Udostępnij '
 || 'dokładnie tę siatkę osobie, która ma deszyfrować.'),

('cipher.plaintext',
 'Text to encrypt / decrypt',
 'Texte à chiffrer / déchiffrer',
 'Tekst do zaszyfrowania / odszyfrowania'),

('cipher.plaintext.placeholder',
 'Enter text using only the 64 allowed characters (A-Z a-z 0-9 + /)',
 'Saisissez un texte composé uniquement des 64 caractères autorisés '
 || '(A-Z a-z 0-9 + /)',
 'Wpisz tekst używający tylko 64 dozwolonych znaków (A-Z a-z 0-9 + /)'),

('cipher.ciphertext',
 'Result',
 'Résultat',
 'Wynik'),

('cipher.encrypt',
 'Encrypt',
 'Chiffrer',
 'Zaszyfruj'),

('cipher.decrypt',
 'Decrypt',
 'Déchiffrer',
 'Odszyfruj'),

('cipher.copy',
 'Copy result',
 'Copier le résultat',
 'Kopiuj wynik'),

('cipher.clear',
 'Clear',
 'Effacer',
 'Wyczyść'),

('cipher.copied',
 'Copied to clipboard.',
 'Copié dans le presse-papiers.',
 'Skopiowano do schowka.'),

('cipher.error.invalid',
 'The text contains characters that are not in the 64-character alphabet.',
 'Le texte contient des caractères qui ne font pas partie de l’alphabet de '
 || '64 caractères.',
 'Tekst zawiera znaki spoza 64-znakowego alfabetu.'),

('cipher.error.empty',
 'Please enter some text.',
 'Veuillez saisir un texte.',
 'Proszę wprowadzić tekst.');

-- Route help (shown on the routes page) of the /cipher route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.CipherController.show',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Cipher Manager (isCipherManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Substitution cipher page: lets a cipher manager encrypt or decrypt short texts
        (especially passwords) with a 64-character substitution grid. The grid is the secret key.</p>
    </div>
  </div>
</div>',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire de chiffrement (isCipherManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Page de chiffrement par substitution : permet à un gestionnaire de chiffrement de chiffrer
        ou déchiffrer des textes courts (notamment des mots de passe) avec une grille de 64 caractères.
        La grille est la clé secrète.</p>
    </div>
  </div>
</div>',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer szyfrowania (isCipherManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Strona szyfru podstawieniowego: pozwala menedżerowi szyfrowania zaszyfrować
        lub odszyfrować krótkie teksty (zwłaszcza hasła) za pomocą siatki 64 znaków.
        Siatka jest tajnym kluczem.</p>
    </div>
  </div>
</div>');

-- Route help (shown on the routes page) of the /cipher/help route
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.CipherController.showHelp',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Cipher Manager (isCipherManager)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Contextual help of the cipher page (/cipher).
        Reads the help text Help_ShowCipher.</p>
    </div>
  </div>
</div>',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Gestionnaire de chiffrement (isCipherManager)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page de chiffrement (/cipher).
        Lit le texte d''aide Help_ShowCipher.</p>
    </div>
  </div>
</div>',
'<div class="container mt-4" style="max-width: 720px;">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">Menedżer szyfrowania (isCipherManager)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony szyfrowania (/cipher).
        Odczytuje tekst pomocy Help_ShowCipher.</p>
    </div>
  </div>
</div>');
SQL);

        return 137;
    }
}
