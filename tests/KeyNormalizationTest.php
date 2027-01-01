<?php

declare(strict_types=1);

namespace Ray\InputQuery;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Ray\Di\Injector;
use ReflectionMethod;

final class KeyNormalizationTest extends TestCase
{
    private InputQuery $inputQuery;

    protected function setUp(): void
    {
        $this->inputQuery = new InputQuery(new Injector());
    }

    /** @return array<string, array{array<string, mixed>}> */
    public static function keys(): array
    {
        return [
            'camelCase' => [['firstName' => 'a', 'maxItems' => '3', 'tagIds' => ['1']]],
            'snake_case' => [['first_name' => 'a', 'max_items' => '3', 'tag_ids' => ['1']]],
            'kebab-case' => [['first-name' => 'a', 'max-items' => '3', 'tag-ids' => ['1']]],
            'PascalCase' => [['FirstName' => 'a', 'MaxItems' => '3', 'TagIds' => ['1']]],
        ];
    }

    /** @param array<string, mixed> $query */
    #[DataProvider('keys')]
    public function testKeyReachesCamelCaseParameter(array $query): void
    {
        $input = $this->inputQuery->newInstance(CamelCaseInput::class, $query);

        $this->assertEquals(new CamelCaseInput('a', 3, ['1']), $input);
    }

    public function testSameNameComesFirst(): void
    {
        $input = $this->inputQuery->newInstance(CamelCaseInput::class, [
            'first_name' => 'snake',
            'firstName' => 'same',
            'max_items' => '3',
            'maxItems' => null,
        ]);

        $this->assertEquals(new CamelCaseInput('same', 10), $input);
    }

    public function testNestedAndItemKeys(): void
    {
        $args = $this->inputQuery->getArguments(new ReflectionMethod(CamelCaseController::class, 'onPost'), [
            'team_leader' => ['first_name' => 'a'],
            'team_members' => [['first_name' => 'b', 'max_items' => '3']],
        ]);

        $this->assertEquals([new CamelCaseInput('a'), [new CamelCaseInput('b', 3)]], $args);
    }

    public function testListIsNotMatched(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Required parameter "firstName" is missing');

        $this->inputQuery->newInstance(CamelCaseInput::class, ['a', 'b']);
    }
}
