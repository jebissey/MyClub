<?php

declare(strict_types=1);

namespace tests\models;

class QuizDataHelperTest extends DataHelperTestCase
{
    public function testQueriedColumnsExistInDatabaseSchema(): void
    {
        $pdo = $this->openDatabaseCopyOrSkip();

        $this->assertColumnsExist($pdo, 'Quiz', [
            'Id', 'Title', 'Description', 'CreatedBy', 'Mode', 'Duration', 'IdGroup', 'OnlyForMembers',
            'IsActive', 'RegistrationStart', 'RegistrationEnd', 'StartedAt', 'CurrentQuestion',
            'QuestionStartedAt', 'FinishedAt',
        ]);
        $this->assertColumnsExist($pdo, 'QuizQuestion', ['Id', 'IdQuiz', 'Position', 'Label', 'Duration']);
        $this->assertColumnsExist($pdo, 'QuizAnswer', ['Id', 'IdQuestion', 'Position', 'Label', 'IsCorrect']);
        $this->assertColumnsExist($pdo, 'QuizParticipation', ['Id', 'IdQuiz', 'StartedAt']);
        $this->assertColumnsExist($pdo, 'QuizResponse', ['IdParticipation']);
        $this->assertColumnsExist($pdo, 'Individual', ['Id', 'FirstName', 'LastName']);
        $this->assertColumnsExist($pdo, 'Group', ['Id', 'Name']);
        $this->assertColumnsExist($pdo, 'MemberGroup', ['IdGroup', 'IdMember']);
    }
}