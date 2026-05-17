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
        $jobs =[ ['title' => 'Software Developer',     'salary' => '₱30,000–₱70,000/month',  'description' => 'Builds and maintains software applications and systems.'],
            ['title' => 'Web Developer',           'salary' => '₱25,000–₱60,000/month',  'description' => 'Creates and manages websites and web applications.'],
            ['title' => 'Front-End Developer',     'salary' => '₱30,000–₱65,000/month',  'description' => 'Designs the visual parts of websites users interact with.'],
            ['title' => 'Back-End Developer',      'salary' => '₱35,000–₱75,000/month',  'description' => 'Handles server-side logic, databases, and system functions.'],
            ['title' => 'Full-Stack Developer',    'salary' => '₱40,000–₱85,000/month',  'description' => 'Works on both front-end and back-end development.'],
            ['title' => 'Data Analyst',            'salary' => '₱30,000–₱65,000/month',  'description' => 'Collects and studies data to help decision-making.'],
            ['title' => 'Database Administrator', 'salary' => '₱35,000–₱70,000/month',  'description' => 'Manages and secures company databases.'],
            ['title' => 'Network Administrator',  'salary' => '₱30,000–₱60,000/month',  'description' => 'Maintains computer networks and internet systems.'],
            ['title' => 'Cybersecurity Analyst',  'salary' => '₱40,000–₱80,000/month',  'description' => 'Protects systems from hackers and cyber threats.'],
            ['title' => 'Mobile App Developer',   'salary' => '₱35,000–₱75,000/month',  'description' => 'Develops apps for Android and iOS devices.'],
            ['title' => 'UI/UX Designer',         'salary' => '₱30,000–₱65,000/month',  'description' => 'Designs user-friendly and attractive digital interfaces.'],
            ['title' => 'IT Support Specialist',  'salary' => '₱20,000–₱45,000/month',  'description' => 'Fixes technical issues and supports users.'],
            ['title' => 'Cloud Engineer',         'salary' => '₱45,000–₱90,000/month',  'description' => 'Manages cloud systems and online servers.'],
            ['title' => 'Game Developer',         'salary' => '₱30,000–₱70,000/month',  'description' => 'Creates video games for computers and mobile devices.'],
            ['title' => 'DevOps Engineer',        'salary' => '₱50,000–₱100,000/month', 'description' => 'Improves software deployment and system operations.'],
        ];
        foreach ($jobs as $job) {
            \DB::table('job_listing')->insert($job);
        }
            }
}
