<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Document;
use Illuminate\Support\Facades\DB;
class DemoUsersSeeder extends Seeder
{
    public function run()
    {
        $owner = User::updateOrCreate(
            ['email' => 'owner@docspace.test'],
            [
                'name' => 'Demo Owner',
                'password' => bcrypt('Demo@12345'),
            ]
        );

        $collaborator = User::updateOrCreate(
            ['email' => 'collaborator@docspace.test'],
            [
                'name' => 'Demo Collaborator',
                'password' => bcrypt('Demo@12345'),
            ]
        );

        $document = Document::firstOrCreate(
            [
                'user_id' => $owner->id,
                'title' => 'Welcome to DocSpace',
            ],
            [
                'content' => json_encode([
                    'type' => 'doc',
                    'content' => [
                        [
                            'type' => 'paragraph',
                            'content' => [
                                [
                                    'type' => 'text',
                                    'text' => 'This is a sample document. You can edit and collaborate on it.',
                                ],
                            ],
                        ],
                    ],
                ]),
            ]
        );

        DB::table('document_shares')->updateOrInsert(
            [
                'document_id' => $document->id,
                'user_id' => $collaborator->id,
            ],
            [
                'permission' => 'edit',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
