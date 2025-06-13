<?php

namespace App\Entity;

use Storyblok\Bundle\ContentType\ContentType;

final readonly class Page extends ContentType
{
    public string $uid;
    public string $id;
    public string $title;
    public array  $body;

    private \DateTimeImmutable $publishedAt;

    public ?string $editable;

    public function __construct(array $values)
    {
        $this->uid = $values['content']['_uid'];
        $this->id = $values['id'];
        $this->title = $values['slug'];
        $this->publishedAt = new \DateTimeImmutable($values['published_at']);
        $this->body  = $values['content']['body'] ?? [];
        $this->editable = $values['_editable'] ?? null;
    }

    public function publishedAt(): \DateTimeImmutable
    {
        return $this->publishedAt;
    }
}
