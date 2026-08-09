<?php
/**
 * AURA & CUIR - Luxury Product Database
 * Curated luxury women's leather bags dataset with Unsplash imagery
 */

$products = [
    1 => [
        'id' => 1,
        'name' => 'The Marquise Leather Tote',
        'tagline' => 'Handcrafted Full-Grain Italian Calfskin',
        'category' => 'Totes',
        'price' => 480.00,
        'original_price' => 560.00,
        'rating' => 4.9,
        'reviews_count' => 38,
        'badge' => 'Bestseller',
        'colors' => [
            ['name' => 'Espresso Brown', 'code' => '#2A1A18'],
            ['name' => 'Rose Blush', 'code' => '#D88A96'],
            ['name' => 'Cognac Tan', 'code' => '#8C5230'],
            ['name' => 'Noir Onyx', 'code' => '#141414']
        ],
        'materials' => 'Full-Grain Italian Calfskin, Rose Gold Hardware, Microfiber Suede Lining',
        'dimensions' => '14.5" W x 11.2" H x 5.8" D (Drop length: 9.5")',
        'images' => [
            'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'Architectural structure meets everyday versatility. The Marquise Tote features a spacious main compartment lined with plush faux suede, dual interior slip pockets, and a magnetic bridge closure. Crafted from supple full-grain Italian leather that ages gracefully over time.',
        'specs' => [
            'Closure' => 'Concealed Magnetic Snap Bridge',
            'Hardware' => 'Custom Rose Gold Plated Zinc Alloy',
            'Compartments' => '1 Main Cavity, 1 Zippered Pocket, 2 Key/Phone Slots',
            'Weight' => '2.1 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Sophia V.',
                'date' => 'July 14, 2026',
                'rating' => 5,
                'title' => 'Unmatched quality and craftsmanship',
                'comment' => 'The leather scent when unboxing was magical. The dark brown color is deep and expensive-looking, and the blush suede lining inside is such a gorgeous touch.'
            ],
            [
                'name' => 'Elena R.',
                'date' => 'June 28, 2026',
                'rating' => 5,
                'title' => 'My go-to daily work tote',
                'comment' => 'Fits my 14" laptop effortlessly without sacrificing elegant silhouette. Received countless compliments in the office.'
            ]
        ]
    ],
    2 => [
        'id' => 2,
        'name' => 'Seraphina Crossbody Flap',
        'tagline' => 'Iconic Quilted Elegance with Chain Strap',
        'category' => 'Crossbody',
        'price' => 320.00,
        'original_price' => 395.00,
        'rating' => 4.8,
        'reviews_count' => 29,
        'badge' => 'New',
        'colors' => [
            ['name' => 'Dusty Rose', 'code' => '#E08E9B'],
            ['name' => 'Dark Chocolate', 'code' => '#1F1311'],
            ['name' => 'Cream Pearl', 'code' => '#EFEBE4']
        ],
        'materials' => 'Quilted Lambskin, Polished Rose Gold Chain, Satin Twill Lining',
        'dimensions' => '9.8" W x 6.5" H x 3.2" D (Strap drop: 21.5")',
        'images' => [
            'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1598532163257-ae3c6b2524b6?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'The Seraphina Crossbody combines buttery quilted lambskin with a sparkling rose gold chain strap. Wear it cross-body for hands-free daytime polish, or double the strap for evening sophisticated shoulder wear.',
        'specs' => [
            'Closure' => 'Rotational Turn-Lock Clasp',
            'Hardware' => 'Heavyweight Rose Gold Chain',
            'Compartments' => 'Dual Accordion Sections + Back Slip Pocket',
            'Weight' => '1.4 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Camille L.',
                'date' => 'August 2, 2026',
                'rating' => 5,
                'title' => 'Stunning evening piece!',
                'comment' => 'The dusty rose hue against the dark brown chain hardware looks divine. Small but holds my phone, cards, lipstick and keys easily.'
            ]
        ]
    ],
    3 => [
        'id' => 3,
        'name' => 'Lumière Metallic Clutch',
        'tagline' => 'Sculptural Night Evening Minaudière',
        'category' => 'Clutches',
        'price' => 240.00,
        'original_price' => 290.00,
        'rating' => 4.9,
        'reviews_count' => 42,
        'badge' => 'Limited Edition',
        'colors' => [
            ['name' => 'Rose Gold Glam', 'code' => '#E5A4B0'],
            ['name' => 'Bronze Espresso', 'code' => '#3B2421']
        ],
        'materials' => 'Metallic Embossed Calfskin, Custom Metal Frame',
        'dimensions' => '8.2" W x 4.8" H x 2.0" D',
        'images' => [
            'https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1564422170194-896b89110ef8?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'Designed for galas, red carpet events, and moonlit dinners. The Lumière Clutch features a sculptural top clasp, sleek metallic leather grain, and a detachable snake chain.',
        'specs' => [
            'Closure' => 'Jeweled Kiss-Lock Clasp',
            'Hardware' => 'Polished Rose Gold',
            'Compartments' => 'Single Main Cavity with Card Slot',
            'Weight' => '0.9 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Isabelle T.',
                'date' => 'July 29, 2026',
                'rating' => 5,
                'title' => 'Pure luxury',
                'comment' => 'Feels heavy and solid in hand. The metallic sheen is subtle, not cheap. I used it for a black-tie gala and got endless compliments.'
            ]
        ]
    ],
    4 => [
        'id' => 4,
        'name' => 'Palais Structured Satchel',
        'tagline' => 'Architectural Top-Handle Luxury',
        'category' => 'Satchels',
        'price' => 510.00,
        'original_price' => 620.00,
        'rating' => 5.0,
        'reviews_count' => 19,
        'badge' => '20% OFF',
        'colors' => [
            ['name' => 'Espresso & Rose', 'code' => '#2A1A18'],
            ['name' => 'Blush Nude', 'code' => '#F4C2C2']
        ],
        'materials' => 'Grainy Saffiano Leather, Protective Bottom Feet',
        'dimensions' => '12.0" W x 9.5" H x 4.8" D (Handle drop: 4.5")',
        'images' => [
            'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'The Palais Satchel is a masterclass in classic tailoring. Clean lines, a structured silhouette that stands independently, and a signature engraved lock charm.',
        'specs' => [
            'Closure' => 'Top Zip Closure with Lock Charm',
            'Hardware' => 'Engraved Rose Gold Hardware',
            'Compartments' => '3 Main Sections (Center Zip Divider)',
            'Weight' => '2.3 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Victoria M.',
                'date' => 'August 5, 2026',
                'rating' => 5,
                'title' => 'Worth every single penny',
                'comment' => 'The structured shape holds up even when full. Saffiano leather is scratch-resistant. Phenomenal craftsmanship.'
            ]
        ]
    ],
    5 => [
        'id' => 5,
        'name' => 'Sienna Soft Hobo Shoulder Bag',
        'tagline' => 'Slouchy Chic Full-Grain Leather',
        'category' => 'Shoulder Bags',
        'price' => 390.00,
        'original_price' => 450.00,
        'rating' => 4.7,
        'reviews_count' => 24,
        'badge' => 'Trending',
        'colors' => [
            ['name' => 'Rich Cocoa', 'code' => '#38221F'],
            ['name' => 'Muted Rose', 'code' => '#C47B86']
        ],
        'materials' => 'Ultra-Soft Pebbled Calfskin, Cotton Canvas Lining',
        'dimensions' => '15.0" W x 12.0" H x 4.0" D',
        'images' => [
            'https://images.unsplash.com/photo-1591561954557-26941169b49e?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'Effortlessly relaxed yet undeniably refined. The Sienna Hobo hugs the body comfortably with a wide shoulder strap and supple pebbled leather.',
        'specs' => [
            'Closure' => 'Hidden Magnetic Snap',
            'Hardware' => 'Brushed Antique Rose Gold',
            'Compartments' => 'Large Open Interior + Zippered Wall Pocket',
            'Weight' => '1.7 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Amelia K.',
                'date' => 'June 19, 2026',
                'rating' => 4,
                'title' => 'So soft and spacious',
                'comment' => 'The leather is amazingly supple. Looks effortlessly chic over trench coats.'
            ]
        ]
    ],
    6 => [
        'id' => 6,
        'name' => 'Celeste Cinch Bucket Bag',
        'tagline' => 'Contemporary Drawstring Silhouette',
        'category' => 'Crossbody',
        'price' => 295.00,
        'original_price' => 340.00,
        'rating' => 4.9,
        'reviews_count' => 31,
        'badge' => 'Popular',
        'colors' => [
            ['name' => 'Blush Pink', 'code' => '#E895A2'],
            ['name' => 'Espresso', 'code' => '#1F1311']
        ],
        'materials' => 'Smooth Nappa Leather, Metal Tassel Tips',
        'dimensions' => '8.5" W x 10.0" H x 6.0" D',
        'images' => [
            'https://images.unsplash.com/photo-1598532163257-ae3c6b2524b6?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'A playful take on everyday leatherwork. The Celeste Bucket Bag features a cinch drawstring with polished metallic tassels and convertible strap lengths.',
        'specs' => [
            'Closure' => 'Drawstring Cinch + Internal Magnet',
            'Hardware' => 'Rose Gold Accents',
            'Compartments' => '1 Main Interior + 1 Slip Pocket',
            'Weight' => '1.2 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Hannah G.',
                'date' => 'July 04, 2026',
                'rating' => 5,
                'title' => 'Adorable size!',
                'comment' => 'Love how smooth the cinch motion is. Holds my wallet, sunglasses, and makeup pouch with room to spare.'
            ]
        ]
    ],
    7 => [
        'id' => 7,
        'name' => 'Genevieve Executive Briefcase',
        'tagline' => 'Tailored Sophistication for Professional Women',
        'category' => 'Totes',
        'price' => 580.00,
        'original_price' => 690.00,
        'rating' => 5.0,
        'reviews_count' => 14,
        'badge' => 'Executive',
        'colors' => [
            ['name' => 'Dark Chocolate', 'code' => '#241715'],
            ['name' => 'Rosewood', 'code' => '#8C4B55']
        ],
        'materials' => 'Structured Calfskin, Padded Laptop Sleeve',
        'dimensions' => '15.5" W x 11.8" H x 4.5" D',
        'images' => [
            'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'Engineered for executive women who demand both power and style. Built-in 15" padded laptop compartment, tablet divider, pen loops, and luggage pass-through sleeve.',
        'specs' => [
            'Closure' => 'Dual Heavy-Duty Perimeter Zippers',
            'Hardware' => 'Rose Gold Brushed Hardware',
            'Compartments' => 'Dedicated Laptop Slot, Documents Sleeve, Organizer Panel',
            'Weight' => '2.6 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Dr. Rachel W.',
                'date' => 'July 22, 2026',
                'rating' => 5,
                'title' => 'The ultimate power bag',
                'comment' => 'Slips over my suitcase handle during travel. Commands instant respect in boardroom meetings.'
            ]
        ]
    ],
    8 => [
        'id' => 8,
        'name' => 'Aura Signature Mini Crossbody',
        'tagline' => 'Petite Monogram Leather Bag',
        'category' => 'Crossbody',
        'price' => 260.00,
        'original_price' => 310.00,
        'rating' => 4.8,
        'reviews_count' => 47,
        'badge' => 'Bestseller',
        'colors' => [
            ['name' => 'Rose Pink', 'code' => '#E895A2'],
            ['name' => 'Dark Brown', 'code' => '#2A1A18']
        ],
        'materials' => 'Embossed Grain Leather, Suede Interior',
        'dimensions' => '7.5" W x 5.2" H x 2.8" D',
        'images' => [
            'https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1564422170194-896b89110ef8?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=1000&q=80'
        ],
        'description' => 'Lightweight, stylish, and essential. Featuring our discreet debossed Aura logo on rich dark brown and soft blush pink leather.',
        'specs' => [
            'Closure' => 'Magnetic Flap Snap',
            'Hardware' => 'Minimalist Rose Gold Accent',
            'Compartments' => 'Main Pocket + Built-in Card Holder (6 slots)',
            'Weight' => '0.8 lbs'
        ],
        'reviews' => [
            [
                'name' => 'Jessica B.',
                'date' => 'August 01, 2026',
                'rating' => 5,
                'title' => 'Compact perfection',
                'comment' => 'No need to carry a wallet because of the built-in card slots. Absolutely adorable.'
            ]
        ]
    ]
];

// Special Flash Sale Deals (Offers)
$flash_deals = [
    [
        'product_id' => 4,
        'discount_percent' => 20,
        'end_timestamp' => time() + (48 * 3600), // 48 hours from now
        'title' => 'Weekend Luxury Flash Deal',
        'subtitle' => 'Save $110 on Palais Structured Satchel'
    ],
    [
        'product_id' => 1,
        'discount_percent' => 15,
        'end_timestamp' => time() + (36 * 3600),
        'title' => 'Tote Extravaganza',
        'subtitle' => 'Special promotion on flagship Marquise Tote'
    ]
];

// Categories list
$categories = ['All', 'Totes', 'Crossbody', 'Clutches', 'Satchels', 'Shoulder Bags'];
