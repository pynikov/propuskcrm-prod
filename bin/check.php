<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
if(in_array('--help',$argv,true)){echo "Usage: PROPUSK_ENV_FILE=/external/app.env php bin/check.php [--pre-install] [--prepare-storage]\n";exit;}
try{
    require dirname(__DIR__).'/config/config.php';require dirname(__DIR__).'/config/checks.php';
    if(in_array('--prepare-storage',$argv,true))propusk_prepare_storage();
    $checks=propusk_preflight(in_array('--pre-install',$argv,true));$ok=propusk_checks_pass($checks);
    echo json_encode(['ok'=>$ok,'version'=>APP_VERSION,'checks'=>$checks],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT).PHP_EOL;exit($ok?0:1);
}catch(Throwable $e){fwrite(STDERR,'Preflight failed: '.$e->getMessage().PHP_EOL);exit(1);}
