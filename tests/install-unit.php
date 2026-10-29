<?php
require dirname(__DIR__).'/config/env.php';
require dirname(__DIR__).'/config/checks.php';
$rows=[];function check($name,$ok){global $rows;$rows[]=['test'=>$name,'pass'=>(bool)$ok];}
function rejects(callable $call): bool{try{$call();return false;}catch(Throwable){return true;}}
$dir=sys_get_temp_dir().'/propusk-install-unit-'.bin2hex(random_bytes(6));mkdir($dir,0700);
$file=$dir.'/test.env';
try{
    file_put_contents($file,"PROPUSK_UNIT_QUOTED=\"hello world\"\nPROPUSK_UNIT_LITERAL='\$HOME'\n");chmod($file,0600);
    propusk_load_env($file);check('quoted_value',getenv('PROPUSK_UNIT_QUOTED')==='hello world');check('no_interpolation',getenv('PROPUSK_UNIT_LITERAL')==='$HOME');
    putenv('PROPUSK_UNIT_PRIORITY=environment');file_put_contents($file,"PROPUSK_UNIT_PRIORITY=file\n");propusk_load_env($file);check('process_environment_wins',getenv('PROPUSK_UNIT_PRIORITY')==='environment');
    file_put_contents($file,"HOME=/tmp\n");check('reject_non_namespaced_key',rejects(fn()=>propusk_load_env($file)));
    file_put_contents($file,"PROPUSK_UNIT_DUP=one\nPROPUSK_UNIT_DUP=two\n");check('reject_duplicate_key',rejects(fn()=>propusk_load_env($file)));
    file_put_contents($file,"PROPUSK_UNIT_BAD=\"unterminated\n");check('reject_unclosed_quote',rejects(fn()=>propusk_load_env($file)));
    check('reject_env_in_webroot',rejects(fn()=>propusk_load_env(dirname(__DIR__).'/test.env')));
    check('reject_relative_storage',rejects(fn()=>propusk_normalize_path('relative/private')));
    check('parent_segments_normalized',propusk_normalize_path($dir.'/one/../two')===propusk_normalize_path($dir.'/two'));
    check('inside_webroot_detected',propusk_path_inside(dirname(__DIR__).'/config',dirname(__DIR__)));
    if(PHP_OS_FAMILY!=='Windows'){chmod($file,0644);clearstatcache(true,$file);check('reject_world_readable_env',rejects(fn()=>propusk_load_env($file)));chmod($file,0600);}
    $sql="-- ignored; comment\nSELECT 'one;two'; SELECT \"three;four\"; /* more; */";
    check('sql_parser_quotes_comments',propusk_schema_statements($sql)===["SELECT 'one;two'",'SELECT "three;four"']);
    check('sql_parser_rejects_unclosed_string',rejects(fn()=>propusk_schema_statements("SELECT 'unfinished;")));
    $schema=file_get_contents(dirname(__DIR__).'/database/schema.sql');$statements=propusk_schema_statements($schema);
    check('schema27_tables',count(array_filter($statements,fn($s)=>str_starts_with($s,'CREATE TABLE')))===27);
    check('schema_only_reference_seeds',count($statements)===30);
    check('schema_no_drop',!preg_match('/\b(?:DROP|TRUNCATE)\s+TABLE/i',preg_replace('/^--.*$/m','',$schema)));
    check('schema_no_business_seed',!preg_match('/INSERT\s+INTO\s+`?(?:companies|users|pass_requests|passes|pass_events)`?\b/i',$schema));
}finally{foreach(glob($dir.'/*')?:[] as $p)unlink($p);rmdir($dir);foreach(['QUOTED','LITERAL','PRIORITY','DUP','BAD'] as $name)putenv('PROPUSK_UNIT_'.$name);}
$failed=count(array_filter($rows,fn($row)=>!$row['pass']));echo json_encode(['tests'=>count($rows),'passed'=>count($rows)-$failed,'failed'=>$failed,'results'=>$rows],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;exit($failed?1:0);
