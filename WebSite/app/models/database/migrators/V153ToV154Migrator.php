<?php

declare(strict_types=1);

namespace app\models\database\migrators;

use PDO;
use app\modules\Common\interfaces\DatabaseMigratorInterface;

final class V153ToV154Migrator implements DatabaseMigratorInterface
{
    public function upgrade(PDO $pdo, int $currentVersion, PDO $pdoForLog): int
    {
        $pdo->exec(<<<'SQL'
-- Messages help: add private messages and their conditions
UPDATE Languages SET
en_US = '<div class="container my-5">
    <section class="mb-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title h4 mb-4">How to post a message</h2>
                <p class="text-muted">Messages are linked to an article, an event or a group, or exchanged privately between two members.
                    Browse to the relevant section to start or join a conversation.</p>
                <div class="row g-4">
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">📰</div>
                            <div>
                                <strong>Article</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Go to the <a href="/articles">articles list</a></li>
                                    <li>Click the green <i class="bi bi-eye"></i> button to open the article</li>
                                    <li>Click <button class="btn btn-warning btn-sm ms-2">Messages</button> in the top-right navigation
                                        bar</li>
                                </ol>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">📅</div>
                            <div>
                                <strong>Event</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Go to the <a href="/nextEvents">events list</a></li>
                                    <li>Use the top-right buttons to browse past events if needed</li>
                                    <li>Click the event row, then click <button class="btn btn-warning btn-sm ms-2">Messages</button></li>
                                </ol>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">👥</div>
                            <div>
                                <strong>Group</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Go to the <a href="/user/directory">directory</a></li>
                                    <li>Click on a group</li>
                                    <li>If you are a member, a <button class="btn btn-warning btn-sm ms-2">Messages</button> button will
                                        appear</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 border-top pt-3">
                        <div class="d-flex align-items-start">
                            <div class="me-3 fs-3 lh-1">🔒</div>
                            <div>
                                <strong>Private message</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Go to the <a href="/user/directory">directory</a></li>
                                    <li>Open the presentation of the member you want to contact</li>
                                    <li>Click <button class="btn btn-warning btn-sm ms-2">Message</button></li>
                                </ol>
                                <p class="text-muted small mb-1">The button only appears if this member is listed in the directory and
                                    accepts private messages.</p>
                                <p class="text-muted small mb-0">To receive some yourself, <a href="/user/presentation/edit">edit your
                                    presentation</a>: choose to appear in the directory and accept private messages.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>',
fr_FR = '<div class="container my-5">
    <section class="mb-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title h4 mb-4">Comment créer un message</h2>
                <p class="text-muted">Les messages sont liés à un article, un événement ou un groupe, ou échangés en privé entre deux
                    membres. Rendez-vous dans la section concernée pour démarrer ou rejoindre une conversation.</p>
                <div class="row g-4">
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">📰</div>
                            <div>
                                <strong>Article</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Rendez-vous dans la <a href="/articles">liste des articles</a></li>
                                    <li>Cliquez sur le bouton vert <i class="bi bi-eye"></i> pour ouvrir l''article</li>
                                    <li>Cliquez sur <button class="btn btn-warning btn-sm ms-2">Messages</button> dans la barre de
                                        navigation en haut à droite</li>
                                </ol>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">📅</div>
                            <div>
                                <strong>Événement</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Rendez-vous dans la <a href="/nextEvents">liste des événements</a></li>
                                    <li>Utilisez les boutons en haut à droite pour accéder aux événements passés si besoin</li>
                                    <li>Cliquez sur la ligne de l''événement, puis sur <button class="btn btn-warning btn-sm
                                        ms-2">Messages</button></li>
                                </ol>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">👥</div>
                            <div>
                                <strong>Groupe</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Rendez-vous dans le <a href="/user/directory">trombinoscope</a></li>
                                    <li>Cliquez sur un groupe</li>
                                    <li>Si vous faites partie du groupe, un bouton <button class="btn btn-warning btn-sm
                                        ms-2">Messages</button> apparaît</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 border-top pt-3">
                        <div class="d-flex align-items-start">
                            <div class="me-3 fs-3 lh-1">🔒</div>
                            <div>
                                <strong>Message privé</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Rendez-vous dans le <a href="/user/directory">trombinoscope</a></li>
                                    <li>Ouvrez la présentation du membre à contacter</li>
                                    <li>Cliquez sur <button class="btn btn-warning btn-sm ms-2">Message</button></li>
                                </ol>
                                <p class="text-muted small mb-1">Le bouton n’apparaît que si ce membre figure dans le trombinoscope et
                                    accepte les messages privés.</p>
                                <p class="text-muted small mb-0">Pour en recevoir vous-même, <a href="/user/presentation/edit">modifiez
                                    votre présentation</a> : choisissez de figurer dans le trombinoscope et d’accepter les messages
                                    privés.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>',
pl_PL = '<div class="container my-5">
    <section class="mb-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title h4 mb-4">Jak dodać wiadomość</h2>
                <p class="text-muted">Wiadomości są powiązane z artykułem, wydarzeniem lub grupą albo wymieniane prywatnie między dwoma
                    członkami. Przejdź do odpowiedniej sekcji, aby rozpocząć lub dołączyć do rozmowy.</p>
                <div class="row g-4">
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">📰</div>
                            <div>
                                <strong>Artykuł</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Przejdź do <a href="/articles">listy artykułów</a></li>
                                    <li>Kliknij zielony przycisk <i class="bi bi-eye"></i>, aby otworzyć artykuł</li>
                                    <li>Kliknij <button class="btn btn-warning btn-sm ms-2">Wiadomości</button> na pasku nawigacji w
                                        prawym górnym rogu</li>
                                </ol>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">📅</div>
                            <div>
                                <strong>Wydarzenie</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Przejdź do <a href="/nextEvents">listy wydarzeń</a></li>
                                    <li>Użyj przycisków w prawym górnym rogu, aby przeglądać minione wydarzenia</li>
                                    <li>Kliknij wiersz wydarzenia, a następnie <button class="btn btn-warning btn-sm
                                        ms-2">Wiadomości</button></li>
                                </ol>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3" style="font-size:1.75rem; line-height:1;">👥</div>
                            <div>
                                <strong>Grupa</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Przejdź do <a href="/user/directory">katalogu</a></li>
                                    <li>Kliknij na grupę</li>
                                    <li>Jeśli jesteś członkiem grupy, pojawi się przycisk <button class="btn btn-warning btn-sm
                                        ms-2">Wiadomości</button></li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 border-top pt-3">
                        <div class="d-flex align-items-start">
                            <div class="me-3 fs-3 lh-1">🔒</div>
                            <div>
                                <strong>Wiadomość prywatna</strong>
                                <ol class="text-muted small ps-3 mt-1">
                                    <li>Przejdź do <a href="/user/directory">katalogu</a></li>
                                    <li>Otwórz prezentację członka, z którym chcesz się skontaktować</li>
                                    <li>Kliknij <button class="btn btn-warning btn-sm ms-2">Wiadomość</button></li>
                                </ol>
                                <p class="text-muted small mb-1">Przycisk pojawia się tylko wtedy, gdy ten członek figuruje w katalogu i
                                    akceptuje prywatne wiadomości.</p>
                                <p class="text-muted small mb-0">Aby samemu je otrzymywać, <a href="/user/presentation/edit">edytuj swoją
                                    prezentację</a>: wybierz figurowanie w katalogu i akceptowanie prywatnych wiadomości.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>'
WHERE Name = 'Help_Messages';
SQL);

        return 154;
    }
}
