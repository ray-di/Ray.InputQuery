<?php

declare(strict_types=1);

namespace Ray\InputQuery;

use Ray\InputQuery\Attribute\Input;

final class CamelCaseController
{
    /** @param array<CamelCaseInput> $teamMembers */
    public function onPost(
        #[Input]
        CamelCaseInput $teamLeader,
        #[Input(item: CamelCaseInput::class)]
        array $teamMembers,
    ): void {
    }
}
