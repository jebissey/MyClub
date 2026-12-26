<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V147ToV148Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Quizzes: authorization, tables, translations and contextual help
INSERT INTO "Authorization" ("Id", "Name") VALUES (18, 'QuizManager');

CREATE TABLE "Quiz" (
    "Id"                INTEGER PRIMARY KEY,
    "Title"             TEXT    NOT NULL,
    "Description"       TEXT    NOT NULL DEFAULT '',
    "CreatedBy"         INTEGER NOT NULL,
    "Mode"              TEXT    NOT NULL CHECK ("Mode" IN ('deferred', 'live')),
    "Duration"          INTEGER NOT NULL CHECK ("Duration" >= 1),
    "IdGroup"           INTEGER DEFAULT NULL,
    "OnlyForMembers"    INTEGER NOT NULL DEFAULT 1 CHECK ("OnlyForMembers" IN (0, 1)),
    "IsActive"          INTEGER NOT NULL DEFAULT 0 CHECK ("IsActive" IN (0, 1)),
    "RegistrationStart" TEXT    DEFAULT NULL,
    "RegistrationEnd"   TEXT    DEFAULT NULL,
    "StartedAt"         INTEGER DEFAULT NULL,
    "CurrentQuestion"   INTEGER NOT NULL DEFAULT 0,
    "QuestionStartedAt" INTEGER DEFAULT NULL,
    "FinishedAt"        INTEGER DEFAULT NULL,
    FOREIGN KEY ("CreatedBy") REFERENCES "Member" ("Id"),
    FOREIGN KEY ("IdGroup")   REFERENCES "Group" ("Id")
);

CREATE TABLE "QuizQuestion" (
    "Id"       INTEGER PRIMARY KEY,
    "IdQuiz"   INTEGER NOT NULL,
    "Position" INTEGER NOT NULL,
    "Label"    TEXT    NOT NULL,
    "Duration" INTEGER NOT NULL DEFAULT 0 CHECK ("Duration" >= 0),
    FOREIGN KEY ("IdQuiz") REFERENCES "Quiz" ("Id") ON DELETE CASCADE
);

CREATE TABLE "QuizAnswer" (
    "Id"         INTEGER PRIMARY KEY,
    "IdQuestion" INTEGER NOT NULL,
    "Position"   INTEGER NOT NULL,
    "Label"      TEXT    NOT NULL,
    "IsCorrect"  INTEGER NOT NULL DEFAULT 0 CHECK ("IsCorrect" IN (0, 1)),
    FOREIGN KEY ("IdQuestion") REFERENCES "QuizQuestion" ("Id") ON DELETE CASCADE
);

CREATE TABLE "QuizParticipation" (
    "Id"              INTEGER PRIMARY KEY,
    "IdQuiz"          INTEGER NOT NULL,
    "IdIndividual"    INTEGER DEFAULT NULL,
    "Token"           TEXT    NOT NULL,
    "Name"            TEXT    NOT NULL,
    "StartedAt"       INTEGER NOT NULL,
    "FinishedAt"      INTEGER DEFAULT NULL,
    "CurrentQuestion" INTEGER NOT NULL DEFAULT 0,
    UNIQUE ("IdQuiz", "Token"),
    FOREIGN KEY ("IdQuiz")       REFERENCES "Quiz" ("Id") ON DELETE CASCADE,
    FOREIGN KEY ("IdIndividual") REFERENCES "Individual" ("Id") ON DELETE CASCADE
);

CREATE TABLE "QuizResponse" (
    "IdParticipation" INTEGER NOT NULL,
    "IdQuestion"      INTEGER NOT NULL,
    "ShownAt"         INTEGER NOT NULL,
    "AnswerIds"       TEXT    NOT NULL DEFAULT '',
    "IsClosed"        INTEGER NOT NULL DEFAULT 0 CHECK ("IsClosed" IN (0, 1)),
    PRIMARY KEY ("IdParticipation", "IdQuestion"),
    FOREIGN KEY ("IdParticipation") REFERENCES "QuizParticipation" ("Id") ON DELETE CASCADE,
    FOREIGN KEY ("IdQuestion")      REFERENCES "QuizQuestion" ("Id") ON DELETE CASCADE
);

