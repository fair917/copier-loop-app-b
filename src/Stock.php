<?php

declare(strict_types=1);

namespace App;

final class Stock
{
    /** @var list<array{cost: int, quantity: int}> */
    private array $items = [];

    public function receive(int $cost, int $quantity): void
    {
        $this->items[] = ['cost' => $cost, 'quantity' => $quantity];
    }

    /** 在庫の評価額（円）。 */
    public function value(): int
    {
        return array_sum(array_map(static fn (array $i): int => $i['cost'] * $i['quantity'], $this->items));
    }
}
