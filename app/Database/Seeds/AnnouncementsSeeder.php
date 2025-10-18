<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'Welcome to the Student Portal',
                'content' => 'We are excited to announce the launch of our new student portal! Stay tuned for updates.',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Midterm Examination Schedule',
                'content' => 'Midterm exams will start on October 25, 2025. Please check your subjects for the detailed schedule.',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert multiple rows into the announcements table
        $this->db->table('announcements')->insertBatch($data);
    }
}

