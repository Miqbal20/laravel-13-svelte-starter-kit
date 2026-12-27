<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case OnTrack = 'On track';
    case InProgress = 'In progress';
    case Planning = 'Planning';
    case Completed = 'Completed';
}
