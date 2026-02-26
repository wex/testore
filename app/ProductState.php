<?php

namespace App;

enum ProductState: string
{
    case ACTIVE = 'active';
    case HIDDEN = 'hidden';
    case DELETED = 'deleted';
}