INSERT OR REPLACE INTO Languages (Name, en_US, fr_FR, pl_PL) VALUES
('navbar.designer.quiz', 'Quizzes', 'Quiz', 'Quizy'),
('home.action.quiz.title', 'Quizzes', 'Quiz', 'Quizy'),
('home.action.quiz.desc', 'Create and run quizzes', 'Créer et organiser des quiz', 'Tworzenie i organizowanie quizów'),
('quiz.title', 'Quizzes', 'Quiz', 'Quizy'),
('quiz.empty', 'No quiz yet.', 'Aucun quiz pour le moment.', 'Brak quizów.'),
('quiz.empty_available',
    'No quiz is open to you for now.',
    'Aucun quiz ne vous est ouvert pour le moment.',
    'Obecnie brak dostępnych quizów.'),
('quiz.locked',
    'Questions can no longer be changed because someone has played. Reset the results to edit them.',
    'Les questions ne sont plus modifiables car quelqu’un a joué. Réinitialisez les résultats pour les modifier.',
    'Pytań nie można już zmieniać, ponieważ ktoś już grał. Zresetuj wyniki, aby je edytować.'),
('quiz.registered', 'Registered participants', 'Participants inscrits', 'Zapisani uczestnicy'),
('quiz.no_participant', 'No participant yet.', 'Aucun participant pour le moment.', 'Brak uczestników.'),
('quiz.error.invalid',
    'Invalid quiz: each question needs two answers and one correct answer; a live quiz needs a registration period.',
    'Quiz invalide : chaque question demande deux réponses dont une juste ; un quiz en direct demande une période d’inscription.',
    'Nieprawidłowy quiz: każde pytanie wymaga dwóch odpowiedzi, w tym jednej poprawnej; quiz na żywo wymaga okresu zapisów.'),
('quiz.error.untimed',
    'A live quiz cannot start while questions have no time limit:',
    'Impossible de lancer le quiz en direct : ces questions n’ont pas de limite de temps :',
    'Nie można uruchomić quizu na żywo: te pytania nie mają limitu czasu:'),
('quiz.mode.deferred', 'Self-paced', 'En différé', 'W dowolnym czasie'),
('quiz.mode.live', 'Live', 'En direct', 'Na żywo'),
('quiz.visibility.public', 'Public', 'Public', 'Publiczny'),
('quiz.visibility.members', 'Members', 'Membres', 'Członkowie'),
('quiz.field.title', 'Title', 'Titre', 'Tytuł'),
('quiz.field.description', 'Description', 'Description', 'Opis'),
('quiz.field.mode', 'Mode', 'Mode', 'Tryb'),
('quiz.field.duration', 'Total time (minutes)', 'Durée totale (minutes)', 'Czas całkowity (minuty)'),
('quiz.field.registration_start', 'Registration opens', 'Ouverture des inscriptions', 'Otwarcie zapisów'),
('quiz.field.registration_end', 'Registration closes', 'Fin des inscriptions', 'Koniec zapisów'),
('quiz.field.group', 'Group', 'Groupe', 'Grupa'),
('quiz.field.no_group', 'No particular group', 'Aucun groupe particulier', 'Bez konkretnej grupy'),
('quiz.field.members_only', 'Members only', 'Réservé aux membres', 'Tylko dla członków'),
('quiz.field.active', 'Active', 'Activé', 'Aktywny'),
('quiz.field.question', 'Question', 'Question', 'Pytanie'),
('quiz.field.question_duration', 'Seconds (0 = no limit)', 'Secondes (0 = sans limite)', 'Sekundy (0 = bez limitu)'),
('quiz.field.answer', 'Answer', 'Réponse', 'Odpowiedź'),
('quiz.field.correct', 'Correct answer', 'Réponse attendue', 'Poprawna odpowiedź'),
('quiz.col.questions', 'Questions', 'Questions', 'Pytania'),
('quiz.col.visibility', 'Visibility', 'Visibilité', 'Widoczność'),
('quiz.col.participants', 'Participants', 'Participants', 'Uczestnicy'),
('quiz.col.participant', 'Participant', 'Participant', 'Uczestnik'),
('quiz.col.author', 'Author', 'Auteur', 'Autor'),
('quiz.col.score', 'Score', 'Score', 'Wynik'),
('quiz.col.time', 'Time', 'Temps', 'Czas'),
('quiz.action.new', 'New quiz', 'Nouveau quiz', 'Nowy quiz'),
('quiz.action.available', 'Quizzes to play', 'Quiz à jouer', 'Quizy do rozegrania'),
('quiz.action.edit', 'Edit', 'Modifier', 'Edytuj'),
('quiz.action.delete', 'Delete', 'Supprimer', 'Usuń'),
('quiz.action.results', 'Session and results', 'Session et résultats', 'Sesja i wyniki'),
('quiz.action.reset', 'Reset results', 'Réinitialiser les résultats', 'Zresetuj wyniki'),
('quiz.action.start', 'Close registrations and start', 'Fermer les inscriptions et démarrer', 'Zamknij zapisy i rozpocznij'),
('quiz.action.refresh', 'Refresh', 'Actualiser', 'Odśwież'),
('quiz.action.add_question', 'Add a question', 'Ajouter une question', 'Dodaj pytanie'),
('quiz.action.remove_question', 'Remove the question', 'Retirer la question', 'Usuń pytanie'),
('quiz.action.add_answer', 'Add an answer', 'Ajouter une réponse', 'Dodaj odpowiedź'),
('quiz.action.remove_answer', 'Remove the answer', 'Retirer la réponse', 'Usuń odpowiedź'),
('quiz.js.delete_confirm', 'Delete this quiz and its results?', 'Supprimer ce quiz et ses résultats ?', 'Usunąć ten quiz i jego wyniki?'),
('quiz.js.reset_confirm',
    'Erase all results of this quiz?',
    'Effacer tous les résultats de ce quiz ?',
    'Usunąć wszystkie wyniki tego quizu?'),
