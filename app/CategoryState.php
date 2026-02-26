<?php

namespace App;

enum CategoryState: string
{
    case ACTIVE = 'active';
    case HIDDEN = 'hidden';
    case DELETED = 'deleted';
}
