<?php

namespace App\Libraries;

class PizzaCatalog
{
    public const DELIVERY_FEE = 49;
    public const TAX_RATE = 0.05;
    public const TOPPING_PRICE = 40;

    private array $categories = [
        'All', 'Classic Pizzas', 'Premium Pizzas', 'Veg Pizzas',
        'Non-Veg Pizzas', 'Sides', 'Drinks', 'Desserts',
    ];

    private array $sizes = ['Regular', 'Medium', 'Large'];
    private array $sizeInches = ['Regular' => '7"', 'Medium' => '10"', 'Large' => '13"'];
    private array $sizeAdd = ['Regular' => 0, 'Medium' => 80, 'Large' => 150];
    private array $crusts = ['Classic', 'Thin Crust', 'Cheese Burst'];
    private array $crustAdd = ['Classic' => 0, 'Thin Crust' => 0, 'Cheese Burst' => 60];
    private array $toppings = ['Extra Cheese', 'Jalapeños', 'Olives', 'Mushrooms', 'Paneer', 'Chicken', 'Pepperoni'];

    private array $pizzas = [
        [
            'id' => 1,
            'name' => 'Margherita',
            'category' => 'Classic Pizzas',
            'veg' => true,
            'basePrice' => 249,
            'rating' => 4.5,
            'reviews' => 1283,
            'desc' => 'Fresh tomato sauce, creamy mozzarella, and garden-fresh basil on hand-stretched dough.',
            'ingredients' => [
                'Tomato Sauce',
                'Fresh Mozzarella',
                'Basil',
                'Olive Oil',
                'Sea Salt'
            ],
            'img' => 'photo-1513104890138-7c749659a591'
        ],
        [
            'id' => 2,
            'name' => 'Farmhouse',
            'category' => 'Veg Pizzas',
            'veg' => true,
            'basePrice' => 299,
            'rating' => 4.3,
            'reviews' => 876,
            'desc' => 'Garden-fresh capsicum, mushroom, onion, and tomato on rich mozzarella.',
            'ingredients' => [
                'Capsicum',
                'Onion',
                'Mushroom',
                'Tomato',
                'Mozzarella',
                'Mixed Herbs'
            ],
            'img' => 'photo-1574071318508-1cdbab80d002'
        ],
        [
            'id' => 3,
            'name' => 'Paneer Tikka',
            'category' => 'Veg Pizzas',
            'veg' => true,
            'basePrice' => 349,
            'rating' => 4.6,
            'reviews' => 1104,
            'desc' => 'Tandoori-spiced paneer, bell peppers, and caramelized onions on tikka sauce.',
            'ingredients' => [
                'Paneer',
                'Bell Peppers',
                'Onion',
                'Tikka Sauce',
                'Coriander',
                'Chaat Masala'
            ],
            'img' => 'photo-1565299624946-b28f40a0ae38'
        ],
        [
            'id' => 4,
            'name' => 'Mexican Green Wave',
            'category' => 'Veg Pizzas',
            'veg' => true,
            'basePrice' => 329,
            'rating' => 4.4,
            'reviews' => 692,
            'desc' => 'Jalapeños, paprika, and crunchy onions on zesty green herb sauce.',
            'ingredients' => [
                'Jalapeños',
                'Capsicum',
                'Red Paprika',
                'Onion',
                'Green Herb Sauce',
                'Mozzarella'
            ],
            'img' => 'photo-1528137871618-79d2761e3fd5'
        ],
        [
            'id' => 5,
            'name' => 'BBQ Chicken',
            'category' => 'Non-Veg Pizzas',
            'veg' => false,
            'basePrice' => 399,
            'rating' => 4.7,
            'reviews' => 1891,
            'desc' => 'Smoky BBQ-glazed grilled chicken, caramelized onions, tangy BBQ drizzle.',
            'ingredients' => [
                'BBQ Chicken',
                'Caramelized Onion',
                'BBQ Sauce',
                'Mozzarella',
                'Smoked Paprika'
            ],
            'img' => 'photo-1590947132387-155cc02f3212'
        ],
        [
            'id' => 6,
            'name' => 'Chicken Pepperoni',
            'category' => 'Non-Veg Pizzas',
            'veg' => false,
            'basePrice' => 449,
            'rating' => 4.8,
            'reviews' => 2341,
            'desc' => 'Double-layered chicken pepperoni with rich tomato and a blanket of mozzarella.',
            'ingredients' => [
                'Chicken Pepperoni',
                'Rich Tomato Sauce',
                'Mozzarella',
                'Oregano',
                'Chilli Flakes'
            ],
            'img' => 'photo-1506354666786-959d6d497f1a'
        ],
        [
            'id' => 7,
            'name' => 'Peri Peri Chicken',
            'category' => 'Non-Veg Pizzas',
            'veg' => false,
            'basePrice' => 379,
            'rating' => 4.5,
            'reviews' => 1023,
            'desc' => 'Grilled chicken in fiery peri peri sauce with capsicum and red onion.',
            'ingredients' => [
                'Peri Peri Chicken',
                'Capsicum',
                'Red Onion',
                'Peri Peri Sauce',
                'Mozzarella'
            ],
            'img' => 'photo-1595854341625-f33ee10dbf94'
        ],
        [
            'id' => 8,
            'name' => 'Meat Lovers',
            'category' => 'Premium Pizzas',
            'veg' => false,
            'basePrice' => 499,
            'rating' => 4.9,
            'reviews' => 3102,
            'desc' => 'The ultimate feast — chicken, pepperoni, sausage, and smoked bacon in every bite.',
            'ingredients' => [
                'Grilled Chicken',
                'Pepperoni',
                'Sausage',
                'Smoked Bacon',
                'Mozzarella',
                'Tomato Sauce'
            ],
            'img' => 'photo-1571407970349-bc81e71e9468'
        ],
        [
            'id' => 9,
            'name' => 'Four Cheese',
            'category' => 'Premium Pizzas',
            'veg' => true,
            'basePrice' => 429,
            'rating' => 4.7,
            'reviews' => 1567,
            'desc' => 'Mozzarella, cheddar, parmesan, and smoky gouda melted in every bite.',
            'ingredients' => [
                'Mozzarella',
                'Cheddar',
                'Parmesan',
                'Gouda',
                'White Garlic Sauce',
                'Herbs'
            ],
            'img' => 'photo-1604382354936-07c5d9983bd3'
        ],
        [
            'id' => 10,
            'name' => 'Spicy Chicken',
            'category' => 'Non-Veg Pizzas',
            'veg' => false,
            'basePrice' => 369,
            'rating' => 4.4,
            'reviews' => 789,
            'desc' => 'Spiced chicken, capsicum, black olives, and a drizzle of sriracha.',
            'ingredients' => [
                'Spiced Chicken',
                'Capsicum',
                'Black Olives',
                'Sriracha Sauce',
                'Mozzarella',
                'Chilli Flakes'
            ],
            'img' => 'photo-1548369937-47519962c11a'
        ],
        [
            'id' => 11,
            'name' => 'Garlic Bread',
            'category' => 'Sides',
            'veg' => true,
            'basePrice' => 129,
            'rating' => 4.5,
            'reviews' => 934,
            'desc' => 'Crispy toasted bread with garlic butter and herb seasoning.',
            'ingredients' => [
                'Bread',
                'Garlic Butter',
                'Herbs',
                'Parmesan'
            ],
            'img' => 'photo-1573140247632-f8fd74997d5c'
        ],
        [
            'id' => 12,
            'name' => 'Coke 500ml',
            'category' => 'Drinks',
            'veg' => true,
            'basePrice' => 60,
            'rating' => 4.2,
            'reviews' => 412,
            'desc' => 'Ice-cold Coca-Cola — the perfect pizza companion.',
            'ingredients' => [
                'Coca-Cola'
            ],
            'img' => 'photo-1581006852262-e4307cf6a807'
        ],
        [
            'id' => 13,
            'name' => 'Choco Lava Cake',
            'category' => 'Desserts',
            'veg' => true,
            'basePrice' => 149,
            'rating' => 4.8,
            'reviews' => 1203,
            'desc' => 'Warm chocolate cake with a gooey molten center and vanilla ice cream.',
            'ingredients' => [
                'Dark Chocolate',
                'Butter',
                'Eggs',
                'Vanilla Ice Cream'
            ],
            'img' => 'photo-1563805042-7684c019e1cb'
        ]
    ];

