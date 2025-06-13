<?php

namespace App\Entity\Blok;

use Storyblok\Bundle\Block\Attribute\AsBlock;
use Webmozart\Assert\Assert;

#[AsBlock(name: 'teaser', template: 'blocks/teaser.html.twig')]
final class TeaserBlock
{
    public string $headline;

    public string $uid;

    public ?string $editable = null;

    public function __construct(array $values)
    {
        Assert::keyExists($values, 'headline');
        $this->headline = $values['headline'];

        Assert::keyExists($values, '_uid');
        $this->uid = $values['_uid'];

        $this->editable = $values['_editable'] ?? null;
    }
}
