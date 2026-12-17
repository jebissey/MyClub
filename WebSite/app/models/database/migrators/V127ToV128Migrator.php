<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V127ToV128Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Help of the karaoke page: contextual help (shared by all the songs) and route help texts (uniform template)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/game/karaoke',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Karaoke</span>
    </div>
    <div class="card-body">
      <p>Sing along with a song: the lyrics are highlighted in time with the music. You can also sing together with other
        people, on several devices, starting at the same moment.</p>
      <dl class="mb-0">
        <dt>Playing</dt>
        <dd>Press <strong>Play</strong> to start the music and <strong>Pause</strong> to stop it; <strong>Restart</strong> goes
          back to the beginning. The lyrics follow the music line by line, and word by word when the lyrics file gives the timing
          of the words.</dd>
        <dt>Singing together</dt>
        <dd>Tick <strong>Synchronized</strong> to join the other people who have opened the same song. The number of connected
          clients is displayed. A client that has not given any sign for 10 seconds is considered gone.</dd>
        <dt>Host</dt>
        <dd>The first person who joins a song is its host. Only the host can press <strong>Start playback for everyone</strong>:
          after a countdown of 5 seconds, the music starts at the same moment on all the devices. The others read &ldquo;Waiting
          for the host to start&hellip;&rdquo;. The same button then stops the playback for everyone.</dd>
        <dt>Problems</dt>
        <dd>If the lyrics file of the song cannot be found or read, a message explains it and brings you back to the previous
          page after 10 seconds. If the browser blocks the sound, click on the page to allow it.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Karaoké</span>
    </div>
    <div class="card-body">
      <p>Chantez avec une chanson : les paroles sont mises en valeur en rythme avec la musique. Vous pouvez aussi chanter avec
        d’autres personnes, sur plusieurs appareils, en démarrant au même moment.</p>
      <dl class="mb-0">
        <dt>Lecture</dt>
        <dd>Appuyez sur <strong>Lecture</strong> pour démarrer la musique et sur <strong>Pause</strong> pour l’arrêter ;
          <strong>Recommencer</strong> revient au début. Les paroles suivent la musique ligne par ligne, et mot par mot quand le
          fichier de paroles donne le minutage des mots.</dd>
        <dt>Chanter ensemble</dt>
        <dd>Cochez <strong>Synchronisé</strong> pour rejoindre les autres personnes qui ont ouvert la même chanson. Le nombre de
          clients connectés est affiché. Un client qui n’a donné aucun signe depuis 10 secondes est considéré comme parti.</dd>
        <dt>Hôte</dt>
        <dd>La première personne qui rejoint une chanson en est l’hôte. Seul l’hôte peut appuyer sur <strong>Lancer la lecture
          pour tous</strong> : après un compte à rebours de 5 secondes, la musique démarre au même moment sur tous les appareils.
          Les autres lisent « En attente du lancement par l’hôte… ». Le même bouton arrête ensuite la lecture pour tous.</dd>
        <dt>Problèmes</dt>
        <dd>Si le fichier de paroles de la chanson est introuvable ou illisible, un message l’explique et vous ramène à la page
          précédente après 10 secondes. Si le navigateur bloque le son, cliquez sur la page pour l’autoriser.</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Karaoke</span>
    </div>
    <div class="card-body">
      <p>Śpiewaj razem z piosenką: tekst jest wyróżniany w rytm muzyki. Możesz też śpiewać razem z innymi osobami, na kilku
        urządzeniach, zaczynając w tym samym momencie.</p>
      <dl class="mb-0">
        <dt>Odtwarzanie</dt>
        <dd>Naciśnij <strong>Odtwórz</strong>, aby włączyć muzykę, i <strong>Pauza</strong>, aby ją zatrzymać; <strong>Zacznij
          od nowa</strong> wraca na początek. Tekst podąża za muzyką wiersz po wierszu, a słowo po słowie, gdy plik z tekstem
          podaje czas słów.</dd>
        <dt>Śpiewanie razem</dt>
        <dd>Zaznacz <strong>Zsynchronizowane</strong>, aby dołączyć do innych osób, które otworzyły tę samą piosenkę.
          Wyświetlana jest liczba połączonych klientów. Klient, który nie dał znaku od 10 sekund, jest uznawany za
          rozłączonego.</dd>
        <dt>Gospodarz</dt>
        <dd>Pierwsza osoba, która dołącza do piosenki, jest jej gospodarzem. Tylko gospodarz może nacisnąć <strong>Uruchom
          odtwarzanie dla wszystkich</strong>: po odliczaniu 5 sekund muzyka startuje w tym samym momencie na wszystkich
          urządzeniach. Pozostali widzą „Oczekiwanie na uruchomienie przez gospodarza…”. Ten sam przycisk zatrzymuje potem
          odtwarzanie dla wszystkich.</dd>
        <dt>Problemy</dt>
        <dd>Jeśli plik z tekstem piosenki nie zostanie znaleziony lub odczytany, komunikat wyjaśnia to i po 10 sekundach wraca
          do poprzedniej strony. Jeśli przeglądarka blokuje dźwięk, kliknij stronę, aby go zezwolić.</dd>
      </dl>
    </div>
  </div>
