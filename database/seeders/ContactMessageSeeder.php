<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ContactMessage;

class ContactMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ContactMessage::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Project Collaboration',
            'message' => 'Hi! I saw your portfolio and I\'m interested in collaborating on a web development project. Please let me know if you\'re available.',
            'is_read' => false,
        ]);

        ContactMessage::create([
            'name' => 'Sarah Wilson',
            'email' => 'sarah.wilson@company.com',
            'subject' => 'Job Opportunity',
            'message' => 'Hello Muhammad! We are a tech company looking for talented PHP developers. Your portfolio caught our attention. Would you be interested in discussing a position with us?',
            'is_read' => true,
        ]);

        ContactMessage::create([
            'name' => 'Mike Johnson',
            'email' => 'mike.j@gmail.com',
            'subject' => 'Website Feedback',
            'message' => 'Great portfolio! I really like the design and the projects you\'ve worked on. One suggestion: maybe add some more details about your development process.',
            'is_read' => false,
        ]);
    }
}
