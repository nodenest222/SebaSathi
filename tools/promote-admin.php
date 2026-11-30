<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
if(PHP_SAPI!=='cli'){http_response_code(404);exit("Not found\n");}
$email=$argv[1]??''; if(!filter_var($email,FILTER_VALIDATE_EMAIL)){fwrite(STDERR,"Usage: php tools/promote-admin.php learner@example.test\n");exit(2);}
$stmt=Database::getInstance()->connection()->prepare("UPDATE users SET role='admin' WHERE email=? AND account_status='active'");$stmt->execute([mb_strtolower($email,'UTF-8')]);
if($stmt->rowCount()!==1){fwrite(STDERR,"No active account updated. Register and log in once, then retry.\n");exit(1);}fwrite(STDOUT,"Administrator access enabled for the existing account.\n");