</div>');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.KaraokeController.play',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">none (isAnybody)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Karaoke page of a song: the lyrics are highlighted in time with the music, alone or in sync with other
        people.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>song</code> (in the URL): name of the song, made of letters, digits and underscores. A name with
        another character does not match the route (page not found). The song is made of two files of the folder
        <code>data/media/karaoke</code>: <code>&lt;song&gt;.lrc</code> (the lyrics) and <code>&lt;song&gt;.mp3</code> (the
        audio).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>The lyrics file is read and parsed: the metadata <code>[ti:]</code> (title) and <code>[ar:]</code>
        (artist), and the lines <code>[mm:ss.xx]text</code>, with the optional timing of each word
        <code>&lt;mm:ss.xx&gt;word</code>. Lines are sorted by time.</li><li>An HTML page with the title (&ldquo;Untitled&rdquo;
        if the file has none), the artist (&ldquo;Unknown artist&rdquo;), the lyrics, the audio player loaded from
        <a href="/routes/help/KaraokeController::files">/game/karaoke/files/&lt;song&gt;</a> and the buttons Play / Pause,
        Restart, the &ldquo;Synchronized&rdquo; box, the number of connected clients and the button to start the playback for
        everyone.</li><li>The synchronization is done by script, with the
        <a href="/routes/help/KaraokeApi::handleApiRequest">karaoke API</a>; the identifier of the client is the PHP session. The
        navbar shows the icon of the <a href="/game/karaoke/help">contextual help</a>
        (<code>/game/karaoke/&lt;song&gt;/help</code>).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the lyrics file does not exist, cannot be read or cannot be read completely, an information page
        explains the problem and returns to the previous page after 10 seconds.</li><li>The page does not check that the audio
        file exists: without it the lyrics are shown but the player cannot play.</li><li>The page needs JavaScript; without it
        only the title and the artist are displayed.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::playHelp">Help of the karaoke page
        (/game/karaoke/…/help)</a></li><li><a href="/routes/help/KaraokeController::files">Audio file of a song
        (/game/karaoke/files/…)</a></li><li><a href="/routes/help/KaraokeApi::handleApiRequest">Synchronization
        (/api/karaoke)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Page de karaoké d’une chanson : les paroles sont mises en valeur en rythme avec la musique, seul ou en
        synchronisation avec d’autres personnes.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>song</code> (dans l’URL) : nom de la chanson, fait de lettres, de chiffres et de soulignés. Un nom
        avec un autre caractère ne correspond pas à la route (page introuvable). La chanson est faite de deux fichiers du dossier
        <code>data/media/karaoke</code> : <code>&lt;chanson&gt;.lrc</code> (les paroles) et <code>&lt;chanson&gt;.mp3</code>
        (l’audio).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Le fichier de paroles est lu et analysé : les métadonnées <code>[ti:]</code> (titre) et
        <code>[ar:]</code> (artiste), et les lignes <code>[mm:ss.xx]texte</code>, avec la minute facultative de chaque mot
        <code>&lt;mm:ss.xx&gt;mot</code>. Les lignes sont triées par temps.</li><li>Une page HTML avec le titre (« Sans titre » si
        le fichier n’en a pas), l’artiste (« Artiste inconnu »), les paroles, le lecteur audio chargé depuis
        <a href="/routes/help/KaraokeController::files">/game/karaoke/files/&lt;chanson&gt;</a> et les boutons Lecture / Pause,
        Recommencer, la case « Synchronisé », le nombre de clients connectés et le bouton de lancement de la lecture pour
        tous.</li><li>La synchronisation est faite par script, avec l’<a href="/routes/help/KaraokeApi::handleApiRequest">API du
        karaoké</a> ; l’identifiant du client est la session PHP. La barre de navigation affiche l’icône de l’aide contextuelle
        (<code>/game/karaoke/&lt;chanson&gt;/help</code>).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si le fichier de paroles n’existe pas, ne peut pas être lu ou ne peut pas être lu entièrement, une
        page d’information explique le problème et revient à la page précédente après 10 secondes.</li><li>La page ne vérifie pas
        que le fichier audio existe : sans lui, les paroles s’affichent mais le lecteur ne peut pas jouer.</li><li>La page a
        besoin de JavaScript ; sans lui, seuls le titre et l’artiste sont affichés.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::playHelp">Aide de la page de karaoké
        (/game/karaoke/…/help)</a></li><li><a href="/routes/help/KaraokeController::files">Fichier audio d’une chanson
        (/game/karaoke/files/…)</a></li><li><a href="/routes/help/KaraokeApi::handleApiRequest">Synchronisation
        (/api/karaoke)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">brak (isAnybody)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Strona karaoke piosenki: tekst jest wyróżniany w rytm muzyki, samodzielnie lub zsynchronizowany z innymi
        osobami.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>song</code> (w adresie URL): nazwa piosenki, z liter, cyfr i podkreśliń. Nazwa z innym znakiem nie
        pasuje do trasy (nie znaleziono strony). Piosenka składa się z dwóch plików folderu <code>data/media/karaoke</code>:
        <code>&lt;piosenka&gt;.lrc</code> (tekst) i <code>&lt;piosenka&gt;.mp3</code> (dźwięk).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Plik z tekstem jest odczytywany i analizowany: metadane <code>[ti:]</code> (tytuł) i
        <code>[ar:]</code> (wykonawca) oraz wiersze <code>[mm:ss.xx]tekst</code> z opcjonalnym czasem każdego słowa
        <code>&lt;mm:ss.xx&gt;słowo</code>. Wiersze są sortowane według czasu.</li><li>Strona HTML z tytułem („Bez tytułu”, jeśli
        plik go nie ma), wykonawcą („Nieznany wykonawca”), tekstem, odtwarzaczem audio ładowanym z
        <a href="/routes/help/KaraokeController::files">/game/karaoke/files/&lt;piosenka&gt;</a> oraz przyciskami Odtwórz / Pauza,
        Zacznij od nowa, polem „Zsynchronizowane”, liczbą połączonych klientów i przyciskiem uruchamiania odtwarzania dla
        wszystkich.</li><li>Synchronizacja odbywa się skryptem, za pomocą <a href="/routes/help/KaraokeApi::handleApiRequest">API
        karaoke</a>; identyfikatorem klienta jest sesja PHP. Pasek nawigacji pokazuje ikonę pomocy kontekstowej
        (<code>/game/karaoke/&lt;piosenka&gt;/help</code>).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli plik z tekstem nie istnieje, nie można go odczytać lub nie można go odczytać w całości, strona
        informacyjna wyjaśnia problem i wraca do poprzedniej strony po 10 sekundach.</li><li>Strona nie sprawdza, czy plik audio
        istnieje: bez niego tekst jest wyświetlany, ale odtwarzacz nie może grać.</li><li>Strona wymaga JavaScriptu; bez niego
        wyświetlane są tylko tytuł i wykonawca.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::playHelp">Pomoc strony karaoke
        (/game/karaoke/…/help)</a></li><li><a href="/routes/help/KaraokeController::files">Plik audio piosenki
        (/game/karaoke/files/…)</a></li><li><a href="/routes/help/KaraokeApi::handleApiRequest">Synchronizacja
        (/api/karaoke)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.KaraokeController.files',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">MP3 audio</span>
        <span class="badge bg-secondary">none (isAnybody)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Sends the audio file of a song to the player of the karaoke page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>name</code> (in the URL): name of the song, made of letters, digits and underscores; the file sent
        is <code>data/media/karaoke/&lt;name&gt;.mp3</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">The content of the file, with its type found from the file, its length and the header <code>Accept-Ranges:
        bytes</code>. The file is sent in one piece.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If the file does not exist or cannot be read, the route answers <em>400 Bad Request</em> with the
        text &ldquo;Files &lt;name&gt; not found&rdquo;.</li><li>Although the header announces byte ranges, a request for a part
        of the file (<code>Range</code>) is not handled: the whole file is always sent, which can limit jumping in the audio in
        some browsers.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Karaoke page (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">audio MP3</span>
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Envoie le fichier audio d’une chanson au lecteur de la page de karaoké.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>name</code> (dans l’URL) : nom de la chanson, fait de lettres, de chiffres et de soulignés ; le
        fichier envoyé est <code>data/media/karaoke/&lt;nom&gt;.mp3</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Le contenu du fichier, avec son type déduit du fichier, sa longueur et l’en-tête <code>Accept-Ranges:
        bytes</code>. Le fichier est envoyé d’un seul tenant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si le fichier n’existe pas ou ne peut pas être lu, la route répond <em>400 Requête incorrecte</em>
        avec le texte « Files &lt;nom&gt; not found ».</li><li>Bien que l’en-tête annonce des plages d’octets, une demande d’une
        partie du fichier (<code>Range</code>) n’est pas gérée : le fichier entier est toujours envoyé, ce qui peut limiter les
        sauts dans l’audio avec certains navigateurs.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Page de karaoké (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">audio MP3</span>
        <span class="badge bg-secondary">brak (isAnybody)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wysyła plik audio piosenki do odtwarzacza strony karaoke.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>name</code> (w adresie URL): nazwa piosenki, z liter, cyfr i podkreśliń; wysyłany plik to
        <code>data/media/karaoke/&lt;nazwa&gt;.mp3</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Zawartość pliku z typem ustalonym na podstawie pliku, jego długością i nagłówkiem <code>Accept-Ranges:
        bytes</code>. Plik jest wysyłany w całości.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli plik nie istnieje lub nie można go odczytać, trasa odpowiada <em>400 Bad Request</em> z tekstem
        „Files &lt;nazwa&gt; not found”.</li><li>Chociaż nagłówek zapowiada zakresy bajtów, żądanie części pliku
        (<code>Range</code>) nie jest obsługiwane: zawsze wysyłany jest cały plik, co w niektórych przeglądarkach może ograniczać
        przeskakiwanie w dźwięku.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Strona karaoke (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.KaraokeController.playHelp',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">none (isAnybody)</span>
        <span class="badge bg-success">read-only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Shows the contextual help article of the karaoke pages, in the language of the current user. The same
        article serves all the songs.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>song</code> (in the URL): name of the song of the page that opened the help; it is not used, the
        article is the same for all the songs.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/game/karaoke</code> and a back button
        that returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Karaoke page (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Affiche l’article d’aide contextuelle des pages de karaoké, dans la langue de l’utilisateur courant. Le
        même article sert toutes les chansons.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>song</code> (dans l’URL) : nom de la chanson de la page qui a ouvert l’aide ; il n’est pas utilisé,
        l’article est le même pour toutes les chansons.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/game/karaoke</code> et un bouton de
        retour vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Page de karaoké (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">brak (isAnybody)</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej stron karaoke w języku bieżącego użytkownika. Ten sam artykuł służy
        wszystkim piosenkom.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>song</code> (w adresie URL): nazwa piosenki ze strony, która otworzyła pomoc; nie jest używana,
        artykuł jest taki sam dla wszystkich piosenek.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/game/karaoke</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Strona karaoke (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.KaraokeApi.handleApiRequest',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">none (isAnybody)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Synchronizes the clients that sing the same song: who is connected, who is the host, and the start of the
        playback at the same moment for everybody.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is checked. Only the host of a song
        can start the countdown (otherwise a JSON <em>403</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string <code>songId</code> (required): the song. <code>clientId</code> (required): the
        identifier of the client, the PHP session.</li><li><code>action</code>: <code>register</code> (join the song),
        <code>heartbeat</code> (stay connected), <code>getStatus</code> (state of the session), <code>startCountdown</code> (host
        only), <code>disconnect</code> (leave) or <code>cleanup</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>A JSON answer with the server time (<code>serverTime</code>) and, according to the action:
        <code>isHost</code> and <code>clientsCount</code> for <code>register</code>; <code>status</code> (<code>waiting</code> or
        <code>countdown</code>), <code>hasActiveSession</code>, <code>countdownStart</code> and <code>playStartTime</code> for
        <code>getStatus</code>.</li><li>The first client to join a song becomes its host. <code>startCountdown</code> sets the
        start of the playback 5 seconds later, for all the clients; <code>disconnect</code> removes the client and deletes the
        session when nobody is left.</li><li>Sessions and clients are kept in the database; at each call, the clients that have
        not given a heartbeat for 10 seconds are removed.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>A JSON <em>400 Bad Request</em> answers a missing <code>songId</code> (&ldquo;Song ID
        required&rdquo;), a missing <code>clientId</code> (&ldquo;Client ID required&rdquo;), an unknown action (&ldquo;Invalid
        action&rdquo;) and <code>startCountdown</code> on a song without session (&ldquo;Session not found&rdquo;).</li><li>The
        action <code>cleanup</code> deletes all the sessions and all the clients, whatever the song, and no authorization is
        required to call it.</li><li>All the actions are called with the GET method, including those that write in the
        database.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Karaoke page (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Aide de la route</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Synchronise les clients qui chantent la même chanson : qui est connecté, qui est l’hôte, et le départ de
        la lecture au même moment pour tout le monde.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est vérifiée. Seul l’hôte d’une
        chanson peut lancer le compte à rebours (sinon un JSON <em>403</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête <code>songId</code> (obligatoire) : la chanson. <code>clientId</code>
        (obligatoire) : l’identifiant du client, la session PHP.</li><li><code>action</code> : <code>register</code> (rejoindre la
        chanson), <code>heartbeat</code> (rester connecté), <code>getStatus</code> (état de la session),
        <code>startCountdown</code> (hôte seulement), <code>disconnect</code> (partir) ou <code>cleanup</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une réponse JSON avec l’heure du serveur (<code>serverTime</code>) et, selon l’action :
        <code>isHost</code> et <code>clientsCount</code> pour <code>register</code> ; <code>status</code> (<code>waiting</code> ou
        <code>countdown</code>), <code>hasActiveSession</code>, <code>countdownStart</code> et <code>playStartTime</code> pour
        <code>getStatus</code>.</li><li>Le premier client qui rejoint une chanson en devient l’hôte. <code>startCountdown</code>
        fixe le départ de la lecture 5 secondes plus tard, pour tous les clients ; <code>disconnect</code> retire le client et
        supprime la session quand il ne reste personne.</li><li>Les sessions et les clients sont conservés dans la base de
        données ; à chaque appel, les clients qui n’ont pas donné de signe de vie depuis 10 secondes sont retirés.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Un JSON <em>400 Requête incorrecte</em> répond à un <code>songId</code> absent (« Song ID
        required »), un <code>clientId</code> absent (« Client ID required »), une action inconnue (« Invalid action ») et à
        <code>startCountdown</code> sur une chanson sans session (« Session not found »).</li><li>L’action <code>cleanup</code>
        supprime toutes les sessions et tous les clients, quelle que soit la chanson, et aucune autorisation n’est requise pour
        l’appeler.</li><li>Toutes les actions sont appelées avec la méthode GET, y compris celles qui écrivent dans la base de
        données.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Page de karaoké (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Pomoc trasy</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">JSON</span>
        <span class="badge bg-secondary">brak (isAnybody)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Synchronizuje klientów śpiewających tę samą piosenkę: kto jest połączony, kto jest gospodarzem i start
        odtwarzania w tym samym momencie dla wszystkich.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest sprawdzane żadne uprawnienie. Tylko gospodarz
        piosenki może uruchomić odliczanie (w przeciwnym razie JSON <em>403</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Parametr zapytania <code>songId</code> (wymagany): piosenka. <code>clientId</code> (wymagany):
        identyfikator klienta, sesja PHP.</li><li><code>action</code>: <code>register</code> (dołączenie do piosenki),
        <code>heartbeat</code> (pozostanie połączonym), <code>getStatus</code> (stan sesji), <code>startCountdown</code> (tylko
        gospodarz), <code>disconnect</code> (wyjście) lub <code>cleanup</code>.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Odpowiedź JSON z czasem serwera (<code>serverTime</code>) i, zależnie od akcji: <code>isHost</code> i
        <code>clientsCount</code> dla <code>register</code>; <code>status</code> (<code>waiting</code> lub
        <code>countdown</code>), <code>hasActiveSession</code>, <code>countdownStart</code> i <code>playStartTime</code> dla
        <code>getStatus</code>.</li><li>Pierwszy klient dołączający do piosenki zostaje jej gospodarzem.
        <code>startCountdown</code> ustala start odtwarzania 5 sekund później dla wszystkich klientów; <code>disconnect</code>
        usuwa klienta i usuwa sesję, gdy nikogo nie ma.</li><li>Sesje i klienci są przechowywani w bazie danych; przy każdym
        wywołaniu usuwani są klienci, którzy nie dali znaku życia od 10 sekund.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>JSON <em>400 Bad Request</em> odpowiada na brakujący <code>songId</code> („Song ID required”),
        brakujący <code>clientId</code> („Client ID required”), nieznaną akcję („Invalid action”) i <code>startCountdown</code>
        dla piosenki bez sesji („Session not found”).</li><li>Akcja <code>cleanup</code> usuwa wszystkie sesje i wszystkich
        klientów, niezależnie od piosenki, a jej wywołanie nie wymaga żadnego uprawnienia.</li><li>Wszystkie akcje są wywoływane
        metodą GET, również te, które zapisują w bazie danych.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/KaraokeController::play">Strona karaoke (/game/karaoke/…)</a></li></ul>
    </div>
  </div>
</div>');

-- Export of the volunteer hours of the connected member (ODS)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('volunteer_hours.export',
    'Export (ODS)', 'Exporter (ODS)', 'Eksportuj (ODS)'),
('volunteer_hours.export.sheet_name',
    'Volunteer hours', 'Heures de bénévolat', 'Godziny wolontariatu'),
('volunteer_hours.export.default_file_name',
    'volunteer-hours', 'heures-benevolat', 'godziny-wolontariatu'),
('volunteer_hours.export.column.date',
    'Date', 'Date', 'Data'),
('volunteer_hours.export.column.event',
    'Event', 'Événement', 'Wydarzenie'),
('volunteer_hours.export.column.location',
    'Location', 'Lieu', 'Miejsce'),
('volunteer_hours.export.column.hours',
    'Hours', 'Durée (heures)', 'Godziny'),
('designer.routes.help.UserVolunteerHoursController.export',
    'Downloads the volunteer hours of the connected member as an ODS file.',
    'Télécharge les heures de bénévolat du membre connecté dans un fichier ODS.',
    'Pobiera godziny wolontariatu zalogowanego członka w pliku ODS.');

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('volunteer_hours.export.column.km',
    'Km', 'Km', 'Km'),
('volunteer_hours.export.fill_in',
    'fill in these cells', 'compléter ces cellules', 'uzupełnij te komórki'),
('volunteer_hours.export.rates',
    'Hourly rate / refund per km', 'Prix horaire / remboursement par km', 'Stawka godzinowa / zwrot za km');
SQL);

        return 128;
    }
}
