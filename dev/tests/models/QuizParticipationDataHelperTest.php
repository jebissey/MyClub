<?php

declare(strict_types=1);

namespace tests\models;

class QuizParticipationDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        $this->assertColumnsExist($pdo, 'QuizParticipation', [
            'Id', 'IdQuiz', 'IdIndividual', 'Token', 'Name', 'StartedAt', 'FinishedAt', 'CurrentQuestion',
        ]);
        $this->assertColumnsExist($pdo, 'QuizResponse', [
            'IdParticipation', 'IdQuestion', 'ShownAt', 'AnswerIds', 'IsClosed',
        ]);
    }
}