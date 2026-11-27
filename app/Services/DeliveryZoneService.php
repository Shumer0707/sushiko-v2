<?php

namespace App\Services;

class DeliveryZoneService
{
    public function options(): array
    {
        return [
            'city' => $this->sortOptions(collect(config('shop.delivery_zones.city', []))
                ->map(fn (string $code) => $this->option($code, 'city'))
                ->all()),
            'suburbs' => $this->sortOptions(collect(config('shop.delivery_zones.suburbs', []))
                ->map(fn ($price, string $code) => $this->option($code, 'suburb', (float) $price))
                ->values()
                ->all()),
        ];
    }

    public function codes(): array
    {
        return [
            ...config('shop.delivery_zones.city', []),
            ...array_keys(config('shop.delivery_zones.suburbs', [])),
        ];
    }

    public function find(?string $code): ?array
    {
        if (!$code) {
            return null;
        }

        if (in_array($code, config('shop.delivery_zones.city', []), true)) {
            return $this->option($code, 'city');
        }

        $suburbs = config('shop.delivery_zones.suburbs', []);

        if (array_key_exists($code, $suburbs)) {
            return $this->option($code, 'suburb', (float) $suburbs[$code]);
        }

        return null;
    }

    public function calculateCost(string $code, float $subtotal): float
    {
        $zone = $this->find($code);

        if (!$zone) {
            throw new \InvalidArgumentException("Unknown delivery zone: {$code}");
        }

        if ($zone['group'] === 'suburb') {
            return (float) $zone['price'];
        }

        $standardFrom = (float) config('shop.standard_delivery_min_amount', 200);
        $highFee = (float) config('shop.high_delivery_cost', 100);
        $freeFrom = (float) config('shop.free_delivery_amount', 0);
        $standardFee = (float) config('shop.delivery_cost', 0);

        if ($subtotal < $standardFrom) {
            return $highFee;
        }

        if ($freeFrom <= 0 || $subtotal < $freeFrom) {
            return $standardFee;
        }

        return 0;
    }

    public function minimumOrderAmount(string $code): float
    {
        $zone = $this->find($code);

        return ($zone['group'] ?? null) === 'suburb'
            ? (float) config('shop.suburb_min_order_amount', 395)
            : 0;
    }

    private function option(string $code, string $group, ?float $price = null): array
    {
        return [
            'code' => $code,
            'name' => __("delivery.zones.{$code}"),
            'group' => $group,
            'price' => $price,
        ];
    }

    private function sortOptions(array $options): array
    {
        $collator = class_exists(\Collator::class)
            ? new \Collator(app()->getLocale())
            : null;

        usort($options, function (array $left, array $right) use ($collator): int {
            $result = $collator
                ? $collator->compare($left['name'], $right['name'])
                : strnatcasecmp($left['name'], $right['name']);

            return $result ?: strcmp($left['code'], $right['code']);
        });

        return $options;
    }
}
