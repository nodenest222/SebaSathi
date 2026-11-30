<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') json_response(['error'=>'Method not allowed'],405);
json_response([
    'topic' => 'AJAX and HTTP',
    'note' => 'This note was requested asynchronously from the local SebaSathi application.',
    'note_bn' => 'এই নোটটি সেবাসাথী অ্যাপ থেকে পৃষ্ঠা রিফ্রেশ না করেই আনা হয়েছে।',
]);
