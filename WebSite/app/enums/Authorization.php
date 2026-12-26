<?php

declare(strict_types=1);

namespace app\enums;

enum Authorization: string
{
    case BackupManager = 'BackupManager';
    case CipherManager = 'CipherManager';
    case CommunicationManager = 'CommunicationManager';
    case Editor = 'Editor';
    case EventDesigner = 'EventDesigner';
    case EventManager = 'EventManager';
    case ExerciseDesigner = 'ExerciseDesigner';
    case HomeDesigner = 'HomeDesigner';
    case KanbanDesigner = 'KanbanDesigner';
    case LoanDesigner = 'LoanDesigner';
    case LoanManager = 'LoanManager';
    case MenuDesigner = 'MenuDesigner';
    case PersonManager = 'PersonManager';
    case QuizManager = 'QuizManager';
    case Redactor = 'Redactor';
    case Translator = 'Translator';
    case VisitorInsights = 'VisitorInsights';
    case Webmaster = 'Webmaster';
}
