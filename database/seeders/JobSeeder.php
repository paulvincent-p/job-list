<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs =[ 
            ['id' => 1, 'title' => 'Software Developer',     'salary' => '₱30,000–₱70,000/month',  'description' => 'Builds and maintains software applications and systems.'],
            ['id' => 2, 'title' => 'Web Developer',           'salary' => '₱25,000–₱60,000/month',  'description' => 'Creates and manages websites and web applications.'],
            ['id' => 3, 'title' => 'Front-End Developer',     'salary' => '₱30,000–₱65,000/month',  'description' => 'Designs the visual parts of websites users interact with.'],
            ['id' => 4, 'title' => 'Back-End Developer',      'salary' => '₱35,000–₱75,000/month',  'description' => 'Handles server-side logic, databases, and system functions.'],
            ['id' => 5, 'title' => 'Full-Stack Developer',    'salary' => '₱40,000–₱85,000/month',  'description' => 'Works on both front-end and back-end development.'],
            ['id' => 6, 'title' => 'Data Analyst',            'salary' => '₱30,000–₱65,000/month',  'description' => 'Collects and studies data to help decision-making.'],
            ['id' => 7, 'title' => 'Database Administrator', 'salary' => '₱35,000–₱70,000/month',  'description' => 'Manages and secures company databases.'],
            ['id' => 8, 'title' => 'Network Administrator',  'salary' => '₱30,000–₱60,000/month',  'description' => 'Maintains computer networks and internet systems.'],
            ['id' => 9, 'title' => 'Cybersecurity Analyst',  'salary' => '₱40,000–₱80,000/month',  'description' => 'Protects systems from hackers and cyber threats.'],
            ['id' => 10, 'title' => 'Mobile App Developer',   'salary' => '₱35,000–₱75,000/month',  'description' => 'Develops apps for Android and iOS devices.'],
            ['id' => 11, 'title' => 'UI/UX Designer',         'salary' => '₱30,000–₱65,000/month',  'description' => 'Designs user-friendly and attractive digital interfaces.'],
            ['id' => 12, 'title' => 'IT Support Specialist',  'salary' => '₱20,000–₱45,000/month',  'description' => 'Fixes technical issues and supports users.'],
            ['id' => 13, 'title' => 'Cloud Engineer',         'salary' => '₱45,000–₱90,000/month',  'description' => 'Manages cloud systems and online servers.'],
            ['id' => 14, 'title' => 'Game Developer',         'salary' => '₱30,000–₱70,000/month',  'description' => 'Creates video games for computers and mobile devices.'],
            ['id' => 15, 'title' => 'DevOps Engineer',        'salary' => '₱50,000–₱100,000/month', 'description' => 'Improves software deployment and system operations.'],
        ];
        foreach ($jobs as $job) {
            \DB::table('job_listing')->insert($job);
        }
            }
}
