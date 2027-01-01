<?php

declare(strict_types=1);

namespace Ray\InputQuery;

use Ray\InputQuery\Attribute\Input;

final class CamelCaseInput
{
    /** @param list<string>|null $tagIds */
    public function __construct(
        #[Input]
        public readonly string $firstName,
        #[Input]
        public readonly int $maxItems = 10,
        #[Input]
        public readonly array|null $tagIds = null,
    ) {
    }
}
