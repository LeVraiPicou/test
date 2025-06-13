<?php

namespace App\Entity\Blok;

use Storyblok\Bundle\Block\Attribute\AsBlock;
use Webmozart\Assert\Assert;

#[AsBlock(name: 'grid', template: 'blocks/grid.html.twig')]
final class GridBlock
{
    public array $columns;
    public string $uid;
    public ?string $editable = null;

    public function __construct(array $values)
    {
        Assert::keyExists($values, 'columns');
        $this->columns = $values['columns'];

        Assert::keyExists($values, '_uid');
        $this->uid = $values['_uid'];

        $this->editable = $values['_editable'] ?? null;
    }
}