    public function all(): array { return $this->pizzas; }
    public function categories(): array { return $this->categories; }
    public function sizes(): array { return $this->sizes; }
    public function sizeInches(): array { return $this->sizeInches; }
    public function sizeAdd(): array { return $this->sizeAdd; }
    public function crusts(): array { return $this->crusts; }
    public function crustAdd(): array { return $this->crustAdd; }
    public function toppings(): array { return $this->toppings; }

    public function find(int $id): ?array
    {
        foreach ($this->pizzas as $pizza) {
            if ((int) $pizza['id'] === $id) return $pizza;
        }
        return null;
    }

    public function imageUrl(string $id, int $w = 600, int $h = 500): string
    {
        return "https://images.unsplash.com/{$id}?w={$w}&h={$h}&fit=crop&auto=format";
    }

    public function calculateUnit(array $pizza, string $size, string $crust, array $toppings): int
    {
        return (int) $pizza['basePrice']
            + ($this->sizeAdd[$size] ?? 0)
            + ($this->crustAdd[$crust] ?? 0)
            + (count($toppings) * self::TOPPING_PRICE);
    }

    public function promoDiscount(string $code, int $subtotal): int
    {
        return match (strtoupper(trim($code))) {
            'FIRST20' => (int) round($subtotal * 0.20),
            'B1G1' => 100,
            'CROSTALOVE' => 50,
            'COMBO299' => 60,
            default => 0,
        };
    }
}
