<?php
/*
|--------------------------------------------------------------------------
| Website content (rooms, views, food, experiences, gallery, reviews)
| Edit text / prices / images here – the page updates automatically.
| Prices are SAMPLE prices. Images are sample photos: replace with your own
| (put files in assets/ and use e.g. 'assets/my-room.jpg' instead of img('...')).
|--------------------------------------------------------------------------
*/

function img(string $id, int $w = 1000): string
{
    return 'https://images.unsplash.com/photo-' . $id . '?auto=format&fit=crop&w=' . $w . '&q=80';
}

$DATA = [];

$DATA['mealPlans'] = ['Room only', 'Breakfast included', 'Breakfast + Dinner', 'All meals included'];
$DATA['guestOptions'] = ['1', '2', '3', '4', '5', '6+'];

/* ---------------- Rooms ---------------- */
$DATA['rooms'] = [
    [
        'name' => 'Deluxe Room', 'tag' => 'Relax & recharge', 'price' => 3500, 'guests' => '2 guests', 'size' => '32 m²',
        'desc' => 'A warm, comfortable retreat with a king bed, garden-facing balcony and a calm, airy feel.',
        'amenities' => ['King bed', 'Air conditioning', 'Balcony', 'Smart TV', 'Free Wi-Fi', 'Tea & coffee maker'],
        'photos' => [img('1611892440504-42a792e24d32'), img('1631049307264-da0ec9d70304'), img('1618773928121-c32242e63f39'), img('1566073771259-6a8506099945')],
    ],
    [
        'name' => 'Ocean View Suite', 'tag' => 'A little more luxury', 'price' => 6500, 'guests' => '2–3 guests', 'size' => '48 m²',
        'desc' => 'A generous suite with a living area and a private balcony that looks straight onto the sea.',
        'amenities' => ['Sea-facing balcony', 'Living area', 'Bathtub', 'Mini bar', 'Free Wi-Fi', 'Breakfast in room'],
        'photos' => [img('1590490360182-c33d57733427'), img('1582719508461-905c673771fd'), img('1578683010236-d716f9a3f461'), img('1540541338287-41700207dee6')],
    ],
    [
        'name' => 'Private Pool Villa', 'tag' => 'Your private escape', 'price' => 12000, 'guests' => '2–5 guests', 'size' => '110 m²',
        'desc' => 'Your own villa with a private pool, garden and open-air dining deck for a truly exclusive stay.',
        'amenities' => ['Private pool', 'Garden & deck', '2 bedrooms', 'Butler service', 'Outdoor dining', 'Free Wi-Fi'],
        'photos' => [img('1600607687939-ce8a6c25118c'), img('1575429198097-0414ec08e8cd'), img('1582719508461-905c673771fd'), img('1520250497591-112f2f40a3f4')],
    ],
];

/* ---------------- Resort views ---------------- */
$DATA['views'] = [
    ['key' => 'sea',    'label' => 'Sea View',    'img' => img('1507525428034-b723cf961d3e', 1600), 'title' => 'Wake up to the sea',
     'text' => 'Open your curtains to endless blue. Sea-view suites and the beachfront deck face the sunrise, with the sound of waves all day.'],
    ['key' => 'pool',   'label' => 'Pool View',   'img' => img('1575429198097-0414ec08e8cd', 1600), 'title' => 'Poolside calm',
     'text' => 'A turquoise infinity pool, shaded loungers and a swim-up bar. Rooms around the courtyard open right onto the water.'],
    ['key' => 'garden', 'label' => 'Garden View', 'img' => img('1520250497591-112f2f40a3f4', 1600), 'title' => 'Tropical garden',
     'text' => 'Palms, frangipani and winding walkways. Garden rooms and villas are the quietest corner of the resort.'],
    ['key' => 'sunset', 'label' => 'Sunset Deck', 'img' => img('1520454974749-611b7248ffdb', 1600), 'title' => 'Golden hour on the deck',
     'text' => 'Evenings are for the sunset deck: soft music, a cold drink and the whole sky turning gold over the water.'],
];

/* ---------------- Food ---------------- */
$DATA['dishes'] = [
    ['name' => 'Coastal Seafood Platter', 'desc' => 'Grilled fish, prawns and calamari with lemon-garlic butter.', 'img' => img('1559339352-11d035aa65de', 1200)],
    ['name' => 'Andhra Spicy Specials',   'desc' => 'Authentic Andhra curries, biryani and gongura classics.',    'img' => img('1504674900247-0877df9cc836', 1200)],
    ['name' => 'Sunrise Breakfast',       'desc' => 'Fresh fruit, dosa, idli, eggs and baked goods every morning.', 'img' => img('1482049016688-2d3e1b311543', 1200)],
    ['name' => 'Beachside Grill',         'desc' => 'Charcoal grills and live BBQ evenings on the sand.',          'img' => img('1555939594-58d7cb561ad1', 1200)],
    ['name' => 'Chef\'s Dinner',          'desc' => 'Candle-lit dinners at the restaurant or on your villa deck.',  'img' => img('1414235077428-338989a2e8c0', 1200)],
];

