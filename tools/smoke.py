#!/usr/bin/env python3
"""Проверяет HTTP-доступ, роли и границы демонстрационных данных."""
import argparse, hashlib, http.cookiejar, json, re, time, urllib.parse, urllib.request, urllib.error
parser=argparse.ArgumentParser(description=__doc__);parser.add_argument('--base-url',required=True);args=parser.parse_args();BASE=args.base_url.rstrip('/');checks=[]
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self,*args,**kwargs):return None
def browser():
    jar=http.cookiejar.CookieJar();return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar)),urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar),NoRedirect())
def get(client,path,status=200,form=None):
    request=urllib.request.Request(BASE+path,data=urllib.parse.urlencode(form).encode() if form is not None else None,headers={'Origin':BASE} if form is not None else {})
    try:response=client.open(request,timeout=15)
    except urllib.error.HTTPError as error:response=error
    body=response.read().decode('utf8');assert response.status==status,(path,response.status,status)
    checks.append({'path':path,'method':'POST' if form is not None else 'GET','status':status});return body
def token(body):
    match=re.search(r'name="csrf"\s+value="([a-f0-9]+)"',body);assert match,'CSRF token missing';return match[1]
def login(role):
    client,no_redirect=browser();page=get(client,'/login.php');get(client,'/login.php',form={'csrf':token(page),'demo_role':role});return client,no_redirect
for attempt in range(30):
    try:urllib.request.urlopen(BASE+'/',timeout=2).close();break
    except (OSError,urllib.error.URLError):time.sleep(.25)
else:raise SystemExit('HTTP server is not ready')
guest,guest_no_redirect=browser()
for path in ['/','/login.php','/services.php','/how-it-works.php','/faq.php','/page.php?slug=about','/page.php?slug=demo-data','/page.php?slug=support-info','/search.php?q=7707083893','/maintenance.php']:
    body=get(guest,path);assert 'id="wdsr-attribution"' in body,(path,'attribution')
for n in [1,2]:get(guest,'/report.php?id='+hashlib.md5(('showcase-company-'+str(n)).encode()).hexdigest())
get(guest,'/report.php?id=missing',404);get(guest,'/api/check-progress.php?id=missing',401);get(guest,'/page.php?slug=draft-example',404)
for path in ['/includes/config.php','/database/demo.sql','/.git/config','/router.php','/_missing_smoke_page']:get(guest,path,404)
for path in ['/register.php','/process.php','/payment-choice.php']:get(guest,path,403)
client,client_nr=login('client');home=get(client,'/user-dashboard.php');ids=re.findall(r'report.php\?id=([a-f0-9]{32})',home);public={hashlib.md5(('showcase-company-'+str(n)).encode()).hexdigest() for n in [1,2]};own=next(x for x in ids if x not in public)
get(client,'/report.php?id='+own);get(client,'/admin-users.php',403);get(client,'/api/check-progress.php?id='+own)
for tab in ['reports','payments','profile','logs']:get(client,'/user-dashboard.php?tab='+tab)
get(client,'/support.php');get(client,'/user-dashboard.php',403,{'action':'update_profile'})
other,other_nr=login('client-other');get(other,'/report.php?id='+own,403)
admin,admin_nr=login('admin')
for path in ['/admin-dashboard.php','/admin-reports.php','/admin-users.php','/admin-logs.php','/admin-pages.php','/admin-prompts.php','/admin-seo-settings.php','/admin-smtp-settings.php','/admin-payment.php','/admin-antivirus.php','/admin-security.php','/admin-tickets.php','/admin-sitemap.php','/admin-maintenance.php']:get(admin,path)
get(admin,'/admin-pages.php',403,{'save_page':'1'})
for path in ['/logout','/logout.php']:
    current,current_nr=login('client');confirmation=get(current,path);get(current,'/user-dashboard.php');get(current_nr,path,403,{'csrf':'invalid'});get(current_nr,path,303,{'csrf':token(confirmation)});get(current_nr,'/user-dashboard.php',303)
print(json.dumps({'status':'ok','checks':len(checks)},ensure_ascii=False))
