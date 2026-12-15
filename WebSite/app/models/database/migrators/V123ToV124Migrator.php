<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V123ToV124Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Contextual help of the astronomy page
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('Help_/astronomy',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Astronomy</span>
    </div>
    <div class="card-body">
      <p>This page gives the rise and set times of the Sun, the Moon and the planets visible to the naked eye for your location,
        and shows where they are in the sky.</p>
      <dl class="mb-0">
        <dt>Location</dt>
        <dd>Type a name, a latitude and a longitude, then press <strong>Save</strong>, or press <strong>Use my location</strong>
          to let your browser find where you are (it asks your permission, and your place is then named &ldquo;My
          position&rdquo;). Latitude goes from -90 to 90 and longitude from -180 to 180; otherwise &ldquo;Invalid
          coordinates&rdquo; is shown and the previous location is kept. Without a saved location, the page uses Paris.</dd>
        <dt>Where it is kept</dt>
        <dd>The location is stored in a cookie of this browser for one year. Nothing is stored on the server, and another
          browser or another device starts again with Paris.</dd>
        <dt>Day</dt>
        <dd>The badge in the title of the rise and set table shows the day. Click it to choose another day: the page reloads
          with the day in its address, so it can be bookmarked. Saving a location brings you back to today.</dd>
        <dt>Rise and set</dt>
        <dd>One row per body, with its rise time, its set time and whether it is above the horizon right now. A dash replaces a
          time when there is none within the 24 hours that follow midnight of the chosen day, for example near the poles. Times
          are in the time zone of your browser.</dd>
        <dt>Position in the sky</dt>
        <dd>The sky is seen looking south: East on the left, West on the right, the horizon at the bottom. Move the
          <strong>Time</strong> slider to see the bodies move during the day; it starts at the current time. The height of a body
          is its altitude and its horizontal position its azimuth, counted from the South (0&deg;) towards the West. Hover a body
          to read both values; the bodies more than 5&deg; below the horizon are hidden.</dd>
        <dt>Visible to the naked eye</dt>
        <dd>For the time of the slider: the altitude and the azimuth of each body, its magnitude (the lower the number, the
          brighter the body) and its illumination, the part of its disc that is lit (not given for the Sun).</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Astronomie</span>
    </div>
    <div class="card-body">
      <p>Cette page donne les heures de lever et de coucher du Soleil, de la Lune et des planètes visibles à l’œil nu pour votre
        localisation, et montre où ils sont dans le ciel.</p>
      <dl class="mb-0">
        <dt>Localisation</dt>
        <dd>Saisissez un nom, une latitude et une longitude, puis appuyez sur <strong>Enregistrer</strong>, ou appuyez sur
          <strong>Utiliser ma position</strong> pour que votre navigateur trouve où vous êtes (il demande votre autorisation, et
          votre lieu s’appelle alors « Ma position »). La latitude va de -90 à 90 et la longitude de -180 à 180 ; sinon
          « Coordonnées invalides » s’affiche et la localisation précédente est conservée. Sans localisation enregistrée, la page
          utilise Paris.</dd>
        <dt>Où elle est conservée</dt>
        <dd>La localisation est stockée dans un cookie de ce navigateur pendant un an. Rien n’est enregistré sur le serveur, et
          un autre navigateur ou un autre appareil repart de Paris.</dd>
        <dt>Jour</dt>
        <dd>Le badge dans le titre du tableau des lever et coucher indique le jour. Cliquez dessus pour en choisir un autre : la
          page se recharge avec le jour dans son adresse, ce qui permet de la mettre en favori. Enregistrer une localisation vous
          ramène à aujourd’hui.</dd>
        <dt>Lever et coucher</dt>
        <dd>Une ligne par astre, avec son heure de lever, son heure de coucher et s’il est au-dessus de l’horizon en ce moment.
          Un tiret remplace une heure quand il n’y en a pas dans les 24 heures qui suivent minuit du jour choisi, par exemple près
          des pôles. Les heures sont celles du fuseau horaire de votre navigateur.</dd>
        <dt>Position dans le ciel</dt>
        <dd>Le ciel est vu en regardant vers le sud : l’Est à gauche, l’Ouest à droite, l’horizon en bas. Déplacez le curseur
          <strong>Heure</strong> pour voir les astres bouger dans la journée ; il démarre à l’heure actuelle. La hauteur d’un
          astre est son altitude et sa position horizontale son azimut, compté depuis le Sud (0&deg;) vers l’Ouest. Survolez un
          astre pour lire les deux valeurs ; les astres à plus de 5&deg; sous l’horizon sont masqués.</dd>
        <dt>Visible à l’œil nu</dt>
        <dd>Pour l’heure du curseur : l’altitude et l’azimut de chaque astre, sa magnitude (plus le nombre est petit, plus
          l’astre est brillant) et son illumination, la part de son disque qui est éclairée (non donnée pour le Soleil).</dd>
      </dl>
    </div>
  </div>
</div>',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Astronomia</span>
    </div>
    <div class="card-body">
      <p>Ta strona podaje godziny wschodu i zachodu Słońca, Księżyca i planet widocznych gołym okiem dla Twojej lokalizacji oraz
        pokazuje, gdzie znajdują się na niebie.</p>
      <dl class="mb-0">
        <dt>Lokalizacja</dt>
        <dd>Wpisz nazwę, szerokość i długość geograficzną, a potem naciśnij <strong>Zapisz</strong>, albo naciśnij <strong>Użyj
          mojej lokalizacji</strong>, aby przeglądarka ustali, gdzie jesteś (poprosi o zgodę, a Twoje miejsce otrzyma nazwę „Moja
          pozycja”). Szerokość mieści się w zakresie od -90 do 90, a długość od -180 do 180; w przeciwnym razie wyświetlane jest
          „Nieprawidłowe współrzędne”, a poprzednia lokalizacja zostaje zachowana. Bez zapisanej lokalizacji strona używa
          Paryża.</dd>
        <dt>Gdzie jest przechowywana</dt>
        <dd>Lokalizacja jest zapisywana w pliku cookie tej przeglądarki na rok. Nic nie jest zapisywane na serwerze, a inna
          przeglądarka lub inne urządzenie zaczyna od Paryża.</dd>
        <dt>Dzień</dt>
        <dd>Plakietka w tytule tabeli wschodów i zachodów pokazuje dzień. Kliknij ją, aby wybrać inny: strona przeładowuje się z
          dniem w adresie, więc można ją dodać do zakładek. Zapisanie lokalizacji wraca do dzisiaj.</dd>
        <dt>Wschód i zachód</dt>
        <dd>Jeden wiersz na ciało, z godziną wschodu, godziną zachodu i informacją, czy jest teraz nad horyzontem. Myślnik
          zastępuje godzinę, gdy nie ma jej w ciągu 24 godzin od północy wybranego dnia, na przykład w pobliżu biegunów. Godziny
          podane są w strefie czasowej Twojej przeglądarki.</dd>
        <dt>Pozycja na niebie</dt>
        <dd>Niebo jest widziane z patrzeniem na południe: wschód po lewej, zachód po prawej, horyzont na dole. Przesuń suwak
          <strong>Czas</strong>, aby zobaczyć, jak ciała poruszają się w ciągu dnia; zaczyna od bieżącej godziny. Wysokość ciała
          to jego wysokość nad horyzontem, a położenie poziome to azymut liczony od południa (0&deg;) w kierunku zachodu. Najedź
          na ciało, aby odczytać obie wartości; ciała położone ponad 5&deg; poniżej horyzontu są ukryte.</dd>
        <dt>Widoczne gołym okiem</dt>
        <dd>Dla godziny z suwaka: wysokość i azymut każdego ciała, jego jasność (im mniejsza liczba, tym jajaśniejsze ciało)
          oraz oświetlenie, czyli część jego tarczy, która jest oświetlona (nie podawane dla Słońca).</dd>
      </dl>
    </div>
  </div>
</div>');

-- Route help texts of the AstronomyController routes (uniform template)
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('designer.routes.help.AstronomyController.show',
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
      <p class="mb-0">Page that gives the rise and set times of the Sun, the Moon and the naked-eye planets for a location and a
        day, and shows where they are in the sky.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Query string <code>date</code> (optional): the day, written <code>YYYY-MM-DD</code>. A missing or
        badly written value is replaced by today.</li><li>Query string <code>saved</code> (optional): <code>1</code> or
        <code>0</code>, added by the redirection that follows the saving of the location, to show a success or an error
        banner.</li><li>The location is not a parameter: it is read from the <code>astro_location</code> cookie of the browser
        (latitude, longitude and name).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>An HTML page in the games layout, entry &ldquo;Astronomy&rdquo; of the sidebar. The server only
        supplies the location, the day and the translated texts; the positions are computed in the browser with the Astronomy
        Engine library, loaded from a content delivery network.</li><li>Four blocks: the location form, the rise and set table of
        the day, the animated sky with a time slider, and the details of the naked-eye planets (altitude, azimuth, magnitude,
        illumination).</li><li>Times are displayed in the time zone of the browser, not in the one of the chosen
        location.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>Without a valid cookie, the location is Paris (latitude 48.8566, longitude 2.3522).</li><li>A dash
        replaces a rise or a set time when the body does not rise or set within the 24 hours that follow midnight of the chosen
        day (for example near the poles).</li><li>The column &ldquo;Visible&rdquo; tells whether the body is above the horizon at
        the moment the page is opened, whatever the chosen day.</li><li>The page needs JavaScript and access to the library:
        without them the tables stay empty.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::showHelp">Help of the astronomy page
        (/astronomy/help)</a></li><li><a href="/routes/help/AstronomyController::saveLocation">Save the location (POST
        /astronomy/save)</a></li></ul>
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
      <p class="mb-0">Page qui donne les heures de lever et de coucher du Soleil, de la Lune et des planètes visibles à l’œil nu
        pour une localisation et un jour, et montre où ils sont dans le ciel.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Chaîne de requête <code>date</code> (facultatif) : le jour, écrit <code>AAAA-MM-JJ</code>. Une valeur
        absente ou mal écrite est remplacée par aujourd’hui.</li><li>Chaîne de requête <code>saved</code> (facultatif) :
        <code>1</code> ou <code>0</code>, ajouté par la redirection qui suit l’enregistrement de la localisation, pour afficher un
        bandeau de succès ou d’erreur.</li><li>La localisation n’est pas un paramètre : elle est lue dans le cookie
        <code>astro_location</code> du navigateur (latitude, longitude et nom).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Une page HTML dans la mise en page des jeux, entrée « Astronomie » du menu latéral. Le serveur
        fournit seulement la localisation, le jour et les textes traduits ; les positions sont calculées dans le navigateur avec
        la bibliothèque Astronomy Engine, chargée depuis un réseau de diffusion de contenu.</li><li>Quatre blocs : le formulaire
        de localisation, le tableau des lever et coucher du jour, le ciel animé avec un curseur d’heure, et le détail des planètes
        visibles à l’œil nu (altitude, azimut, magnitude, illumination).</li><li>Les heures sont affichées dans le fuseau horaire
        du navigateur, pas dans celui de la localisation choisie.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Sans cookie valide, la localisation est Paris (latitude 48,8566, longitude 2,3522).</li><li>Un tiret
        remplace une heure de lever ou de coucher quand l’astre ne se lève pas ou ne se couche pas dans les 24 heures qui suivent
        minuit du jour choisi (par exemple près des pôles).</li><li>La colonne « Visible » indique si l’astre est au-dessus de
        l’horizon au moment où la page est ouverte, quel que soit le jour choisi.</li><li>La page a besoin de JavaScript et de
        l’accès à la bibliothèque : sans eux, les tableaux restent vides.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::showHelp">Aide de la page d’astronomie
        (/astronomy/help)</a></li><li><a href="/routes/help/AstronomyController::saveLocation">Enregistrer la localisation (POST
        /astronomy/save)</a></li></ul>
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
      <p class="mb-0">Strona podająca godziny wschodu i zachodu Słońca, Księżyca i planet widocznych gołym okiem dla wybranej
        lokalizacji i dnia oraz pokazująca, gdzie znajdują się na niebie.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Parametr zapytania <code>date</code> (opcjonalny): dzień w formacie <code>RRRR-MM-DD</code>.
        Brakująca lub błędnie zapisana wartość jest zastępowana dzisiejszą datą.</li><li>Parametr zapytania <code>saved</code>
        (opcjonalny): <code>1</code> lub <code>0</code>, dodawany przez przekierowanie po zapisaniu lokalizacji, aby pokazać pasek
        powodzenia lub błędu.</li><li>Lokalizacja nie jest parametrem: jest odczytywana z pliku cookie <code>astro_location</code>
        przeglądarki (szerokość, długość geograficzna i nazwa).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Strona HTML w układzie gier, pozycja „Astronomia” w menu bocznym. Serwer dostarcza tylko lokalizację,
        dzień i przetłumaczone teksty; pozycje są obliczane w przeglądarce za pomocą biblioteki Astronomy Engine, ładowanej z
        sieci dostarczania treści.</li><li>Cztery bloki: formularz lokalizacji, tabela wschodów i zachodów dnia, animowane niebo z
        suwakiem godziny oraz szczegóły planet widocznych gołym okiem (wysokość, azymut, jasność, oświetlenie).</li><li>Godziny są
        wyświetlane w strefie czasowej przeglądarki, a nie w strefie wybranej lokalizacji.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Bez prawidłowego pliku cookie lokalizacją jest Paryż (szerokość 48,8566, długość
        2,3522).</li><li>Myślnik zastępuje godzinę wschodu lub zachodu, gdy ciało nie wschodzi lub nie zachodzi w ciągu 24 godzin
        od północy wybranego dnia (na przykład w pobliżu biegunów).</li><li>Kolumna „Widoczny” pokazuje, czy ciało jest nad
        horyzontem w chwili otwarcia strony, niezależnie od wybranego dnia.</li><li>Strona wymaga JavaScriptu i dostępu do
        biblioteki: bez nich tabele pozostają puste.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::showHelp">Pomoc strony astronomii
        (/astronomy/help)</a></li><li><a href="/routes/help/AstronomyController::saveLocation">Zapisz lokalizację (POST
        /astronomy/save)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.AstronomyController.saveLocation',
    '<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">redirect</span>
        <span class="badge bg-secondary">none (isAnybody)</span>
        <span class="badge bg-success">update</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the location chosen on the astronomy page in a cookie of the browser, then returns to the page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: the route checks no authorization, only the method
        (POST only, otherwise <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <ul class="mb-0"><li>Form field <code>lat</code>: latitude, a number from -90 to 90 (required).</li><li>Form field
        <code>lng</code>: longitude, a number from -180 to 180 (required).</li><li>Form field <code>name</code>: name of the
        place, cleaned by the name filter of the application and cut to 100 characters (optional).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <ul class="mb-0"><li>When both coordinates are valid, the cookie <code>astro_location</code> is written with the latitude
        and the longitude rounded to 5 decimals and the name. It lasts one year, is sent only over HTTPS, is limited to the same
        site and can be read by the JavaScript of the page. Nothing is stored on the server.</li><li>The browser is then
        redirected to <code>/astronomy?saved=1</code>, which shows &ldquo;Location saved.&rdquo;.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <ul class="mb-0"><li>If a coordinate is missing, not a number or out of range, the cookie is left as it is and the browser
        is redirected to <code>/astronomy?saved=0</code>, which shows &ldquo;Invalid coordinates&rdquo;.</li><li>The day chosen on
        the page is not kept: the redirection goes back to today.</li><li>On a site served over plain HTTP the browser may refuse
        the cookie, because it is marked as secure; the page then keeps showing the previous location.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::show">Astronomy page (/astronomy)</a></li></ul>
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
        <span class="badge bg-info text-dark">redirection</span>
        <span class="badge bg-secondary">aucune (isAnybody)</span>
        <span class="badge bg-success">mise à jour</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre dans un cookie du navigateur la localisation choisie sur la page d’astronomie, puis revient à
        la page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : la route ne vérifie aucune autorisation, seulement la
        méthode (POST uniquement, sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <ul class="mb-0"><li>Champ de formulaire <code>lat</code> : latitude, un nombre de -90 à 90 (obligatoire).</li><li>Champ
        de formulaire <code>lng</code> : longitude, un nombre de -180 à 180 (obligatoire).</li><li>Champ de formulaire
        <code>name</code> : nom du lieu, nettoyé par le filtre de noms de l’application et coupé à 100 caractères
        (facultatif).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <ul class="mb-0"><li>Quand les deux coordonnées sont valides, le cookie <code>astro_location</code> est écrit avec la
        latitude et la longitude arrondies à 5 décimales et le nom. Il dure un an, n’est envoyé qu’en HTTPS, est limité au même
        site et peut être lu par le JavaScript de la page. Rien n’est enregistré sur le serveur.</li><li>Le navigateur est ensuite
        redirigé vers <code>/astronomy?saved=1</code>, qui affiche « Localisation enregistrée. ».</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <ul class="mb-0"><li>Si une coordonnée est absente, n’est pas un nombre ou est hors limites, le cookie reste tel quel et
        le navigateur est redirigé vers <code>/astronomy?saved=0</code>, qui affiche « Coordonnées invalides ».</li><li>Le jour
        choisi sur la page n’est pas conservé : la redirection revient à aujourd’hui.</li><li>Sur un site servi en HTTP simple, le
        navigateur peut refuser le cookie, car il est marqué comme sécurisé ; la page continue alors d’afficher la localisation
        précédente.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::show">Page d’astronomie (/astronomy)</a></li></ul>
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
        <span class="badge bg-info text-dark">przekierowanie</span>
        <span class="badge bg-secondary">brak (isAnybody)</span>
        <span class="badge bg-success">aktualizacja</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje w pliku cookie przeglądarki lokalizację wybraną na stronie astronomii, a następnie wraca do
        strony.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: trasa nie sprawdza żadnych uprawnień, tylko metodę (tylko
        POST, w przeciwnym razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <ul class="mb-0"><li>Pole formularza <code>lat</code>: szerokość geograficzna, liczba od -90 do 90
        (wymagane).</li><li>Pole formularza <code>lng</code>: długość geograficzna, liczba od -180 do 180 (wymagane).</li><li>Pole
        formularza <code>name</code>: nazwa miejsca, oczyszczona filtrem nazw aplikacji i skrócona do 100 znaków
        (opcjonalne).</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <ul class="mb-0"><li>Gdy obie współrzędne są prawidłowe, zapisywany jest plik cookie <code>astro_location</code> z
        szerokością i długością zaokrąglonymi do 5 miejsc po przecinku oraz nazwą. Trwa rok, jest wysyłany tylko przez HTTPS,
        ogranicza się do tej samej witryny i może być odczytany przez JavaScript strony. Nic nie jest zapisywane na
        serwerze.</li><li>Przeglądarka jest następnie przekierowywana do <code>/astronomy?saved=1</code>, co wyświetla
        „Lokalizacja została zapisana.”.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <ul class="mb-0"><li>Jeśli współrzędna jest brakująca, nie jest liczbą lub wykracza poza zakres, plik cookie pozostaje bez
        zmian, a przeglądarka jest przekierowywana do <code>/astronomy?saved=0</code>, co wyświetla „Nieprawidłowe
        współrzędne”.</li><li>Dzień wybrany na stronie nie jest zachowywany: przekierowanie wraca do dzisiaj.</li><li>W witrynie
        udostępnianej przez zwykły HTTP przeglądarka może odrzucić plik cookie, ponieważ jest oznaczony jako bezpieczny; strona
        nadal pokazuje wtedy poprzednią lokalizację.</li></ul>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::show">Strona astronomii (/astronomy)</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.AstronomyController.showHelp',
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
      <p class="mb-0">Shows the contextual help article of the page <code>/astronomy</code>, in the language of the current
        user.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Everybody, including a visitor who is not signed in: no authorization is required (GET only, otherwise
        <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None: no URL parameter, no query string, no form field is read by the server.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of the translation <code>Help_/astronomy</code> and a back button that
        returns to the previous page. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article does not exist in the current language, the message &ldquo;Help article not found&rdquo; is
        shown instead.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::show">Astronomy page (/astronomy)</a></li></ul>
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
      <p class="mb-0">Affiche l’article d’aide contextuelle de la page <code>/astronomy</code>, dans la langue de l’utilisateur
        courant.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, y compris un visiteur non connecté : aucune autorisation n’est requise (GET uniquement,
        sinon <em>405 Méthode non autorisée</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun : le serveur ne lit ni paramètre d’URL, ni chaîne de requête, ni champ de formulaire.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat et comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de la traduction <code>Help_/astronomy</code> et un bouton de retour
        vers la page précédente. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article n’existe pas dans la langue courante, le message « Article d’aide introuvable » est affiché à
        la place.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::show">Page d’astronomie (/astronomy)</a></li></ul>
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
      <p class="mb-0">Wyświetla artykuł pomocy kontekstowej strony <code>/astronomy</code> w języku bieżącego użytkownika.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Wszyscy, również niezalogowany odwiedzający: nie jest wymagane żadne uprawnienie (tylko GET, w przeciwnym
        razie <em>405 Method Not Allowed</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak: serwer nie odczytuje żadnego parametru URL, żadnych parametrów zapytania ani pól formularza.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem tłumaczenia <code>Help_/astronomy</code> i przyciskiem powrotu do
        poprzedniej strony. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli artykuł nie istnieje w bieżącym języku, wyświetlany jest komunikat „Nie znaleziono artykułu
        pomocy”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/AstronomyController::show">Strona astronomii (/astronomy)</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 124;
    }
}
