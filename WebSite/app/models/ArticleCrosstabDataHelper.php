<?php

declare(strict_types=1);

namespace app\models;

use app\helpers\Application;
use app\models\CrosstabDataHelper;

/**
 * @phpstan-import-type CrosstabResult from CrosstabDataHelper
 */
final class ArticleCrosstabDataHelper extends Data
{
    public function __construct(Application $application, private readonly CrosstabDataHelper $crosstabDataHelper)
    {
        parent::__construct(
            $application->getPdo(),
            $application->getErrorManager(),
            $application->getPdoForLog()
        );
    }

    /**
     * @param array{start: string, end: string} $dateRange
     * @param string $rowsTitle Translated title of the rows (the audiences)
     * @param string $columnsTitle Translated title of the columns (the redactors)
     * @param string $everyoneLabel Translated audience of the articles open to all the visitors
     * @param string $membersOnlyLabel Translated audience of the articles reserved to the members of the club
     * @return CrosstabResult
     */
    public function getItems(
        array $dateRange,
        string $rowsTitle,
        string $columnsTitle,
        string $everyoneLabel,
        string $membersOnlyLabel
    ): array {
        $sql = "
            SELECT 
                i.FirstName || ' ' || i.LastName || 
                CASE 
                    WHEN i.NickName IS NOT NULL AND i.NickName != '' THEN ' (' || i.NickName || ')'
                    ELSE ''
                END AS columnForCrosstab,
                CASE 
                    WHEN g.Name IS NOT NULL THEN g.Name
                    WHEN a.OnlyForMembers = 0 THEN :everyoneLabel
                    WHEN a.OnlyForMembers = 1 THEN :membersOnlyLabel
                END AS rowForCrosstab,
                1 AS countForCrosstab
            FROM Individual i
            JOIN Article a ON i.Id = a.CreatedBy
            LEFT JOIN \"Group\" g ON g.Id = a.IdGroup
            WHERE a.LastUpdate BETWEEN :start AND :end
            AND a.PublishedBy IS NOT NULL
            ORDER BY i.LastName, i.FirstName
";
        return $this->crosstabDataHelper->generateCrosstab(
            $sql,
            [
                ':start' => $dateRange['start'],
                ':end' => $dateRange['end'],
                ':everyoneLabel' => $everyoneLabel,
                ':membersOnlyLabel' => $membersOnlyLabel,
            ],
            $rowsTitle,
            $columnsTitle,
        );
    }
}
