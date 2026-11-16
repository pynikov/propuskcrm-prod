<?php
declare(strict_types=1);
require dirname(__DIR__).'/core/Demo.php';
$directory=sys_get_temp_dir().'/propusk-demo-credential-'.bin2hex(random_bytes(8));
define('PRIVATE_STORAGE_DIR',$directory);
$previous=getenv('PROPUSK_DEMO_PASSWORD');putenv('PROPUSK_DEMO_PASSWORD');
try {
    $first=Demo::password();$second=Demo::password();
    if(strlen($first)!==64||!ctype_xdigit($first)||$first!==$second)throw new RuntimeException('Credential must be random and stable');
    if(trim(file_get_contents($directory.'/.demo-password'))!==$first)throw new RuntimeException('Private persistence failed');
    foreach(Demo::catalog() as $account)if(isset($account['password']))throw new RuntimeException('Static catalog must not expose credentials');
    $override=bin2hex(random_bytes(32));putenv('PROPUSK_DEMO_PASSWORD='.$override);
    if(Demo::password()!==$override)throw new RuntimeException('Runtime credential override failed');
    echo "Private demo credential tests passed\n";
} finally {
    $previous===false?putenv('PROPUSK_DEMO_PASSWORD'):putenv('PROPUSK_DEMO_PASSWORD='.$previous);
    if(is_file($directory.'/.demo-password'))unlink($directory.'/.demo-password');
    if(is_dir($directory))rmdir($directory);
}
