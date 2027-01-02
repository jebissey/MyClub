<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V157ToV158Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Exercise module: editor and player labels, page help and route help of ExerciseController
INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('exercise.add',
'Add an exercise',
'Ajouter un exercice',
'Dodaj ćwiczenie'),
('exercise.set.title',
'Set title',
'Titre de l’ensemble',
'Tytuł zestawu'),
('exercise.set.no_group',
'No group (everyone)',
'Aucun groupe (tout le monde)',
'Bez grupy (wszyscy)'),
('exercise.set.members_only',
'Reserved for club members',
'Réservé aux membres du club',
'Tylko dla członków klubu'),
('exercise.card.label',
'Exercise',
'Exercice',
'Ćwiczenie'),
('exercise.card.preparation',
'Preparation',
'Préparation',
'Przygotowanie'),
('exercise.card.up',
'Move up',
'Monter',
'W górę'),
('exercise.card.down',
'Move down',
'Descendre',
'W dół'),
('exercise.media.pick_image',
'Choose an image',
'Choisir une image',
'Wybierz obraz'),
('exercise.media.pick_sound',
'Choose a sound',
'Choisir un son',
'Wybierz dźwięk'),
('exercise.sound_duration',
'Duration:',
'Durée :',
'Czas trwania:'),
('exercise.play.start',
'Tap to start',
'Touchez pour commencer',
'Dotknij, aby rozpocząć'),
('exercise.play.tap',
'Tap to continue',
'Touchez pour continuer',
'Dotknij, aby kontynuować'),
('exercise.play.done',
'✅ Done!',
'✅ Terminé !',
'✅ Koniec!'),
('exercise.play.restart',
'Tap to start again',
'Touchez pour recommencer',
'Dotknij, aby zacząć od nowa'),
('exercise.play.empty',
'This set has no exercise yet.',
'Cet ensemble n’a pas encore d’exercice.',
'Ten zestaw nie ma jeszcze ćwiczeń.'),
('exercise.play.quit',
'Quit',
'Quitter',
'Zamknij'),
('Help_/exercises',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Exercises</span>
    </div>
    <div class="card-body">
      <p>This page lists the exercise sets you are allowed to see.</p>
      <dl class="mb-0">
        <dt>Who sees what</dt>
        <dd>Your own sets, those without a group and those of your groups. A visitor who is not signed in only sees the sets without
        a group and not reserved for members.</dd>
        <dt>Buttons</dt>
        <dd><i class="bi bi-eye"></i> plays the set. Exercise designers also have <i class="bi bi-pencil"></i> to edit their own
        sets and <strong>+</strong> to create one.</dd>
        <dt>Editing</dt>
        <dd>Title, detail, group and members restriction apply to the whole set. Add exercises one by one, then save.</dd>
      </dl>
    </div>
  </div>
</div>',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Exercices</span>
    </div>
    <div class="card-body">
      <p>Cette page liste les ensembles d’exercices que vous avez le droit de voir.</p>
      <dl class="mb-0">
        <dt>Qui voit quoi</dt>
        <dd>Vos propres ensembles, ceux sans groupe et ceux de vos groupes. Un visiteur non connecté ne voit que les ensembles sans
        groupe et non réservés aux membres.</dd>
        <dt>Boutons</dt>
        <dd><i class="bi bi-eye"></i> lance l’ensemble. Les concepteurs d’exercices ont aussi <i class="bi bi-pencil"></i> pour
        modifier leurs ensembles et <strong>+</strong> pour en créer un.</dd>
        <dt>Édition</dt>
        <dd>Titre, détail, groupe et restriction aux membres concernent tout l’ensemble. Ajoutez les exercices un à un, puis
        enregistrez.</dd>
      </dl>
    </div>
  </div>
</div>',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Ćwiczenia</span>
    </div>
    <div class="card-body">
      <p>Ta strona zawiera zestawy ćwiczeń, które możesz zobaczyć.</p>
      <dl class="mb-0">
        <dt>Kto co widzi</dt>
        <dd>Własne zestawy, zestawy bez grupy i zestawy Twoich grup. Niezalogowany gość widzi tylko zestawy bez grupy i
        nieograniczone do członków.</dd>
        <dt>Przyciski</dt>
        <dd><i class="bi bi-eye"></i> uruchamia zestaw. Projektanci ćwiczeń mają też <i class="bi bi-pencil"></i> do edycji własnych
        zestawów i <strong>+</strong> do tworzenia nowych.</dd>
        <dt>Edycja</dt>
        <dd>Tytuł, opis, grupa i ograniczenie do członków dotyczą całego zestawu. Dodawaj ćwiczenia po kolei, a potem zapisz.</dd>
      </dl>
    </div>
  </div>
</div>'),
('designer.routes.help.ExerciseController.create',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">ExerciseDesigner (isExerciseDesigner)</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Creates an empty exercise set.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>ExerciseDesigner</strong> authorization (otherwise <em>403</em>). The HTTP method is
        checked first (GET only, otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">A set owned by the visitor, with a default title, is written to the database; the browser is redirected to its
        editor.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">Each visit creates a new set, even if nothing is saved afterwards.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::edit">GET /exercise/edit/@id</a></li><li><a
        href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">ExerciseDesigner (isExerciseDesigner)</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Crée un ensemble d’exercices vide.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>ExerciseDesigner</strong> (sinon <em>403</em>). La méthode
        HTTP est vérifiée en premier (GET uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <p class="mb-0">Un ensemble appartenant au visiteur, avec un titre par défaut, est écrit dans la base ; le navigateur est
        redirigé vers son éditeur.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Chaque visite crée un nouvel ensemble, même si rien n’est enregistré ensuite.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::edit">GET /exercise/edit/@id</a></li><li><a
        href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">ExerciseDesigner (isExerciseDesigner)</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Tworzy pusty zestaw ćwiczeń.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>ExerciseDesigner</strong> (w przeciwnym razie <em>403</em>). Najpierw
        sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Zestaw należący do odwiedzającego, z domyślnym tytułem, jest zapisywany w bazie; przeglądarka przechodzi do
        jego edytora.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Każde wejście tworzy nowy zestaw, nawet jeśli potem nic nie zostanie zapisane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::edit">GET /exercise/edit/@id</a></li><li><a
        href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ExerciseController.edit',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">ExerciseDesigner, owner</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Editor of an exercise set.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>ExerciseDesigner</strong> authorization, and only for the sets they created
        (otherwise <em>403</em>). The HTTP method is checked first (GET only, otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (URL, digits): identifier of the exercise set.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">Title, detail, group, members restriction and the list of exercises (preparation title, text, image, sound,
        durations). <em>Save</em> sends everything to <code>POST /api/exercise/save/@id</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">An unknown set answers <em>403</em>. Changes are lost if you leave without saving.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::play">GET /exercise/play/@id</a></li><li><a
        href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">ExerciseDesigner, owner</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Éditeur d’un ensemble d’exercices.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>ExerciseDesigner</strong>, uniquement pour les ensembles
        qu’ils ont créés (sinon <em>403</em>). La méthode HTTP est vérifiée en premier (GET uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (URL, chiffres) : identifiant de l’ensemble d’exercices.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <p class="mb-0">Titre, détail, groupe, restriction aux membres et liste des exercices (titre de préparation, texte, image,
        son, durées). <em>Enregistrer</em> envoie le tout à <code>POST /api/exercise/save/@id</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Un ensemble inconnu répond <em>403</em>. Les modifications sont perdues si vous quittez sans enregistrer.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::play">GET /exercise/play/@id</a></li><li><a
        href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">ExerciseDesigner, owner</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Edytor zestawu ćwiczeń.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>ExerciseDesigner</strong>, tylko dla zestawów, które sami utworzyli (w
        przeciwnym razie <em>403</em>). Najpierw sprawdzana jest metoda HTTP (tylko GET, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (URL, cyfry): identyfikator zestawu ćwiczeń.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Tytuł, opis, grupa, ograniczenie do członków i lista ćwiczeń (tytuł przygotowania, tekst, obraz, dźwięk,
        czasy). <em>Zapisz</em> wysyła całość do <code>POST /api/exercise/save/@id</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Nieznany zestaw zwraca <em>403</em>. Zmiany przepadają, jeśli wyjdziesz bez zapisania.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::play">GET /exercise/play/@id</a></li><li><a
        href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ExerciseController.save',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">ExerciseDesigner, owner</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Saves the title and the exercises sent by a form. The editor does not use this route: it saves through
        <code>POST /api/exercise/save/@id</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Members with the <strong>ExerciseDesigner</strong> authorization, and only for the sets they created
        (otherwise <em>403</em>). The HTTP method is checked first (POST only, otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (URL, digits): identifier of the exercise set. Form fields: <code>title</code> and
        <code>exercises</code> (JSON).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">The title and exercises are written, then the browser is redirected to the editor with a message.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">A missing <code>exercises</code> field empties the list. Invalid JSON is rejected with a message. An empty
        title is replaced by the default title.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::edit">GET /exercise/edit/@id</a></li></ul>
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
        <span class="badge bg-secondary">ExerciseDesigner, owner</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Enregistre le titre et les exercices envoyés par un formulaire. L’éditeur n’utilise pas cette route : il
        enregistre via <code>POST /api/exercise/save/@id</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Les membres disposant de l’autorisation <strong>ExerciseDesigner</strong>, uniquement pour les ensembles
        qu’ils ont créés (sinon <em>403</em>). La méthode HTTP est vérifiée en premier (POST uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (URL, chiffres) : identifiant de l’ensemble d’exercices. Champs de formulaire :
        <code>title</code> et <code>exercises</code> (JSON).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <p class="mb-0">Le titre et les exercices sont écrits, puis le navigateur est redirigé vers l’éditeur avec un message.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Un champ <code>exercises</code> absent vide la liste. Un JSON invalide est refusé avec un message. Un titre
        vide est remplacé par le titre par défaut.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::edit">GET /exercise/edit/@id</a></li></ul>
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
        <span class="badge bg-secondary">ExerciseDesigner, owner</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Zapisuje tytuł i ćwiczenia wysłane formularzem. Edytor nie używa tej trasy: zapisuje przez <code>POST
        /api/exercise/save/@id</code>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Członkowie z uprawnieniem <strong>ExerciseDesigner</strong>, tylko dla zestawów, które sami utworzyli (w
        przeciwnym razie <em>403</em>). Najpierw sprawdzana jest metoda HTTP (tylko POST, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (URL, cyfry): identyfikator zestawu ćwiczeń. Pola formularza: <code>title</code> i
        <code>exercises</code> (JSON).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Tytuł i ćwiczenia są zapisywane, po czym przeglądarka wraca do edytora z komunikatem.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Brak pola <code>exercises</code> czyści listę. Nieprawidłowy JSON jest odrzucany z komunikatem. Pusty tytuł
        jest zastępowany domyślnym.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::edit">GET /exercise/edit/@id</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ExerciseController.play',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">isReadable</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Plays an exercise set in full screen.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Anyone allowed to see the set: its creator; members of its group; every member if it has no group; visitors if
        it has no group and is not reserved for members. Otherwise <em>403</em>. The HTTP method is checked first (GET only,
        otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0"><code>id</code> (URL, digits): identifier of the exercise set.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">After a first tap, each exercise shows its preparation (title, text, image, sound), then a countdown. A
        preparation duration of 0 waits for a tap. The Space and Enter keys act as a tap. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">An unknown set answers <em>400</em>. An empty set says so.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">isReadable</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Lance un ensemble d’exercices en plein écran.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Toute personne autorisée à voir l’ensemble : son créateur ; les membres de son groupe ; tous les membres s’il
        n’a pas de groupe ; les visiteurs s’il n’a pas de groupe et n’est pas réservé aux membres. Sinon <em>403</em>. La méthode
        HTTP est vérifiée en premier (GET uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0"><code>id</code> (URL, chiffres) : identifiant de l’ensemble d’exercices.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <p class="mb-0">Après un premier toucher, chaque exercice affiche sa préparation (titre, texte, image, son), puis un décompte.
        Une durée de préparation à 0 attend un toucher. Les touches Espace et Entrée valent un toucher. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Un ensemble inconnu répond <em>400</em>. Un ensemble vide l’indique.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">isReadable</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Uruchamia zestaw ćwiczeń na pełnym ekranie.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Każdy, kto może zobaczyć zestaw: twórca; członkowie jego grupy; wszyscy członkowie, jeśli nie ma grupy;
        goście, jeśli nie ma grupy i nie jest ograniczony do członków. W przeciwnym razie <em>403</em>. Najpierw sprawdzana jest
        metoda HTTP (tylko GET, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0"><code>id</code> (URL, cyfry): identyfikator zestawu ćwiczeń.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Po pierwszym dotknięciu każde ćwiczenie pokazuje przygotowanie (tytuł, tekst, obraz, dźwięk), a potem
        odliczanie. Czas przygotowania 0 oznacza czekanie na dotknięcie. Spacja i Enter działają jak dotknięcie. Nic nie jest
        zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Nieznany zestaw zwraca <em>400</em>. Pusty zestaw jest oznaczony.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ExerciseController.index',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">isAnybody</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">List of the exercise sets, most recently updated first.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Anyone, signed in or not. The rows shown depend on the visitor. The HTTP method is checked first (GET only,
        otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">Optional filters in the URL: creator, title, last update, group, content, ID; page number.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">A table with a play button on each row; exercise designers also get edit and create buttons. Nothing is
        written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">The edit button on a set created by someone else answers <em>403</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::create">GET /exercise</a></li><li><a
        href="/routes/help/ExerciseController::indexHelp">GET /exercises/help</a></li></ul>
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
        <span class="badge bg-secondary">isAnybody</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Liste des ensembles d’exercices, du plus récemment modifié au plus ancien.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, connecté ou non. Les lignes affichées dépendent du visiteur. La méthode HTTP est vérifiée en
        premier (GET uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Filtres facultatifs dans l’URL : créateur, titre, dernière mise à jour, groupe, contenu, ID ; numéro de
        page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <p class="mb-0">Un tableau avec un bouton de lancement par ligne ; les concepteurs d’exercices ont aussi les boutons de
        modification et de création. Rien n’est écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Le bouton de modification sur l’ensemble d’un autre répond <em>403</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::create">GET /exercise</a></li><li><a
        href="/routes/help/ExerciseController::indexHelp">GET /exercises/help</a></li></ul>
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
        <span class="badge bg-secondary">isAnybody</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Lista zestawów ćwiczeń, od ostatnio zmienionych.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Każdy, zalogowany lub nie. Wyświetlane wiersze zależą od odwiedzającego. Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Opcjonalne filtry w adresie URL: twórca, tytuł, ostatnia aktualizacja, grupa, treść, ID; numer strony.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Tabela z przyciskiem uruchomienia w każdym wierszu; projektanci ćwiczeń mają też przyciski edycji i tworzenia.
        Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Przycisk edycji cudzego zestawu zwraca <em>403</em>.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::create">GET /exercise</a></li><li><a
        href="/routes/help/ExerciseController::indexHelp">GET /exercises/help</a></li></ul>
    </div>
  </div>
</div>'),
('designer.routes.help.ExerciseController.indexHelp',
'<div class="mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
      <i class="bi bi-info-circle fs-4"></i>
      <span class="fw-semibold">Route help</span>
    </div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-info text-dark">HTML</span>
        <span class="badge bg-secondary">isAnybody</span>
        <span class="badge bg-success">read only</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Contextual help of the exercises page.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Who can use it</h6>
      <p class="mb-0">Anyone, signed in or not. The rows shown depend on the visitor. The HTTP method is checked first (GET only,
        otherwise <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parameters</h6>
      <p class="mb-0">None.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Result and behavior</h6>
      <p class="mb-0">An information page with the text of <code>Help_/exercises</code> and a back button. Nothing is written.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Special cases and errors</h6>
      <p class="mb-0">If the article is missing in the current language, a “not found” message is shown.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">See also</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">isAnybody</span>
        <span class="badge bg-success">lecture seule</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Description</h6>
      <p class="mb-0">Aide contextuelle de la page des exercices.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Qui peut l’utiliser</h6>
      <p class="mb-0">Tout le monde, connecté ou non. Les lignes affichées dépendent du visiteur. La méthode HTTP est vérifiée en
        premier (GET uniquement, sinon <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Paramètres</h6>
      <p class="mb-0">Aucun.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Résultat / comportement</h6>
      <p class="mb-0">Une page d’information avec le texte de <code>Help_/exercises</code> et un bouton de retour. Rien n’est
        écrit.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Cas particuliers et erreurs</h6>
      <p class="mb-0">Si l’article manque dans la langue courante, un message « introuvable » est affiché.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Voir aussi</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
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
        <span class="badge bg-secondary">isAnybody</span>
        <span class="badge bg-success">tylko odczyt</span>
      </div>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Opis</h6>
      <p class="mb-0">Pomoc kontekstowa strony ćwiczeń.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Kto może z tego korzystać</h6>
      <p class="mb-0">Każdy, zalogowany lub nie. Wyświetlane wiersze zależą od odwiedzającego. Najpierw sprawdzana jest metoda HTTP
        (tylko GET, w przeciwnym razie <em>405</em>).</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Parametry</h6>
      <p class="mb-0">Brak.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Wynik i działanie</h6>
      <p class="mb-0">Strona informacyjna z tekstem <code>Help_/exercises</code> i przyciskiem powrotu. Nic nie jest zapisywane.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Przypadki szczególne i błędy</h6>
      <p class="mb-0">Jeśli brakuje artykułu w bieżącym języku, wyświetlany jest komunikat „nie znaleziono”.</p>
      <h6 class="text-muted text-uppercase small mt-4 mb-2">Zobacz też</h6>
      <ul class="mb-0"><li><a href="/routes/help/ExerciseController::index">GET /exercises</a></li></ul>
    </div>
  </div>
</div>');
SQL);

        return 158;
    }
}