('quiz.js.correct_required',
    'Check at least one correct answer.',
    'Cochez au moins une réponse attendue.',
    'Zaznacz co najmniej jedną poprawną odpowiedź.'),
('quiz.js.join', 'Register', 'S’inscrire', 'Zapisz się'),
('quiz.js.name', 'Your name or nickname', 'Votre nom ou pseudo', 'Twoje imię lub pseudonim'),
('quiz.js.start', 'Start', 'Commencer', 'Rozpocznij'),
('quiz.js.wait_registration', 'Registrations are not open.', 'Les inscriptions ne sont pas ouvertes.', 'Zapisy nie są otwarte.'),
('quiz.js.closed', 'This quiz is not available yet.', 'Ce quiz n’est pas encore disponible.', 'Ten quiz nie jest jeszcze dostępny.'),
('quiz.js.waiting',
    'Registered. The game is about to begin.',
    'Inscription prise en compte. La partie va bientôt commencer.',
    'Zapisano. Gra wkrótce się rozpocznie.'),
('quiz.js.previous', 'Previous', 'Précédente', 'Poprzednie'),
('quiz.js.next', 'Next', 'Suivante', 'Następne'),
('quiz.js.validate', 'Submit my answer', 'Valider ma réponse', 'Zatwierdź odpowiedź'),
('quiz.js.finish', 'Finish the quiz', 'Terminer le quiz', 'Zakończ quiz'),
('quiz.js.answered',
    'Answer recorded. Waiting for the next question.',
    'Réponse enregistrée. En attente de la question suivante.',
    'Odpowiedź zapisana. Oczekiwanie na następne pytanie.'),
('quiz.js.several',
    'Several answers may be correct.',
    'Plusieurs réponses peuvent être attendues.',
    'Poprawnych może być kilka odpowiedzi.'),
('quiz.js.score', 'Your score', 'Votre score', 'Twój wynik'),
('quiz.js.question', 'Question', 'Question', 'Pytanie'),
('quiz.js.time_quiz', 'Quiz', 'Quiz', 'Quiz'),
('quiz.js.time_question', 'Question', 'Question', 'Pytanie'),
('quiz.js.ranking', 'Ranking', 'Classement', 'Ranking'),
('quiz.js.error',
    'The server did not answer. Try again.',
    'Le serveur n’a pas répondu. Réessayez.',
    'Serwer nie odpowiedział. Spróbuj ponownie.'),
