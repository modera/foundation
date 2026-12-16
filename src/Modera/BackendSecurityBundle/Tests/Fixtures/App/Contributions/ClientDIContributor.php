<?php

namespace Modera\BackendSecurityBundle\Tests\Fixtures\App\Contributions;

use Modera\BackendSecurityBundle\Section\Section;
use Modera\ExpanderBundle\Ext\ContributorInterface;

class ClientDIContributor implements ContributorInterface
{
    public function getItems(): array
    {
        return [
            new Section('section1', 'Section 1', 'x1@SampleFont', 'Some.ui.class'),
        ];
    }
}
