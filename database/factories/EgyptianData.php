<?php

namespace Database\Factories;

class EgyptianData
{
    private const FIRST_NAMES = [
        'Ahmed', 'Mohamed', 'Mahmoud', 'Mostafa', 'Omar', 'Youssef',
        'Karim', 'Amr', 'Tarek', 'Hassan', 'Hossam', 'Khaled',
        'Mina', 'Peter', 'George', 'Mariam', 'Nour', 'Fatma',
        'Aya', 'Salma', 'Sara', 'Menna', 'Nadia', 'Farah',
    ];

    private const LAST_NAMES = [
        'Mohamed', 'Ali', 'Hassan', 'Ibrahim', 'Mahmoud', 'Mostafa',
        'Sayed', 'Abdelrahman', 'Fathy', 'Samir', 'Naguib', 'Adel',
        'Kamel', 'Hegazy', 'Gaber', 'Younis', 'Rashad', 'Khalil',
    ];

    private const CITIES = [
        'Cairo', 'Giza', 'Alexandria', 'Mansoura', 'Tanta',
        'Ismailia', 'Port Said', 'Suez', 'Aswan', 'Luxor',
        'Zagazig', 'Banha', 'Fayoum', 'Minya', 'Assiut',
    ];

    public static function name(): string
    {
        return fake()->randomElement(self::FIRST_NAMES).' '.fake()->randomElement(self::LAST_NAMES);
    }

    public static function email(string $name): string
    {
        $username = strtolower(str_replace(' ', '.', $name));
        $suffix = fake()->unique()->numerify('####');

        return $username.$suffix.'@'.fake()->randomElement([
            'gmail.com',
            'outlook.com',
            'yahoo.com',
        ]);
    }

    public static function city(): string
    {
        return fake()->randomElement(self::CITIES);
    }

    public static function address(): string
    {
        $areas = [
            'Nasr City', 'Heliopolis', 'Maadi', 'Dokki', 'Mohandessin',
            'Faisal', 'Haram', 'October Gardens', 'Sheikh Zayed',
            'Smouha', 'Miami', 'Sidi Gaber', 'Mansheya',
        ];

        return fake()->numberBetween(1, 150).' '.fake()->randomElement([
            'Tahrir Street', 'El Nasr Street', 'Ahmed Orabi Street',
            'Gamal Abdel Nasser Street', 'El Geish Street',
        ]).', '.fake()->randomElement($areas).', '.self::city().', Egypt';
    }

    public static function phone(): string
    {
        return '01'.fake()->randomElement(['0', '1', '2', '5'])
            .fake()->unique()->numerify('########');
    }
}
