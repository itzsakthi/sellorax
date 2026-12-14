<?php

namespace App\Services;

class CatalogService
{
    /**
     * Get Refurbished Products for Buy Product page
     */
    public static function getRefurbishedProducts(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'samsung-43-4k-smart-uhd-led-tv',
                'category' => 'tv',
                'category_name' => 'Television',
                'title' => 'Samsung 43" 4K Smart Crystal UHD LED TV',
                'subtitle' => '43 Inch UHD 4K',
                'grade' => 'Grade A+',
                'discount' => '57% OFF',
                'price' => 16499,
                'original_price' => 38990,
                'savings' => 22491,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Free Express Delivery',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAsKuUGHnPolYb_m3XkrK2ReqTgct5MNEdQljrp7WHg_4WkLWrb3HHtF1lcSLVRuNpMa_4aRGBYMnDl4hn2Jul-FohOINPoSiSfC7AXOEVFFQ8-Je3ju07lE3OrOlovuCL3X622wUbhKywhONC2wPieh0CjyZUroPhlwQdUgQJi6KG6Ge6EHNK8HiHmmfB7oqxwUp2gB1uv_iee4rsCmbaOLhxoaew5DPhXJ172SUB0',
                'specs' => ['HDR 10+', 'Tizen OS', '20W Dolby Audio'],
                'brand' => 'Samsung',
                'rating' => 4.9,
                'reviews_count' => 142
            ],
            [
                'id' => 2,
                'slug' => 'voltas-1-5-ton-3-star-inverter-split-ac',
                'category' => 'ac',
                'category_name' => 'Air Conditioner',
                'title' => 'Voltas 1.5 Ton 3-Star Inverter Split AC',
                'subtitle' => '1.5 Ton Inverter',
                'grade' => 'Like New',
                'discount' => '48% OFF',
                'price' => 18999,
                'original_price' => 36490,
                'savings' => 17491,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Free Installation',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDIf7Ix8QM_FgMSxZhBWGPpwkSCsqdoT2ZMVMOtLPN5qllmSGJ4PenjIhYV_vLR6icZPv0YMuRb_Tu99KYLn83z5JDxOczysBNRRtbSu_lJaKH1_Ir75iVk_asbQUHvCJREC2G588MHXXptQPjqFix3QiDvpG91l3Shzrw_RcwEmSoupoIbDO55TVQEy4d1LBxbxmBkRlAcINt3aJhG7QG2wHlJfoCXpeH1iB2ehtTl',
                'specs' => ['Copper Coil', 'Gas Refilled', 'Self Clean Tech'],
                'brand' => 'Voltas',
                'rating' => 4.8,
                'reviews_count' => 98
            ],
            [
                'id' => 3,
                'slug' => 'lg-7kg-fully-automatic-front-load',
                'category' => 'washing',
                'category_name' => 'Washing Machine',
                'title' => 'LG 7 kg Fully Automatic Front Load',
                'subtitle' => '7 Kg Front Load',
                'grade' => 'Verified A+',
                'discount' => '45% OFF',
                'price' => 14200,
                'original_price' => 25990,
                'savings' => 11790,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Free Unboxing Setup',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBm4AzsRxLGAx6AF0tGrlMqgfk-9DPd8ZIvMSk-Gg294kGp-cc6sBYISVx2uTZUcXjOSittdcCnatiN3pYjr3hvQWSOOTwLeBG9xyI2MD4-_mISdjDzfUPJv2ihYfzr1Qe1jWqmOgrcMzdhn9-ycZm4hhTlyi5OrCs8a-5W67lkdW-fr8bNzh0zw2AzizVRE58ZALgfroDF1Utq75-hNHd9blszdfT-uSe2qCb3nUgH',
                'specs' => ['Inverter Direct', 'Steam Wash', '1200 RPM'],
                'brand' => 'LG',
                'rating' => 4.9,
                'reviews_count' => 115
            ],
            [
                'id' => 4,
                'slug' => 'whirlpool-240l-double-door-refrigerator',
                'category' => 'fridge',
                'category_name' => 'Refrigerator',
                'title' => 'Whirlpool 240L Double Door Refrigerator',
                'subtitle' => '240 Litre Frost-Free',
                'grade' => 'Grade A',
                'discount' => '43% OFF',
                'price' => 12800,
                'original_price' => 22400,
                'savings' => 9600,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Doorstep Delivery',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA9E3oZu6UDeNC_Lr1ehbdW70td37DHsoqLCBrmyB2h2UWfqu5xHhDqTpiKaaQKDaZaEvgVK_lKizxep37GrHQgJhVpuptIgZ3b47rQWDnynuw_lOe4mGAB17TbqRgvBAb9he3Hlvej7YIXbCWmzZTZ2CYe9HEDPhaWbPjbZ-5INz4-audnC9mdPLvLH2QOFcyO-YKZry8WFBRjc5KmmebdoCwLE7WpafjAgFSA6-bh',
                'specs' => ['Frost Free', 'MicroBlock Tech', 'Toughened Glass'],
                'brand' => 'Whirlpool',
                'rating' => 4.7,
                'reviews_count' => 84
            ],
            [
                'id' => 5,
                'slug' => 'sony-bravia-55-4k-hdr-google-tv',
                'category' => 'tv',
                'category_name' => 'Television',
                'title' => 'Sony Bravia 55" 4K HDR Google TV',
                'subtitle' => '55 Inch Google TV',
                'grade' => 'Grade A+',
                'discount' => '54% OFF',
                'price' => 28500,
                'original_price' => 62000,
                'savings' => 33500,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Wall Mount Included',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB9oQoyzCKHkifUkTSmvcQky7les88P6xDZwRRmByB54LAaCgRFPT5i7vx_VTeB_n8Ro_ixaHb3rm3Ah11qDy66VDkvi4hTL_rw4b523TI6qUdjJ6nS3SDu6XJj9H5xqhvvHL6luH11ZOeSVjNuuRot-T0TAUasd1vM-jLMmz19NyNFkn3BHf4vMdTUWMPuU2PWqXSXCe4kjbL4nGnfqiXLHa1vEb6FMXS5Pl9IBTTA',
                'specs' => ['X1 4K Processor', 'Dolby Atmos', 'Google Voice Assistant'],
                'brand' => 'Sony',
                'rating' => 5.0,
                'reviews_count' => 62
            ],
            [
                'id' => 6,
                'slug' => 'daikin-1-ton-inverter-split-ac',
                'category' => 'ac',
                'category_name' => 'Air Conditioner',
                'title' => 'Daikin 1 Ton Inverter Split AC',
                'subtitle' => '1.0 Ton Inverter',
                'grade' => 'Grade A',
                'discount' => '42% OFF',
                'price' => 15900,
                'original_price' => 27500,
                'savings' => 11600,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Certified Quality Tested',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCMpKRGdhp2yp7trAXx3wONtwNIYUSMecib7yTn11tI9K9lP50wZGrSMaX2kHAmQNrUivq-Bxc7NH0yIyIjsnUknwwqBNr09eF7AFPkR2SE_aZK22174jFAYJ_bcRmQDG6AtfP2I_r4MuEugBDAN6oNn9mPI7aPcv8euiuVrrbf8dPWa0Ge5SICyWPQ9oc45ZjlWYCzie2mhaELbgJV5UcitJBaZ9Fl911g35kXGKoG',
                'specs' => ['PM 2.5 Filter', 'Coanda Airflow', 'R32 Eco Gas'],
                'brand' => 'Daikin',
                'rating' => 4.8,
                'reviews_count' => 77
            ],
            [
                'id' => 7,
                'slug' => 'panasonic-convection-microwave-27l',
                'category' => 'microwave',
                'category_name' => 'Microwave Oven',
                'title' => 'Panasonic Convection Microwave 27L',
                'subtitle' => '27L Convection',
                'grade' => 'Grade A+',
                'discount' => '52% OFF',
                'price' => 5499,
                'original_price' => 11490,
                'savings' => 5991,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Ready to Ship',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDTUJyFQ40m7xT-UQCspz9IZlmOLgpBdytbnHdXKWn3mNgntJkvS4Z1D21mIezcv2i8-HRQiZbprrltJAic1b__kEAtDDUkax0j7oLYVM3SLlrAGHVpn4B6KiJzheRZVc2WsARSqfrgjOcVeoF3ZHzafVLANI8kYJZbrRtH_-WfDajoirUmd3otlw9tNLqUsba6I-X9uJlxu4dl9tzZnDnJvWDkB2LcoYHtZW2qnnd9',
                'specs' => ['101 Auto Menus', 'Zero Odour Tech', 'Sanitized Cavity'],
                'brand' => 'Panasonic',
                'rating' => 4.6,
                'reviews_count' => 49
            ],
            [
                'id' => 8,
                'slug' => 'godrej-190l-direct-cool-single-door',
                'category' => 'fridge',
                'category_name' => 'Refrigerator',
                'title' => 'Godrej 190L Direct-Cool Single Door',
                'subtitle' => '190 Litre Single Door',
                'grade' => 'Like New',
                'discount' => '47% OFF',
                'price' => 7999,
                'original_price' => 14990,
                'savings' => 6991,
                'warranty' => '6 Mo. Warranty',
                'delivery' => 'Doorstep Delivery',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBhOHSAV-BmEUncbf0RXw-beabpaeNA7I9mRoxW68OsPoFE1K4vH7U_cpUarflr9Yfs2lWaU5SVk8OHGwt3wnuGRJjAN9T-V6qafptGqH6XWACsz23pbRUKnZdCNEH1kmW01V4pXch7F1TuXrEshKn63CpsNd5m3oH_tucY-jdT3yn5iQm0wKMWoOzGk7PwTJk8uiI4-WfP4MEA7Q16Cn3TmVfz2zKTSYt8qtHk6C5P',
                'specs' => ['Inverter Compressor', '24h Ice Tech', 'Anti-Drip Shelf'],
                'brand' => 'Godrej',
                'rating' => 4.8,
                'reviews_count' => 63
            ]
        ];
    }

    /**
     * Get the 10 Scrap Products for "Sell Scrap"
     */
    public static function getScrapProducts(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'split-air-conditioner',
                'name' => 'Split Air Conditioner',
                'tag' => 'HVAC Scrap',
                'badge' => 'High Copper Yield',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBGB274GB9lL4omn5nVrx3MYKoFxdan9do73pkOGoJhUr9sBk55z9y-P8H5gYFEvli9qhVp8ic6yW2id5LG9gwywsbQv2VtMcFLq0G4ZSgilDFh54fO88_19kWroP3bm9zSpS_n8I_SD5CL6cY0vX0a_cOXnSCmnE4EvlXlmc4O4a1b06CGGFnVR-biH8q7ZDiS8fWM8fZuQkq0PxzzhbnrXck-wfURFXstqH7McNr4',
                'specs' => 'Indoor + Outdoor unit • Copper coil • 1.0 to 2.5 Ton',
                'max_price' => 9200,
                'base_price' => 7200,
                'category' => 'ac',
                'category_label' => 'Air Conditioners',
                'co2_saved' => '54.2 kg',
                'recycled_pct' => '98.5%'
            ],
            [
                'id' => 2,
                'slug' => 'window-air-conditioner',
                'name' => 'Window Air Conditioner',
                'tag' => 'HVAC Scrap',
                'badge' => 'Heavy Compressor',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAZY9tcCOky9qTNjzoiq0PgzndbPvktn1smNbjZWg6kgjvL3qcNFIggs6dk3aqGFP5Vg5HVTyPVYWBR2g-og8wejF3U_eSsZ_3rZp7qsbdg5nkiHTIVUakqDmozbR_FlirR41RRvOUG6tj3AKF1x26N-kPcV0rdpPKZobsECq6xhI9RX6xAj5vt0Gp0b_jqygrAI0zdlK2jD-XOQ8O1RhDVxOaHleotA7QBxqNYI1c_',
                'specs' => 'Single frame box • 0.75 Ton to 2.0 Ton • All brands',
                'max_price' => 6500,
                'base_price' => 5400,
                'category' => 'ac',
                'category_label' => 'Air Conditioners',
                'co2_saved' => '42.8 kg',
                'recycled_pct' => '97.8%'
            ],
            [
                'id' => 3,
                'slug' => 'fully-automatic-washing-machine',
                'name' => 'Fully Automatic Washing Machine',
                'tag' => 'Laundry',
                'badge' => 'Direct Payout',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuATQRQXSkAvObhpjD8lr-0d2LTx-ikkybqH03Mx0L4W0uvwLxgHn3owUh-Ty7_z2_PTZzHvEbC9ktrPvJrsleVKhUSvNh_9qT-aX415Vq3TxW71NNYea9qmOE4NiHyZ4dv4BeO2SRNH6cu3-1PCFtrDzJV9FnvzG8yOSu6wfaV-3XHElm3C07q2VaJS_ycJ0h6UxWKwXPKnqfLfJsD228tm1GpKvspI2rryy28pqDUq',
                'specs' => 'Front / Top Load • Stainless drum • Heavy motor',
                'max_price' => 5500,
                'base_price' => 4200,
                'category' => 'washing',
                'category_label' => 'Washing Machines',
                'co2_saved' => '36.5 kg',
                'recycled_pct' => '96.4%'
            ],
            [
                'id' => 4,
                'slug' => 'semi-automatic-washing-machine',
                'name' => 'Semi-Automatic Washing Machine',
                'tag' => 'Laundry',
                'badge' => 'Quick Pick',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCn_fthVoMckhUaZ2W2HYFL-_nfDGTMQ4hS5JFSGWTmYqm85sUYdboGdhRKSabU6WbaTa2y5hTBv7FVn50ocwOVWwqX9RVPTbhDVNMQyeqQRxkEKnAP4ZOTl_YTDIyM3g2_W2oZ-U-w2POa8zuIHAegqKfw9kHgaTz9ZFO9w-MAj-AReJHbcD-9Gt51ZxnoEAAIcE3mV4l3UtNLJkcy50dqzixt8JvBYqKevd7v7cI0',
                'specs' => 'Twin Tub • Dual motor • Any working or scrap condition',
                'max_price' => 3200,
                'base_price' => 2600,
                'category' => 'washing',
                'category_label' => 'Washing Machines',
                'co2_saved' => '24.1 kg',
                'recycled_pct' => '95.0%'
            ],
            [
                'id' => 5,
                'slug' => 'double-door-refrigerator',
                'name' => 'Double Door Refrigerator',
                'tag' => 'Cooling',
                'badge' => 'Heavy Metal',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAmWviXEkuyX0fviv1zHRndU3WGQ7V29x0copEyNWRkM5XDtpXAu7yqP_pcJ4sjlN7Oa-uIeKDOyMWwxiSVK6aRFuKhJnQDT7KHeJEriswVXHztiXbVGFqGP_5Vgk4JU9LpQ5xz59A-vxkTsCKSUfcWwlCj9TgnsTDY7bULDmvaXd2cHMl9cvx78JvP6lqfWkqOJ_IZKfcr0bIOdTtvdBFYZoW-Ob9APYggfKZVei0b',
                'specs' => 'Frost-Free • 240L to 550L • Inverter/Standard Compressor',
                'max_price' => 7000,
                'base_price' => 5500,
                'category' => 'fridge',
                'category_label' => 'Refrigerators',
                'co2_saved' => '48.9 kg',
                'recycled_pct' => '98.0%'
            ],
            [
                'id' => 6,
                'slug' => 'single-door-refrigerator',
                'name' => 'Single Door Refrigerator',
                'tag' => 'Cooling',
                'badge' => 'Weight Graded',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAMlPM_RaSKtZHdVA94-wewdqdjtwLckIHIMVfx19zxYFgR3MgY78bttoy7DjoGjn1hT0ZH71F6CERxJxXN5N1xJhVyFtjngJvbGwIDRRHfwerhdbCpN5S-821HHsftuh8h3JL361JB_q3DjLkbzKnq4tO6QwV6sOok0Co2VZAmuaTR0KZNQYv1iuTIzDobKrmKdwyrsNP_5WNYqqdH5nUWL2WzXvrotfC_DnzBWuFG',
                'specs' => 'Direct Cool • 150L to 215L • Copper cooling cycle',
                'max_price' => 4500,
                'base_price' => 3400,
                'category' => 'fridge',
                'category_label' => 'Refrigerators',
                'co2_saved' => '33.2 kg',
                'recycled_pct' => '97.5%'
            ],
            [
                'id' => 7,
                'slug' => 'led-lcd-television',
                'name' => 'LED / LCD Television (32" - 65")',
                'tag' => 'Electronics',
                'badge' => 'PCB Scrap',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD3odTPKZ3uoqA39NKtTJoKYpsDQH3PjL85NG0lG-mf-izUk60GqRYoHh2KgEnqKT4KusVE4CYQm3ahOTY3iIxe5PK3ctQzbDII64X_2Y0qEoq-nZWwoQ-GCo5jZLujXAkprABxaVe5BlksKjjxohXDO4loiGMDMACg6G8UnjSjM8OUymXO8HrOB1drvmc6d5cNVgWBuxd6iXOHn-OQJdrRK55jfCQOJ4wiAKy2vu1f',
                'specs' => 'Panel broken or working • Motherboard recovery • All brands',
                'max_price' => 6000,
                'base_price' => 4500,
                'category' => 'tv',
                'category_label' => 'TV & Electronics',
                'co2_saved' => '38.4 kg',
                'recycled_pct' => '98.2%'
            ],
            [
                'id' => 8,
                'slug' => 'crt-box-television',
                'name' => 'CRT / Box Television',
                'tag' => 'Electronics',
                'badge' => 'Safe Disposal',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBylwZTQZ_8r4BkkT6uZ8CAqFdc95I6MDhAw91OQ1_tv0EFn6GSNJvjfj9qeBHSHGMzpnHc3jeqoLqCzSjx4REV_xltH_3eJsUbv97BCB09NXuV_t-_wsfAhhZfp4Rj0sa-CNfJFRORPegFieDHoRp27Sw6T_HowX2VQSTWkAiymH03ZjvXPWNmH50F2sIn702SikUvaY8lANBMhpzJiGXb0GGqnPyWQx4qetYAenF2',
                'specs' => 'Old picture tube • 14" to 29" • Heavy leaded glass recovery',
                'max_price' => 1200,
                'base_price' => 800,
                'category' => 'tv',
                'category_label' => 'TV & Electronics',
                'co2_saved' => '18.7 kg',
                'recycled_pct' => '94.0%'
            ],
            
        ];
    }

    /**
     * Find scrap product by slug
     */
    public static function findScrapProductBySlug(string $slug): ?array
    {
        $products = self::getScrapProducts();
        foreach ($products as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }
        return $products[6]; // Default to TV if not matched
    }

    /**
     * Get Purchased Devices for Service Request
     */
    public static function getPurchasedDevices(): array
    {
        return [
            [
                'key' => 'samsung_tv',
                'title' => 'Samsung 43" 4K Smart Crystal UHD LED TV',
                'order' => 'Order #SL-8841',
                'date' => 'Delivered on 12 Jan 2025 • Panel Warranty Valid',
                'badge' => 'Active Standard Warranty',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAsKuUGHnPolYb_m3XkrK2ReqTgct5MNEdQljrp7WHg_4WkLWrb3HHtF1lcSLVRuNpMa_4aRGBYMnDl4hn2Jul-FohOINPoSiSfC7AXOEVFFQ8-Je3ju07lE3OrOlovuCL3X622wUbhKywhONC2wPieh0CjyZUroPhlwQdUgQJi6KG6Ge6EHNK8HiHmmfB7oqxwUp2gB1uv_iee4rsCmbaOLhxoaew5DPhXJ172SUB0'
            ],
            [
                'key' => 'voltas_ac',
                'title' => 'Voltas 1.5 Ton 3-Star Inverter Split AC',
                'order' => 'Order #SL-6219',
                'date' => 'Delivered & Installed on 04 Mar 2024 • Serial: VLT-2024-X8911',
                'badge' => 'Active Extended Coverage',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDIf7Ix8QM_FgMSxZhBWGPpwkSCsqdoT2ZMVMOtLPN5qllmSGJ4PenjIhYV_vLR6icZPv0YMuRb_Tu99KYLn83z5JDxOczysBNRRtbSu_lJaKH1_Ir75iVk_asbQUHvCJREC2G588MHXXptQPjqFix3QiDvpG91l3Shzrw_RcwEmSoupoIbDO55TVQEy4d1LBxbxmBkRlAcINt3aJhG7QG2wHlJfoCXpeH1iB2ehtTl'
            ],
            [
                'key' => 'whirlpool_fridge',
                'title' => 'Whirlpool 240L Double Door Refrigerator',
                'order' => 'Order #SL-7430',
                'date' => 'Delivered on 20 Aug 2024 • Compressor Warranty Valid',
                'badge' => 'Compressor Cover Active',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA9E3oZu6UDeNC_Lr1ehbdW70td37DHsoqLCBrmyB2h2UWfqu5xHhDqTpiKaaQKDaZaEvgVK_lKizxep37GrHQgJhVpuptIgZ3b47rQWDnynuw_lOe4mGAB17TbqRgvBAb9he3Hlvej7YIXbCWmzZTZ2CYe9HEDPhaWbPjbZ-5INz4-audnC9mdPLvLH2QOFcyO-YKZry8WFBRjc5KmmebdoCwLE7WpafjAgFSA6-bh'
            ]
        ];
    }

    /**
     * Get Chennai Pincode zones
     */
    public static function getChennaiPincodes(): array
    {
        return [
            '600001' => 'George Town / Chennai GPO',
            '600002' => 'Mount Road / Anna Salai',
            '600004' => 'Mylapore',
            '600006' => 'Nungambakkam',
            '600017' => 'T. Nagar',
            '600018' => 'Alwarpet / Teynampet',
            '600020' => 'Adyar',
            '600028' => 'R.A. Puram',
            '600034' => 'Nungambakkam High Road',
            '600040' => 'Anna Nagar West',
            '600041' => 'Thiruvanmiyur',
            '600042' => 'Velachery',
            '600045' => 'Tambaram',
            '600083' => 'Ashok Nagar',
            '600096' => 'Perungudi / OMR IT Corridor',
            '600100' => 'Medavakkam',
            '600113' => 'Taramani / Ascendas IT Park',
            '600119' => 'Sholinganallur / OMR',
        ];
    }
}
