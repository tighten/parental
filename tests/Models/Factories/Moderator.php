<?php

namespace Parental\Tests\Models\Factories;

use Parental\HasParent;
use Parental\HasParentFactory;

class Moderator extends User
{
    use HasParent;
    use HasParentFactory;
}
