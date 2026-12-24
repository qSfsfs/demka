<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Status;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run() : void
    {
        Status::insert ([
            ['name' => 'Новая'],
            ['name' => 'Мероприятие назначено'],
            ['name' => 'Завершено']
        ]);

        RoomType::insert ([
            ['name' => 'Аудитория'],
            ['name' => 'Коворкинг'],
            ['name' => 'Кинозал']
        ]);

        Room::insert ([
            ['name' => 'Конференц-зал', 'room_type_id' => 1, 'image' => 'img/auditorium.webp'],
            ['name' => 'Лофт', 'room_type_id' => 2, 'image' => 'img/cowork.webp'],
            ['name' => 'Синема Парк', 'room_type_id' => 3, 'image' => 'img/cinema.webp']
        ]);

        User::create ([
            'login' => 'Conf2027',
            'password' => Hash::make('Demo77'),
            'lastname' => 'Администратор',
            'firstname' => 'Администратор',
            'patronymic' => 'Администраторович',
            'phone' => '8 (000) 000-00-00',
            'email' => 'admin@conf.ru',
            'role' => 'admin'
        ]);

        User::create ([
            'login' => 'user1234',
            'password' => Hash::make('user1234'),
            'lastname' => 'Иван',
            'firstname' => 'Иванов',
            'patronymic' => 'Иванович',
            'phone' => '8 (912) 345-67-89',
            'email' => 'ivanov@conf.ru',
            'role' => 'user'
        ]);
    }
}
