<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FileSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('files')->insert([
            [
                'folder_id'      => null,
                'name'           => 'PDS_Template.xlsx',
                'original_name'  => 'PDS_Template.xlsx',
                'path'           => 'default_files/PDS_Template.xlsx',
                'size'           => 102400,
                'mime_type'      => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'owner_type'     => 'admin',
                'owner_id'       => 1,
                'is_archived'    => false,
                'archived_at'    => null,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'folder_id'      => null,
                'name'           => 'Sample_Document.docx',
                'original_name'  => 'Sample_Document.docx',
                'path'           => 'default_files/Sample_Document.docx',
                'size'           => 204800,
                'mime_type'      => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'owner_type'     => 'employee',
                'owner_id'       => 1,
                'is_archived'    => false,
                'archived_at'    => null,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
