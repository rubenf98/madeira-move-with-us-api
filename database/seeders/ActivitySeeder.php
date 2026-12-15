<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityPrice;
use App\Models\Tour;
use App\Models\Transfer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $table->string("type");
        // $table->string("name");
        // $table->text("description");
        // $table->string("image");
        // $table->decimal("base_price", 10, 2);
        // $table->boolean("is_active")->default(true);
        // 'name' => ['en' => "Canyoning", 'pt' => "Canyoning"],

        $transfers = [
            [
                'type' => "transfer",
                'name' => "Aeroporto - Funchal",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/funchal.jpg",
                'base_price' => 28,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 28,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 35,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 38,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 45,
                    ],
                ]

            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Santa Cruz",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/santa_cruz.jpg",
                'base_price' => 17.5,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 17.5,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 20,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 20,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 25,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Machico",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/machico.jpg",
                'base_price' => 17.5,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 17.5,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 20,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 20,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 25,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Santana",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/santana.jpg",
                'base_price' => 30,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 30,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 38,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 38,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 43,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Câmara de Lobos",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/camara_lobos.jpg",
                'base_price' => 33,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 33,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 40,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 43,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 50,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Ribeira Brava",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/ribeira_brava.jpg",
                'base_price' => 43,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 43,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 50,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 53,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 60,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Ponta do Sol",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/ponta_sol.jpg",
                'base_price' => 53,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 53,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 60,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 63,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 70,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Calheta",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/calheta.jpg",
                'base_price' => 63,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 63,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 70,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 73,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 80,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - São Vicente",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/sao_vicente.jpg",
                'base_price' => 63,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 63,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 70,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 73,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 80,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Aeroporto - Porto Moniz",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/porto_moniz.jpg",
                'base_price' => 73,
                'subtype' => "airport",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 73,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 80,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 83,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 90,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Funchal Old Town",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/oldtown.jpg",
                'base_price' => 40,
                'subtype' => "tour",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 40,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 45,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 50,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 55,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Monte Palace Garden",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/monte_palace.jpg",
                'base_price' => 40,
                'subtype' => "tour",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 40,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 45,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 50,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 55,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Câmara de Lobos Bay",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/camara_lobos.jpg",
                'base_price' => 50,
                'subtype' => "tour",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 40,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 45,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 50,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 55,
                    ],
                ]
            ],
            [
                'type' => "transfer",
                'name' => "Machico Beach",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/transfers/machico.jpg",
                'base_price' => 50,
                'subtype' => "tour",
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 40,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "07:00:00",
                        'end_time' => "21:59:59",
                        'price' => 45,
                    ],
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 50,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => "22:00:00",
                        'end_time' => "06:59:59",
                        'price' => 55,
                    ],
                ]
            ]
        ];

        foreach ($transfers as $transfer) {
            $activity = Activity::create([
                'type' => $transfer["type"],
                'name' => $transfer["name"],
                'description' => $transfer["description"],
                'image' => $transfer["image"],
                'base_price' => $transfer["base_price"],
            ]);

            Transfer::create([
                "activity_id" => $activity->id,
                "type" => $transfer["subtype"],
            ]);

            if (array_key_exists("prices", $transfer)) {
                foreach ($transfer["prices"] as $price) {
                    ActivityPrice::create([
                        'activity_id' => $activity->id,
                        'min_passengers' => $price['min_passengers'],
                        'max_passengers' => $price['max_passengers'],
                        'start_time' => $price['start_time'],
                        'end_time' => $price['end_time'],
                        'price' => $price['price'],
                    ]);
                }
            }
        }


        $tours = [
            [
                'type' => "tour",
                'name' => "Garden Circuit",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/tours/garden_circuit.jpg",
                'base_price' => 100,
                'additional_info' => [
                    'is_custom' => false,
                    'is_full_day' => false,
                    'itinerary' => ["Pináculo", "Cristo Rei", "Jardim Botânico / Jardim Tropical", "Monte", "Monte Toboggan"],
                ],
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 100,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 120,
                    ]
                ]
            ],
            [
                'type' => "tour",
                'name' => "Scenic Route",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/tours/scenic_route.jpg",
                'base_price' => 100,
                'additional_info' => [
                    'is_custom' => false,
                    'is_full_day' => false,
                    'itinerary' => ["Pico dos Barcelos", "Eira do Serrado", "Curral", "Cabo Girão", "Câmara de Lobos"],
                ],
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 100,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 120,
                    ]
                ]
            ],
            [
                'type' => "tour",
                'name' => "Half East Tour",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/tours/half_east_tour.jpg",
                'base_price' => 100,
                'additional_info' => [
                    'is_custom' => false,
                    'is_full_day' => false,
                    'itinerary' => ["Cristo Rei", "Reis Magos", "Santa Cruz", "Pico do Facho"],
                ],
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 100,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 120,
                    ]
                ]
            ],
            [
                'type' => "tour",
                'name' => "Half West Tour",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/tours/half_west_tour.jpg",
                'base_price' => 100,
                'additional_info' => [
                    'is_custom' => false,
                    'is_full_day' => false,
                    'itinerary' => ["Câmara de Lobos", "Cabo Girão", "Ribeira Brava", "Ponta do Sol"],
                ],
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 100,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 120,
                    ]
                ]
            ],
            [
                'type' => "tour",
                'name' => "Best Of The East",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/tours/full_east_tour.jpg",
                'base_price' => 160,
                'additional_info' => [
                    'is_custom' => false,
                    'is_full_day' => true,
                    'itinerary' => ["Pico dos Barcelos", "Eira do Serrado", "Pico do Arieiro", "Ribeiro Frio", "Faial (Guindaste)", "Santana", "Porto da Cruz", "Ponta São Lourenço"],
                ],
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 100,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 120,
                    ]
                ]
            ],
            [
                'type' => "tour",
                'name' => "Best Of The West",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/tours/full_west_tour.jpg",
                'base_price' => 160,
                'additional_info' => [
                    'is_custom' => false,
                    'is_full_day' => true,
                    'itinerary' => ["Cabo Girão", "Ribeira Brava (viewpoint)", "Ponta do Sol", "Paul da Serra", "Fanal", "Ribeira da Janela", "Porto Moniz", "Seixal", "São Vicente"],
                ],
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 160,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 180,
                    ]
                ]
            ],

            [
                'type' => "tour",
                'name' => "Personalized Itinerary",
                'description' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu.",
                'image' => "/tours/custom_tour.jpg",
                'base_price' => null,
                'additional_info' => [
                    'is_custom' => true,
                    'is_full_day' => true,
                    'itinerary' => null
                ],
                'prices' => [
                    [
                        'min_passengers' => 1,
                        'max_passengers' => 4,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 160,
                    ],
                    [
                        'min_passengers' => 5,
                        'max_passengers' => 8,
                        'start_time' => null,
                        'end_time' => null,
                        'price' => 180,
                    ]
                ]
            ],
        ];

        foreach ($tours as $tour) {
            $activity = Activity::create([
                'type' => $tour['type'],
                'name' => $tour['name'],
                'description' => $tour['description'],
                'image' => $tour['image'],
                'base_price' => $tour['base_price'],
            ]);

            Tour::create([
                'activity_id' => $activity->id,
                ...$tour['additional_info'],
            ]);

            foreach ($tour["prices"] as $price) {
                ActivityPrice::create([
                    'activity_id' => $activity->id,
                    'min_passengers' => $price['min_passengers'],
                    'max_passengers' => $price['max_passengers'],
                    'start_time' => $price['start_time'],
                    'end_time' => $price['end_time'],
                    'price' => $price['price'],
                ]);
            }
        }
    }
}
