"""Локальная проверка PHP на временных копиях. Исходники проверяемой системы не изменяются."""
import argparse,tempfile,shutil,subprocess,json,base64
from pathlib import Path
p=argparse.ArgumentParser();p.add_argument('--source',type=Path,default=Path(__file__).resolve().parents[1]);p.add_argument('--php',default='php');args=p.parse_args()
source=args.source.resolve();results=[]
files=['core/Attribution.php','index.php','LICENSE','NOTICE','resources/attribution.json','resources/attribution.sig','resources/attribution-public.pem']
def record(name,passed):
 results.append({'test':name,'pass':bool(passed)})
 if not passed:raise AssertionError(name)
def execute(root,expression):
 program="require "+json.dumps(str(root/'core/Attribution.php'))+";try { "+expression+" } catch (Throwable $e) { echo 'INTEGRITY_REJECTED'; }"
 r=subprocess.run([args.php,'-d','display_errors=0','-r',program],capture_output=True,text=True)
 if r.returncode:raise RuntimeError(r.stderr)
 return r.stdout
with tempfile.TemporaryDirectory(prefix='propusk-attribution-test-') as temp:
 temp=Path(temp)
 def fixture(name):
  root=temp/name;root.mkdir()
  for path in files:
   dest=root/path;dest.parent.mkdir(parents=True,exist_ok=True);shutil.copy2(source/path,dest)
  return root
 root=fixture('original');record('valid_signed_release',execute(root,"echo Attribution::verify()['ogrn'];")=='1255000092995')
 for filename in ['index.php','LICENSE','NOTICE','core/Attribution.php']:
  root=fixture('change-'+filename.replace('/','-'))
  path=root/filename
  with path.open('ab') as f:f.write(b'\n')
  record('protected_change_'+filename,execute(root,'Attribution::verify(); echo "ACCEPTED";')=='INTEGRITY_REJECTED')
 for filename in ['NOTICE','resources/attribution.json','resources/attribution.sig','resources/attribution-public.pem']:
  root=fixture('missing-'+filename.replace('/','-'));(root/filename).unlink()
  record('protected_missing_'+filename,execute(root,'Attribution::verify(); echo "ACCEPTED";')=='INTEGRITY_REJECTED')
 root=fixture('changed-owner');path=root/'resources/attribution.json';path.write_bytes(path.read_bytes().replace(b'5043091883',b'0000000000'))
 record('owner_signature_rejects_change',execute(root,'Attribution::verify(); echo "ACCEPTED";')=='INTEGRITY_REJECTED')
 root=fixture('changed-signature');path=root/'resources/attribution.sig';raw=bytearray(base64.b64decode(path.read_bytes()));raw[4]^=1;path.write_bytes(base64.b64encode(raw))
 record('signature_rejects_bit_change',execute(root,'Attribution::verify(); echo "ACCEPTED";')=='INTEGRITY_REJECTED')
 root=fixture('allowed-customization');(root/'config').mkdir();(root/'config/custom.php').write_text('<?php // Customer settings and business customization')
 record('ordinary_customization_not_locked',execute(root,'Attribution::verify(); echo "ACCEPTED";')=='ACCEPTED')
 root=fixture('html')
 cases={
  'valid_html':('$html',False),
  'missing_footer':('str_replace($footer,"",$html)',True),
  'duplicate_footer':('str_replace($footer,$footer.$footer,$html)',True),
  'changed_owner_html':('str_replace("5043091883","0000000000",$html)',True),
  'changed_link_html':('str_replace("https://wdsr.ru/","https://example.invalid/",$html)',True),
  'comment_only_footer':('"<!doctype html><html><body><!--".$footer."--></body></html>"',True),
  'hidden_parent':('str_replace("<body>","<body hidden>",$html)',True),
  'aria_hidden_parent':('str_replace("<body>",\'<body aria-hidden="true">\',$html)',True),
  'display_none_parent':('str_replace("<body>",\'<body style="display:none">\',$html)',True),
  'visibility_hidden_parent':('str_replace("<body>",\'<body style="visibility:hidden">\',$html)',True),
  'opacity_zero_parent':('str_replace("<body>",\'<body style="opacity:0">\',$html)',True),
  'font_size_zero_parent':('str_replace("<body>",\'<body style="font-size:0px">\',$html)',True),
 }
 for name,(expression,rejected) in cases.items():
  program='$footer=Attribution::render();$html="<!doctype html><html><body><main>Application</main>".$footer."</body></html>";$body=Attribution::guardResponse('+expression+');echo str_contains($body,"ATTRIBUTION_INTEGRITY")?"BLOCKED":"ALLOWED";'
  record(name,execute(root,program)==('BLOCKED' if rejected else 'ALLOWED'))
result={'tests':len(results),'passed':sum(x['pass'] for x in results),'failed':sum(not x['pass'] for x in results),'results':results,'database_access':False,'source_modified':False}
print(json.dumps(result,ensure_ascii=False,indent=2))