$DATA['menu'] = [
    'Breakfast' => [
        ['Idli, Vada & Sambar', 'Soft idlis with crisp vada, sambar and chutneys', 180, true],
        ['Masala Dosa', 'Crisp dosa with potato masala and coconut chutney', 200, true],
        ['Continental Breakfast', 'Eggs your way, toast, sausage, juice and fruit', 350, false],
        ['Fresh Fruit Bowl', 'Seasonal tropical fruit with honey and mint', 220, true],
    ],
    'Lunch' => [
        ['Andhra Veg Meals', 'Rice, dal, three curries, pulusu, pickle, papad, curd', 320, true],
        ['Chicken Biryani', 'Dum biryani with raita and mirchi ka salan', 420, false],
        ['Gongura Mutton', 'Slow-cooked mutton with tangy gongura leaves', 620, false],
        ['Paneer Butter Masala', 'Creamy tomato gravy with soft paneer, naan or rice', 380, true],
    ],
    'Dinner' => [
        ['Tandoori Platter', 'Chicken tikka, seekh kebab and fish tikka', 650, false],
        ['Veg Kofta Curry', 'Soft kofta in a rich cashew gravy', 360, true],
        ['Garlic Butter Prawns', 'Juicy prawns pan-tossed with garlic and herbs', 720, false],
        ['Wood-fired Pizza', 'Margherita or farmhouse, baked fresh', 450, true],
    ],
    'Seafood' => [
        ['Grilled Lobster', 'Half lobster with lemon butter and herbs', 1850, false],
        ['Fish Fry (Pomfret)', 'Masala-marinated whole pomfret, shallow fried', 780, false],
        ['Crab Masala', 'Coastal-style crab in a spicy coconut gravy', 890, false],
        ['Prawn Pulao', 'Fragrant rice cooked with fresh prawns', 560, false],
    ],
    'Drinks' => [
        ['Fresh Coconut Water', 'Straight from the tree', 90, true],
        ['Mango Smoothie', 'Thick alphonso mango with yoghurt', 180, true],
        ['Virgin Mojito', 'Mint, lime and sparkling soda', 200, true],
        ['Filter Coffee', 'Traditional South Indian filter coffee', 90, true],
    ],
];

$DATA['dining_hours'] = [
    ['Breakfast', '7:30 AM – 10:30 AM'], ['Lunch', '12:30 PM – 3:30 PM'], ['Evening snacks', '4:30 PM – 6:30 PM'], ['Dinner', '7:30 PM – 11:00 PM'],
];

/* ---------------- Experiences ---------------- */
$DATA['experiences'] = [
    ['name' => 'Infinity Pool',   'text' => 'Swim, float and sip. Open 7 AM to 9 PM.',               'img' => img('1575429198097-0414ec08e8cd')],
    ['name' => 'Ayurveda Spa',    'text' => 'Massages and rituals to melt the day away.',             'img' => img('1540555700478-4be289fbecef')],
    ['name' => 'Beach & Water Sports', 'text' => 'Kayaks, paddle boards and sunrise beach walks.',    'img' => img('1507525428034-b723cf961d3e')],
    ['name' => 'Candle-lit Dining', 'text' => 'Private dinners on the sand or your villa deck.',      'img' => img('1414235077428-338989a2e8c0')],
    ['name' => 'Bonfire Nights',  'text' => 'Live music, grills and stars on the beach.',             'img' => img('1520454974749-611b7248ffdb')],
    ['name' => 'Events & Weddings', 'text' => 'Beachfront ceremonies, parties and corporate retreats.', 'img' => img('1566073771259-6a8506099945')],
];

/* ---------------- Gallery ---------------- */
$DATA['gallery'] = [
    ['cat' => 'resort', 'cap' => 'Resort life',      'src' => img('1571896349842-33c89424de2d')],
    ['cat' => 'rooms',  'cap' => 'Restful rooms',    'src' => img('1611892440504-42a792e24d32')],
    ['cat' => 'resort', 'cap' => 'Private villas',   'src' => img('1600607687939-ce8a6c25118c')],
    ['cat' => 'dining', 'cap' => 'Dining moments',   'src' => img('1414235077428-338989a2e8c0')],
    ['cat' => 'views',  'cap' => 'Poolside calm',    'src' => img('1575429198097-0414ec08e8cd')],
    ['cat' => 'views',  'cap' => 'The beach',        'src' => img('1507525428034-b723cf961d3e')],
    ['cat' => 'rooms',  'cap' => 'Ocean View Suite', 'src' => img('1590490360182-c33d57733427')],
    ['cat' => 'dining', 'cap' => 'Fresh seafood',    'src' => img('1559339352-11d035aa65de')],
    ['cat' => 'resort', 'cap' => 'Time to unwind',   'src' => img('1540541338287-41700207dee6')],
    ['cat' => 'views',  'cap' => 'Sunset deck',      'src' => img('1520454974749-611b7248ffdb')],
    ['cat' => 'resort', 'cap' => 'Garden walkways',  'src' => img('1520250497591-112f2f40a3f4')],
    ['cat' => 'rooms',  'cap' => 'Cosy bedrooms',    'src' => img('1631049307264-da0ec9d70304')],
];

/* ---------------- Reviews (SAMPLE – replace with real guest feedback) ---------------- */
$DATA['reviews'] = [
    ['“Waking up to the sound of waves and having breakfast by the pool – pure bliss. The staff treated us like family.”', 'Sample review · Honeymoon stay'],
    ['“The seafood dinner on the beach was the best meal of our trip. Rooms were spotless and the views are unreal.”', 'Sample review · Family holiday'],
    ['“Booked the private pool villa for our anniversary. Everything was perfect, from the decoration to the service.”', 'Sample review · Anniversary'],
];
