<?php

declare(strict_types=1);

namespace app\modules\Quiz\valueObjects;

use DateTimeImmutable;
use app\enums\QuizMode;
use app\helpers\To;

/**
 * Validated content of the quiz form.
 */
final readonly class QuizInput
{
    private const MAX_MINUTES = 1440;
    private const MAX_QUESTION_SECONDS = 3600;
    private const MAX_QUESTIONS = 100;
    private const MAX_ANSWERS = 20;

    /**
     * @param int $duration Seconds
     * @param list<QuestionData> $questions Empty when the form does not send them (locked quiz)
     */
    public function __construct(
        public string $title,
        public string $description,
        public QuizMode $mode,
        public int $duration,
        public ?int $idGroup,
        public bool $onlyForMembers,
        public bool $isActive,
        public ?string $registrationStart,
        public ?string $registrationEnd,
        public array $questions,
    ) {
    }

    /**
     * @param array<mixed> $form
     * @return self|null Null when the submitted data is invalid
     */
    public static function fromForm(array $form, bool $withQuestions): ?self
    {
        $title = trim(To::str($form['title'] ?? null));
        $mode = QuizMode::tryFrom(To::str($form['mode'] ?? null));
        $minutes = filter_var(
            $form['duration'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => self::MAX_MINUTES]]
        );
        $questions = $withQuestions ? self::readQuestions($form['questions'] ?? null) : [];

        if ($title === '' || $mode === null || $minutes === false || $questions === null) {
            return null;
        }

        $start = self::readDate($form['registrationStart'] ?? null);
        $end = self::readDate($form['registrationEnd'] ?? null);
        if ($mode === QuizMode::Live && ($start === null || $end === null || $end <= $start)) {
            return null;
        }

        $idGroup = To::str($form['idGroup'] ?? null);

        return new self(
            title: $title,
            description: trim(To::str($form['description'] ?? null)),
            mode: $mode,
            duration: $minutes * 60,
            idGroup: $idGroup === '' ? null : To::int($idGroup),
            onlyForMembers: ($form['membersOnly'] ?? null) !== null,
            isActive: ($form['isActive'] ?? null) !== null,
            registrationStart: $mode === QuizMode::Live ? $start : null,
            registrationEnd: $mode === QuizMode::Live ? $end : null,
            questions: $questions,
        );
    }

    private static function readDate(mixed $value): ?string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', To::str($value));

        return $date === false ? null : $date->format('Y-m-d H:i:s');
    }

    /**
     * @return list<QuestionData>|null Null when a question is invalid
     */
    private static function readQuestions(mixed $value): ?array
    {
        if (!is_array($value) || $value === [] || count($value) > self::MAX_QUESTIONS) {
            return null;
        }

        $questions = [];
        foreach ($value as $item) {
            $question = is_array($item) ? self::readQuestion($item) : null;
            if ($question === null) {
                return null;
            }
            $questions[] = $question;
        }

        return $questions;
    }

    /**
     * A question needs at least two answers, at least one of them being correct.
     *
     * @param array<mixed> $item
     */
    private static function readQuestion(array $item): ?QuestionData
    {
        $label = trim(To::str($item['label'] ?? null));
        $duration = filter_var(
            $item['duration'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => self::MAX_QUESTION_SECONDS]]
        );
        $rawAnswers = is_array($item['answers'] ?? null) ? $item['answers'] : [];

        $answers = [];
        $hasCorrect = false;
        foreach ($rawAnswers as $raw) {
            $text = is_array($raw) ? trim(To::str($raw['label'] ?? null)) : '';
            if (!is_array($raw) || $text === '') {
                return null;
            }
            $isCorrect = ($raw['correct'] ?? null) !== null;
            $hasCorrect = $hasCorrect || $isCorrect;
            $answers[] = new AnswerData(0, $text, $isCorrect);
        }

        if (
            $label === '' || $duration === false || !$hasCorrect
            || count($answers) < 2 || count($answers) > self::MAX_ANSWERS
        ) {
            return null;
        }

        return new QuestionData(0, $label, $duration, $answers);
    }
}
