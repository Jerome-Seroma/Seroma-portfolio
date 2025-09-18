<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()
    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Jerome',

            'title' => 'Full Stack Web Developer',

            'location' => 'PH, Malabon',

            'bio' => 'I am a GRC Student,I build user interfaces and love exploring the limits of the web. Welcome to my portfolio.',

            'profile_image' => 'Images/seroma.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5=', 'CSS'],

            'education' => [
                
                    'Primary' => 'Amang Rodriguez Elementary School',
                    'Secondary' => 'Malabon National High School',
                    'University' => 'Arellano University Jose Rizal Campus',
                
            ]
            
        ];

        return view('portfolio.index', compact('portfolio'));

    }
    public function projects()

    {
        $portfolio = [

            'name' => 'Jerome',

            'projects' => [
                [

                'title' => 'Calculator',

                'description' => 'Calculates',

                'image' => '/images/project1.jpg',

                'technologies' => 'Laravel, js, CSS',

                'demo_url' => 'http://localhost:8000/Prelim-Lab-Exam',

                'github_url' => 'https://github.com/Jerome-Seroma/Prelim-Lab-Exam'

                        ],
                ], // Project data
        ];

        return view('portfolio.projects', compact('portfolio'));

    }
    public function contact()

    {
        $portfolio = [

            'name' => 'Jerome',

            'email' => 'darkenedhydra02@gmail.com',

            'phone' => '+639205125303',

            'social_links' => [
                [
                    'github'=> 'https://github.com/Jerome-Seroma'
                ],
                                ], // Social media links

        ];

        return view('portfolio.contact', compact('portfolio'));

    }

}
