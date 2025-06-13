<?php

namespace App\Entity\Blok;

use Storyblok\Bundle\Block\Attribute\AsBlock;
use Webmozart\Assert\Assert;

#[AsBlock(name: 'feature', template: 'blocks/feature.html.twig')]
final class FeatureBlock
{
    public string $name;
    public string $uid;

    public ?string $editable = null;
    public function __construct(array $values)
    {
        Assert::keyExists($values, 'name');
        $this->name = $values['name'];

        Assert::keyExists($values, '_uid');
        $this->uid = $values['_uid'];

        $this->editable = $values['_editable'] ?? null;
    }
}
