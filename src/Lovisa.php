<?php

declare(strict_types=1);

namespace MythicalCreatures;

class Lovisa
{
    private string $title;

    /**
     * @var string[]
     */
    private array $characteristics;

    /**
     * @param string[]|null $characteristics
     */
    public function __construct(string $title, ?array $characteristics = null)
    {
        $this->title = $title;
        $this->characteristics = $characteristics ?? ['brilliant'];
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @return string[]
     */
    public function getCharacteristics(): array
    {
        return $this->characteristics;
    }

    public function isBrilliant(): bool
    {
        return \in_array('brilliant', $this->characteristics, true);
    }

    public function isKind(): bool
    {
        return \in_array('kind', $this->characteristics, true);
    }

    public function say(string $sentence): string
    {
        return '**;* ' . $sentence . ' **;*';
    }
}