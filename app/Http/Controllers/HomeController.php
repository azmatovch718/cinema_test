<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $movies = [
            [
                'title' => 'Дюна: Часть вторая',
                'genre' => 'Фантастика, Приключения',
                'age' => '12+',
                'premiere' => true,
                'poster' => 'https://placehold.co/300x450/0a1628/4a90d9?text=DUNE+2',
                'sessions' => [
                    ['time' => '10:00', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '45 000'],
                    ['time' => '13:30', 'hall' => 'VIP', 'format' => '2D', 'price' => '80 000'],
                    ['time' => '17:00', 'hall' => 'Зал 2', 'format' => '3D', 'price' => '50 000'],
                    ['time' => '20:30', 'hall' => 'IMAX', 'format' => 'IMAX', 'price' => '95 000'],
                ],
            ],
            [
                'title' => 'Оппенгеймер',
                'genre' => 'Драма, Биография',
                'age' => '16+',
                'premiere' => false,
                'poster' => 'https://placehold.co/300x450/1a1a2e/e8a838?text=OPPENHEIMER',
                'sessions' => [
                    ['time' => '11:00', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '45 000'],
                    ['time' => '14:30', 'hall' => 'Зал 3', 'format' => '2D', 'price' => '40 000'],
                    ['time' => '19:00', 'hall' => 'VIP', 'format' => '2D', 'price' => '80 000'],
                ],
            ],
            [
                'title' => 'Бедные-несчастные',
                'genre' => 'Комедия, Драма, Фэнтези',
                'age' => '18+',
                'premiere' => true,
                'poster' => 'https://placehold.co/300x450/2d1b4e/c084fc?text=POOR+THINGS',
                'sessions' => [
                    ['time' => '12:00', 'hall' => 'Зал 2', 'format' => '2D', 'price' => '50 000'],
                    ['time' => '15:30', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '45 000'],
                    ['time' => '18:00', 'hall' => 'VIP', 'format' => '3D', 'price' => '80 000'],
                    ['time' => '21:00', 'hall' => 'Зал 3', 'format' => '2D', 'price' => '45 000'],
                ],
            ],
            [
                'title' => 'Wonka',
                'genre' => 'Семейный, Фэнтези',
                'age' => '6+',
                'premiere' => false,
                'poster' => 'https://placehold.co/300x450/3d1f00/f5a623?text=WONKA',
                'sessions' => [
                    ['time' => '10:30', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '35 000'],
                    ['time' => '13:00', 'hall' => 'Зал 2', 'format' => '2D', 'price' => '35 000'],
                    ['time' => '16:00', 'hall' => 'Зал 4', 'format' => '2D', 'price' => '40 000'],
                ],
            ],
            [
                'title' => 'Аквамен 2',
                'genre' => 'Фантастика, Боевик',
                'age' => '12+',
                'premiere' => false,
                'poster' => 'https://placehold.co/300x450/0a2e3d/38bdf8?text=AQUAMAN+2',
                'sessions' => [
                    ['time' => '11:30', 'hall' => 'IMAX', 'format' => 'IMAX', 'price' => '95 000'],
                    ['time' => '14:00', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '45 000'],
                    ['time' => '17:30', 'hall' => 'Зал 2', 'format' => '3D', 'price' => '50 000'],
                    ['time' => '21:00', 'hall' => 'Зал 5', 'format' => '3D', 'price' => '60 000'],
                ],
            ],
            [
                'title' => 'Наполеон',
                'genre' => 'Драма, Исторический',
                'age' => '16+',
                'premiere' => false,
                'poster' => 'https://placehold.co/300x450/1c1c1c/d4d4d4?text=NAPOLEON',
                'sessions' => [
                    ['time' => '12:30', 'hall' => 'Зал 3', 'format' => '2D', 'price' => '40 000'],
                    ['time' => '16:00', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '45 000'],
                    ['time' => '19:30', 'hall' => 'VIP', 'format' => '2D', 'price' => '80 000'],
                ],
            ],
            [
                'title' => 'Миграция',
                'genre' => 'Мультфильм, Комедия',
                'age' => '0+',
                'premiere' => true,
                'poster' => 'https://placehold.co/300x450/0f3460/60d394?text=MIGRATION',
                'sessions' => [
                    ['time' => '10:00', 'hall' => 'Зал 2', 'format' => '2D', 'price' => '30 000'],
                    ['time' => '12:00', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '30 000'],
                    ['time' => '14:00', 'hall' => 'Зал 4', 'format' => '2D', 'price' => '35 000'],
                ],
            ],
            [
                'title' => 'Убийцы цветочной луны',
                'genre' => 'Криминал, Драма',
                'age' => '18+',
                'premiere' => false,
                'poster' => '/images/broken-example.jpg',
                'sessions' => [
                    ['time' => '13:00', 'hall' => 'Зал 1', 'format' => '2D', 'price' => '45 000'],
                    ['time' => '17:00', 'hall' => 'Зал 3', 'format' => '2D', 'price' => '40 000'],
                    ['time' => '20:00', 'hall' => 'Зал 6 VIP', 'format' => '2D', 'price' => '80 000'],
                ],
            ],
        ];

        $tabs = [
            ['label' => 'Сегодня', 'active' => true],
            ['label' => 'Завтра', 'active' => false],
            ['label' => 'Ср, 15 янв', 'active' => false],
            ['label' => 'Чт, 16 янв', 'active' => false],
            ['label' => 'Пт, 17 янв', 'active' => false],
            ['label' => 'Сб, 18 янв', 'active' => false],
        ];

        return view('pages.home', compact('movies', 'tabs'));
    }
}
