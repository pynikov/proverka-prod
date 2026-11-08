<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit(1);
$root=dirname(__DIR__);$folder=sys_get_temp_dir().'/proverka-config-'.bin2hex(random_bytes(8));mkdir($folder,0700);
$valid=['host'=>'127.0.0.1','database'=>'proverka_test','username'=>'viewer','password'=>'local-test-placeholder','base_url'=>'http://127.0.0.1:8080','session_path'=>$folder];
$cases=['valid'=>$valid,'renamed-database'=>array_replace($valid,['database'=>'my_own_demo'])];
foreach(array_keys($valid) as $key){$case=$valid;unset($case[$key]);$cases['missing-'.$key]=$case;}
foreach(['url-path'=>['base_url'=>'http://127.0.0.1/subfolder'],'url-user'=>['base_url'=>'http://name@127.0.0.1'],'url-query'=>['base_url'=>'http://127.0.0.1/?q=1'],'database-name'=>['database'=>'bad-name!'],'sessions-in-web'=>['session_path'=>$root.'/web']] as $name=>$replace)$cases[$name]=array_replace($valid,$replace);
$count=0;
try{
 foreach($cases as $name=>$config){
  $file=$folder.'/config.php';file_put_contents($file,"<?php return ".var_export($config,true).";\n");chmod($file,0600);
  $worker='require '.var_export($root.'/web/includes/config.php',true).'; echo "CONFIG_OK";';
  $process=proc_open([PHP_BINARY,'-r',$worker],[1=>['pipe','w'],2=>['pipe','w']],$pipes,null,['PROVERKA_DEMO_CONFIG'=>$file]);
  if(!is_resource($process))throw new RuntimeException('Не удалось запустить PHP.');
  $output=stream_get_contents($pipes[1]);$errors=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);proc_close($process);
  $expected=in_array($name,['valid','renamed-database'],true);
  if(str_contains($output,'CONFIG_OK')!==$expected||$errors!=='')throw new RuntimeException('Проверка конфигурации не прошла:'.$name);
  $count++;
 }
 echo json_encode(['status'=>'ok','checks'=>$count]).PHP_EOL;
}finally{@unlink($folder.'/config.php');@rmdir($folder);}
