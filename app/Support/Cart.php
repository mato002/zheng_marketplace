<?php

namespace App\Support;

use App\Models\Service;
use Illuminate\Support\Collection;

class Cart
{
    protected const SESSION_KEY = 'cart.items';

    /**
     * @return array<int, int> service_id => quantity
     */
    public static function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function isEmpty(): bool
    {
        return self::count() === 0;
    }

    public static function has(int $serviceId): bool
    {
        return isset(self::raw()[$serviceId]);
    }

    public static function add(Service $service, int $quantity = 1): void
    {
        abort_unless(self::purchasable($service), 422, 'This service cannot be added to the cart.');

        $items = self::raw();
        $items[$service->id] = min(99, ($items[$service->id] ?? 0) + max(1, $quantity));
        session([self::SESSION_KEY => $items]);
    }

    public static function update(int $serviceId, int $quantity): void
    {
        $items = self::raw();

        if ($quantity <= 0) {
            unset($items[$serviceId]);
        } else {
            $items[$serviceId] = min(99, $quantity);
        }

        session([self::SESSION_KEY => $items]);
    }

    public static function remove(int $serviceId): void
    {
        $items = self::raw();
        unset($items[$serviceId]);
        session([self::SESSION_KEY => $items]);
    }

    public static function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @return Collection<int, array{service: Service, quantity: int, line_total: float}>
     */
    public static function lines(): Collection
    {
        $items = self::raw();

        if ($items === []) {
            return collect();
        }

        $services = Service::query()
            ->whereIn('id', array_keys($items))
            ->where('status', 'active')
            ->where('price_type', 'fixed')
            ->where('price', '>', 0)
            ->get()
            ->keyBy('id');

        return collect($items)
            ->map(function (int $quantity, int $serviceId) use ($services) {
                $service = $services->get($serviceId);

                if (! $service) {
                    return null;
                }

                return [
                    'service' => $service,
                    'quantity' => $quantity,
                    'line_total' => round((float) $service->price * $quantity, 2),
                ];
            })
            ->filter()
            ->values();
    }

    public static function subtotal(): float
    {
        return round((float) self::lines()->sum('line_total'), 2);
    }

    public static function sync(): void
    {
        $validIds = self::lines()->pluck('service.id')->all();
        $items = collect(self::raw())
            ->only($validIds)
            ->all();

        session([self::SESSION_KEY => $items]);
    }

    public static function purchasable(Service $service): bool
    {
        return $service->status === 'active'
            && $service->price_type === 'fixed'
            && (float) $service->price > 0;
    }
}
