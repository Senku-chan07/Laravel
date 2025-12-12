<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Home', [
            'title' => 'Welcome to Our Website',
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('About', [
            'title' => 'About Us',
            'mission' => 'To deliver exceptional web solutions that transform businesses.',
            'vision' => 'To be the leading provider of innovative digital experiences.',
        ]);
    }

    public function services(): Response
    {
        $services = [
            [
                'id' => 1,
                'title' => 'Web Development',
                'description' => 'Custom web applications built with modern technologies',
                'icon' => '💻',
            ],
            [
                'id' => 2,
                'title' => 'Mobile App Development',
                'description' => 'Native and cross-platform mobile applications',
                'icon' => '📱',
            ],
            [
                'id' => 3,
                'title' => 'UI/UX Design',
                'description' => 'Beautiful and intuitive user interface designs',
                'icon' => '🎨',
            ],
            [
                'id' => 4,
                'title' => 'Consulting',
                'description' => 'Expert advice on digital transformation',
                'icon' => '💡',
            ],
        ];

        return Inertia::render('Services', [
            'title' => 'Our Services',
            'services' => $services,
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('Contact', [
            'title' => 'Contact Us',
        ]);
    }

    public function submitContact(): Response
    {
        // In a real application, you would validate and store the contact form data
        return Inertia::render('Contact', [
            'title' => 'Contact Us',
            'message' => 'Thank you for your message. We will get back to you soon!',
        ]);
    }
}
