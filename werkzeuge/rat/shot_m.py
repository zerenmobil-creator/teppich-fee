from playwright.sync_api import sync_playwright
c=open('rat/m_rendered.html').read()
T='Milben im Teppich: Tipps bei Hausstauballergie'
with sync_playwright() as p:
  b=p.chromium.launch()
  for name,o in [('phone',{**p.devices['iPhone 13']}),('pc',{'viewport':{'width':1366,'height':800},'device_scale_factor':1})]:
    pg=b.new_context(**o).new_page()
    pg.goto('https://teppich-fee.de/2026/11/27/wie-oft-teppich-reinigen/',wait_until='load',timeout=60000)
    pg.add_style_tag(content='#cmplz-cookiebanner-container,.cmplz-cookiebanner,.elementor-element-7fb4a01{display:none!important}')
    pg.evaluate("([c,t])=>{document.querySelector('.page-content').innerHTML=c;document.querySelector('h1.entry-title').textContent=t;}",[c,T])
    pg.wait_for_timeout(1200)
    print(name,pg.evaluate('document.documentElement.scrollWidth'),pg.evaluate('innerWidth'))
    top=pg.evaluate("document.querySelector('h1.entry-title').getBoundingClientRect().top+scrollY-20")
    end=pg.evaluate("document.querySelector('.page-content').getBoundingClientRect().bottom+scrollY+20")
    w=pg.evaluate('innerWidth')
    n=4 if name=='phone' else 1
    step=(end-top)/n
    for i in range(n):
      pg.screenshot(path=f'rat/m_{name}{i+1}.png',full_page=True,clip={'x':0,'y':top+i*step,'width':w,'height':step})
    print(name,end-top)
  b.close()
