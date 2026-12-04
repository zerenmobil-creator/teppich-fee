try:
    from playwright.sync_api._generated import BrowserType
    _o=BrowserType.launch
    def _l(self,*a,**k):
        k.setdefault('executable_path','/opt/pw-browsers/chromium');return _o(self,*a,**k)
    BrowserType.launch=_l
except Exception: pass
