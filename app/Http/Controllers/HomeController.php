<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $businesses = [
            [
                'name' => 'ASHR Run and Drive',
                'tagline' => 'Trusted car sales and automotive solutions for your lifestyle.',
                'slug' => 'ashr-run-drive',
                'image' => 'images/businesses/ashr-run-drive.jpg'
            ],
            [
                'name' => 'ASHR Designs',
                'tagline' => 'Modern interiors and lifestyle solutions that redefine spaces.',
                'slug' => 'ashr-designs',
                'image' => 'images/businesses/ashr-designs.jpg'
            ],
            [
                'name' => 'Simtex Manhole Cover',
                'tagline' => 'Durable FRP manhole & gully covers engineered for safety and strength.',
                'slug' => 'simtex-manhole',
                'image' => 'images/businesses/simtex-manhole.jpg'
            ],
            [
                'name' => 'High Taste Ceramics',
                'tagline' => 'Premium ceramics, tiles, and bathroom fittings for every space.',
                'slug' => 'high-taste-ceramics',
                'image' => 'images/businesses/high-taste-ceramics.jpg'
            ]
        ];

        $news = [
            [
                'title' => 'ASHR Run and Drive adds new fleet of SUVs for 2025',
                'date' => '2025-01-15',
                'excerpt' => 'Expanding our automotive portfolio with the latest SUV models for enhanced customer choice.',
                'image' => 'images/news/suv-fleet.jpg'
            ],
            [
                'title' => 'High Taste Ceramics launches new luxury tiles collection',
                'date' => '2025-01-10',
                'excerpt' => 'Introducing premium ceramic tiles that combine elegance with durability.',
                'image' => 'images/news/luxury-tiles.jpg'
            ],
            [
                'title' => 'Simtex expands industrial partnerships across Nigeria',
                'date' => '2025-01-05',
                'excerpt' => 'Strengthening our industrial solutions network with new strategic partnerships.',
                'image' => 'images/news/industrial-partnerships.jpg'
            ]
        ];

        $blogs = [
            [
                'title' => 'Top 5 Things to Consider When Buying a Car',
                'category' => 'Automotive',
                'excerpt' => 'Essential factors to evaluate before making your next car purchase.',
                'image' => 'images/blog/car-buying.jpg',
                'date' => '2025-01-12'
            ],
            [
                'title' => 'Interior Design Trends for 2025',
                'category' => 'Interiors',
                'excerpt' => 'Discover the latest trends shaping modern interior design.',
                'image' => 'images/blog/interior-trends.jpg',
                'date' => '2025-01-08'
            ],
            [
                'title' => 'Why Quality FRP Manhole Covers Are Essential for Urban Safety',
                'category' => 'Industrial',
                'excerpt' => 'Understanding the importance of durable infrastructure solutions.',
                'image' => 'images/blog/frp-safety.jpg',
                'date' => '2025-01-03'
            ],
            [
                'title' => 'Choosing the Right Ceramic Tiles for Your Home',
                'category' => 'Ceramics',
                'excerpt' => 'A comprehensive guide to selecting perfect tiles for every space.',
                'image' => 'images/blog/ceramic-tiles.jpg',
                'date' => '2024-12-28'
            ]
        ];

        return view('home', compact('businesses', 'news', 'blogs'));
    }
}