('Help_/quiz',
    '<div class="container my-4"><h2>Quizzes: design</h2><ul><li>Reserved to the QuizManager authorization. Only the author can change a
quiz.</li><li>Each question needs at least two answers, one of them correct. 0 second means no limit.</li><li>Tick "Active" to open the
quiz. Once someone has played, reset the results to edit the questions.</li><li>Live quiz: give every question a time limit, set the
registration period, then start the game from the session page (trophy button).</li></ul></div>',
    '<div class="container my-4"><h2>Quiz : conception</h2><ul><li>Réservé à l’autorisation QuizManager. Seul l’auteur peut modifier un
quiz.</li><li>Chaque question demande au moins deux réponses, dont une attendue. 0 seconde signifie sans limite.</li><li>Cochez « Activé
» pour ouvrir le quiz. Dès que quelqu’un a joué, réinitialisez les résultats pour modifier les questions.</li><li>Quiz en direct : donnez
une durée à chaque question, définissez la période d’inscription, puis démarrez la partie depuis la page de session (bouton
trophée).</li></ul></div>',
    '<div class="container my-4"><h2>Quizy: projektowanie</h2><ul><li>Wymaga uprawnienia QuizManager. Tylko autor może zmieniać
quiz.</li><li>Każde pytanie wymaga co najmniej dwóch odpowiedzi, w tym jednej poprawnej. 0 sekund oznacza brak limitu.</li><li>Zaznacz
„Aktywny”, aby otworzyć quiz. Gdy ktoś już grał, zresetuj wyniki, aby edytować pytania.</li><li>Quiz na żywo: ustaw limit czasu dla
każdego pytania i okres zapisów, a potem rozpocznij grę na stronie sesji (przycisk z pucharem).</li></ul></div>'),
('Help_/quiz/create',
    '<div class="container my-4"><h2>Quizzes: design</h2><ul><li>Reserved to the QuizManager authorization. Only the author can change a
quiz.</li><li>Each question needs at least two answers, one of them correct. 0 second means no limit.</li><li>Tick "Active" to open the
quiz. Once someone has played, reset the results to edit the questions.</li><li>Live quiz: give every question a time limit, set the
registration period, then start the game from the session page (trophy button).</li></ul></div>',
    '<div class="container my-4"><h2>Quiz : conception</h2><ul><li>Réservé à l’autorisation QuizManager. Seul l’auteur peut modifier un
quiz.</li><li>Chaque question demande au moins deux réponses, dont une attendue. 0 seconde signifie sans limite.</li><li>Cochez « Activé
» pour ouvrir le quiz. Dès que quelqu’un a joué, réinitialisez les résultats pour modifier les questions.</li><li>Quiz en direct : donnez
une durée à chaque question, définissez la période d’inscription, puis démarrez la partie depuis la page de session (bouton
trophée).</li></ul></div>',
    '<div class="container my-4"><h2>Quizy: projektowanie</h2><ul><li>Wymaga uprawnienia QuizManager. Tylko autor może zmieniać
quiz.</li><li>Każde pytanie wymaga co najmniej dwóch odpowiedzi, w tym jednej poprawnej. 0 sekund oznacza brak limitu.</li><li>Zaznacz
„Aktywny”, aby otworzyć quiz. Gdy ktoś już grał, zresetuj wyniki, aby edytować pytania.</li><li>Quiz na żywo: ustaw limit czasu dla
każdego pytania i okres zapisów, a potem rozpocznij grę na stronie sesji (przycisk z pucharem).</li></ul></div>'),
('Help_/quiz/edit',
    '<div class="container my-4"><h2>Quizzes: design</h2><ul><li>Reserved to the QuizManager authorization. Only the author can change a
quiz.</li><li>Each question needs at least two answers, one of them correct. 0 second means no limit.</li><li>Tick "Active" to open the
quiz. Once someone has played, reset the results to edit the questions.</li><li>Live quiz: give every question a time limit, set the
registration period, then start the game from the session page (trophy button).</li></ul></div>',
    '<div class="container my-4"><h2>Quiz : conception</h2><ul><li>Réservé à l’autorisation QuizManager. Seul l’auteur peut modifier un
quiz.</li><li>Chaque question demande au moins deux réponses, dont une attendue. 0 seconde signifie sans limite.</li><li>Cochez « Activé
» pour ouvrir le quiz. Dès que quelqu’un a joué, réinitialisez les résultats pour modifier les questions.</li><li>Quiz en direct : donnez
une durée à chaque question, définissez la période d’inscription, puis démarrez la partie depuis la page de session (bouton
trophée).</li></ul></div>',
    '<div class="container my-4"><h2>Quizy: projektowanie</h2><ul><li>Wymaga uprawnienia QuizManager. Tylko autor może zmieniać
quiz.</li><li>Każde pytanie wymaga co najmniej dwóch odpowiedzi, w tym jednej poprawnej. 0 sekund oznacza brak limitu.</li><li>Zaznacz
„Aktywny”, aby otworzyć quiz. Gdy ktoś już grał, zresetuj wyniki, aby edytować pytania.</li><li>Quiz na żywo: ustaw limit czasu dla
każdego pytania i okres zapisów, a potem rozpocznij grę na stronie sesji (przycisk z pucharem).</li></ul></div>'),
('Help_/quiz/results',
    '<div class="container my-4"><h2>Quizzes: design</h2><ul><li>Reserved to the QuizManager authorization. Only the author can change a
quiz.</li><li>Each question needs at least two answers, one of them correct. 0 second means no limit.</li><li>Tick "Active" to open the
quiz. Once someone has played, reset the results to edit the questions.</li><li>Live quiz: give every question a time limit, set the
registration period, then start the game from the session page (trophy button).</li></ul></div>',
    '<div class="container my-4"><h2>Quiz : conception</h2><ul><li>Réservé à l’autorisation QuizManager. Seul l’auteur peut modifier un
quiz.</li><li>Chaque question demande au moins deux réponses, dont une attendue. 0 seconde signifie sans limite.</li><li>Cochez « Activé
» pour ouvrir le quiz. Dès que quelqu’un a joué, réinitialisez les résultats pour modifier les questions.</li><li>Quiz en direct : donnez
une durée à chaque question, définissez la période d’inscription, puis démarrez la partie depuis la page de session (bouton
trophée).</li></ul></div>',
    '<div class="container my-4"><h2>Quizy: projektowanie</h2><ul><li>Wymaga uprawnienia QuizManager. Tylko autor może zmieniać
quiz.</li><li>Każde pytanie wymaga co najmniej dwóch odpowiedzi, w tym jednej poprawnej. 0 sekund oznacza brak limitu.</li><li>Zaznacz
„Aktywny”, aby otworzyć quiz. Gdy ktoś już grał, zresetuj wyniki, aby edytować pytania.</li><li>Quiz na żywo: ustaw limit czasu dla
każdego pytania i okres zapisów, a potem rozpocznij grę na stronie sesji (przycisk z pucharem).</li></ul></div>'),
('Help_/quizzes',
    '<div class="container my-4"><h2>Playing a quiz</h2><ul><li>-1 point: at least one wrong box. 0: nothing checked. 1: only right boxes
but some missing. 2: exactly right.</li><li>Questions without a time limit can be revisited in a self-paced quiz. A timed question
cannot.</li></ul></div>',
    '<div class="container my-4"><h2>Jouer à un quiz</h2><ul><li>-1 point : au moins une case fausse. 0 : rien de coché. 1 : que des
cases justes mais il en manque. 2 : tout est juste.</li><li>En différé, on peut revenir sur les questions sans limite de temps, pas sur
les questions chronométrées.</li></ul></div>',
    '<div class="container my-4"><h2>Rozwiązywanie quizu</h2><ul><li>-1 punkt: co najmniej jedno błędne pole. 0: nic nie zaznaczono. 1:
tylko poprawne, ale nie wszystkie. 2: wszystko dobrze.</li><li>W dowolnym czasie można wracać do pytań bez limitu, ale nie do pytań z
limitem.</li></ul></div>'),
('Help_/quiz/play',
    '<div class="container my-4"><h2>Playing a quiz</h2><ul><li>-1 point: at least one wrong box. 0: nothing checked. 1: only right boxes
but some missing. 2: exactly right.</li><li>Questions without a time limit can be revisited in a self-paced quiz. A timed question
cannot.</li></ul></div>',
    '<div class="container my-4"><h2>Jouer à un quiz</h2><ul><li>-1 point : au moins une case fausse. 0 : rien de coché. 1 : que des
cases justes mais il en manque. 2 : tout est juste.</li><li>En différé, on peut revenir sur les questions sans limite de temps, pas sur
les questions chronométrées.</li></ul></div>',
    '<div class="container my-4"><h2>Rozwiązywanie quizu</h2><ul><li>-1 punkt: co najmniej jedno błędne pole. 0: nic nie zaznaczono. 1:
tylko poprawne, ale nie wszystkie. 2: wszystko dobrze.</li><li>W dowolnym czasie można wracać do pytań bez limitu, ale nie do pytań z
limitem.</li></ul></div>'),
('designer.routes.help.QuizController.index',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::index</div><div class="card-body"><p>Lists the
quizzes, with the actions of their author.</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::index</div><div class="card-body"><p>Liste les
quiz, avec les actions de leur auteur.</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::index</div><div class="card-body"><p>Lista
quizów z działaniami autora.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.help',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::help</div><div class="card-body"><p>Contextual
help of the quiz design pages.</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::help</div><div class="card-body"><p>Aide
contextuelle des pages de conception.</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::help</div><div class="card-body"><p>Pomoc
kontekstowa stron projektowania.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.create',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::create</div><div class="card-body"><p>Empty
form of a new quiz.</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::create</div><div class="card-body">
<p>Formulaire vide d’un nouveau quiz.</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::create</div><div class="card-body"><p>Pusty
formularz nowego quizu.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.insert',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::insert</div><div class="card-body"><p>Saves a
new quiz. Fields: title, mode, duration, questions; a registration period for a live quiz.</p><p class="mb-0">Reserved to
QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::insert</div><div class="card-body">
<p>Enregistre un nouveau quiz. Champs : titre, mode, durée, questions ; période d’inscription pour un quiz en direct.</p><p
class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::insert</div><div class="card-body"><p>Zapisuje
nowy quiz. Pola: tytuł, tryb, czas, pytania; okres zapisów dla quizu na żywo.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p>
</div></div>'),
('designer.routes.help.QuizController.edit',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::edit</div><div class="card-body"><p>Edit form,
reserved to the author. Questions are locked once someone has played.</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::edit</div><div class="card-body"><p>Formulaire
de modification, réservé à l’auteur. Questions verrouillées dès que quelqu’un a joué.</p><p class="mb-0">Réservé à QuizManager.</p></div>
</div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::edit</div><div class="card-body"><p>Formularz
edycji dla autora. Pytania są zablokowane, gdy ktoś już grał.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.update',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::update</div><div class="card-body"><p>Saves
the changes of the author.</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::update</div><div class="card-body">
<p>Enregistre les modifications de l’auteur.</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::update</div><div class="card-body"><p>Zapisuje
zmiany autora.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.delete',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::delete</div><div class="card-body"><p>Deletes
the quiz and its results (author only).</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::delete</div><div class="card-body"><p>Supprime
le quiz et ses résultats (auteur seul).</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::delete</div><div class="card-body"><p>Usuwa
quiz i wyniki (tylko autor).</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.results',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::results</div><div class="card-body"><p>Session
page and ranking (author only).</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::results</div><div class="card-body"><p>Page de
session et classement (auteur seul).</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::results</div><div class="card-body"><p>Strona
sesji i ranking (tylko autor).</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.start',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::start</div><div class="card-body"><p>Closes
the registrations of an active live quiz and shows the first question.</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::start</div><div class="card-body"><p>Ferme les
inscriptions d’un quiz en direct activé et présente la première question.</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::start</div><div class="card-body"><p>Zamyka
zapisy aktywnego quizu na żywo i pokazuje pierwsze pytanie.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizController.reset',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::reset</div><div class="card-body"><p>Erases
the results so the quiz can be edited and played again.</p><p class="mb-0">Reserved to QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::reset</div><div class="card-body"><p>Efface
les résultats pour pouvoir modifier et rejouer le quiz.</p><p class="mb-0">Réservé à QuizManager.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizController::reset</div><div class="card-body"><p>Usuwa
wyniki, aby można było edytować i grać ponownie.</p><p class="mb-0">Wymaga uprawnienia QuizManager.</p></div></div>'),
('designer.routes.help.QuizPlayController.index',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::index</div><div class="card-body"><p>Lists
the active quizzes open to the visitor.</p><p class="mb-0">Open to everybody, according to the visibility of each quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::index</div><div class="card-body"><p>Liste
les quiz activés ouverts au visiteur.</p><p class="mb-0">Ouvert à tous, selon la visibilité de chaque quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::index</div><div class="card-body"><p>Lista
aktywnych quizów dostępnych dla odwiedzającego.</p><p class="mb-0">Dostępne dla wszystkich zgodnie z widocznością quizu.</p></div></div>'),
('designer.routes.help.QuizPlayController.help',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::help</div><div class="card-body">
<p>Contextual help of the players.</p><p class="mb-0">Open to everybody, according to the visibility of each quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::help</div><div class="card-body"><p>Aide
contextuelle des joueurs.</p><p class="mb-0">Ouvert à tous, selon la visibilité de chaque quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::help</div><div class="card-body"><p>Pomoc
kontekstowa dla graczy.</p><p class="mb-0">Dostępne dla wszystkich zgodnie z widocznością quizu.</p></div></div>'),
('designer.routes.help.QuizPlayController.play',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::play</div><div class="card-body"><p>Game
page; 403 when the quiz is inactive or not visible to the visitor.</p><p class="mb-0">Open to everybody, according to the visibility of
each quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::play</div><div class="card-body"><p>Page
de jeu ; 403 si le quiz est inactif ou non visible.</p><p class="mb-0">Ouvert à tous, selon la visibilité de chaque quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizPlayController::play</div><div class="card-body"><p>Strona
gry; 403, gdy quiz jest nieaktywny lub niewidoczny.</p><p class="mb-0">Dostępne dla wszystkich zgodnie z widocznością quizu.</p></div>
</div>'),
('designer.routes.help.QuizApi.state',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::state</div><div class="card-body"><p>JSON state of
the game of the current participant.</p><p class="mb-0">Open to everybody, according to the visibility of each quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::state</div><div class="card-body"><p>État JSON de la
partie du participant.</p><p class="mb-0">Ouvert à tous, selon la visibilité de chaque quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::state</div><div class="card-body"><p>Stan gry
uczestnika w formacie JSON.</p><p class="mb-0">Dostępne dla wszystkich zgodnie z widocznością quizu.</p></div></div>'),
('designer.routes.help.QuizApi.join',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::join</div><div class="card-body"><p>Starts a
self-paced quiz or registers for a live one. A visitor sends a name.</p><p class="mb-0">Open to everybody, according to the visibility of
each quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::join</div><div class="card-body"><p>Démarre un quiz
en différé ou inscrit à un quiz en direct. Un visiteur envoie un nom.</p><p class="mb-0">Ouvert à tous, selon la visibilité de chaque
quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::join</div><div class="card-body"><p>Rozpoczyna quiz
lub zapisuje na quiz na żywo. Odwiedzający podaje imię.</p><p class="mb-0">Dostępne dla wszystkich zgodnie z widocznością quizu.</p>
</div></div>'),
('designer.routes.help.QuizApi.answer',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::answer</div><div class="card-body"><p>Saves the
checked answers: questionId, answerIds, move (stay, previous, next).</p><p class="mb-0">Open to everybody, according to the visibility of
each quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::answer</div><div class="card-body"><p>Enregistre les
cases cochées : questionId, answerIds, move (stay, previous, next).</p><p class="mb-0">Ouvert à tous, selon la visibilité de chaque
quiz.</p></div></div>',
    '<div class="card my-4"><div class="card-header bg-primary text-white">QuizApi::answer</div><div class="card-body"><p>Zapisuje
zaznaczone odpowiedzi: questionId, answerIds, move (stay, previous, next).</p><p class="mb-0">Dostępne dla wszystkich zgodnie z
widocznością quizu.</p></div></div>');
SQL);

        return 148;
    }
}
