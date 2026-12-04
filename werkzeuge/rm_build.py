import json, re, sys, urllib.request
base = json.loads(json.load(open('p_of_live.json'))['meta']['_elementor_data'])

TOWNS = {
 'rodgau': dict(name='Rodgau', adj='Rodgauer', plz='63110',
   groups=[('Norden &amp; Mitte', 'Weiskirchen, Hainhausen, Jügesheim, Dudenhofen'),
           ('Süden', 'Nieder-Roden, Rollwald, Ober-Roden')],
   st_head='Abholung in allen Rodgauer Stadtteilen',
   st_text='Ob Wohnung in Jügesheim, Haus in Nieder-Roden oder Ober-Roden: Wir holen in ganz Rodgau ab.',
   ablauf='in Jügesheim, Weiskirchen, Hainhausen, Dudenhofen, Nieder-Roden oder Ober-Roden',
   faq_st='Ja, wir fahren alle Rodgauer Stadtteile an – von Weiskirchen und Hainhausen bis Nieder-Roden, Rollwald und Ober-Roden.'),
 'maintal': dict(name='Maintal', adj='Maintaler', plz='63477',
   groups=[('Am Main', 'Dörnigheim, Bischofsheim'),
           ('Norden', 'Hochstadt, Wachenbuchen')],
   st_head='Abholung in allen vier Maintaler Stadtteilen',
   st_text='Ob Wohnung in Dörnigheim, Haus in Bischofsheim oder in Hochstadt und Wachenbuchen: Wir holen in ganz Maintal ab.',
   ablauf='in Dörnigheim, Bischofsheim, Hochstadt oder Wachenbuchen',
   faq_st='Ja, wir fahren alle vier Stadtteile an: Dörnigheim, Bischofsheim, Hochstadt und Wachenbuchen.'),
}

def find(els, i):
    for e in els:
        if e['id'] == i: return e
        r = find(e.get('elements', []), i)
        if r: return r

def build(key):
    t = TOWNS[key]; N = t['name']
    d = json.loads(json.dumps(base))
    find(d, '710b924')['settings']['title'] = f'Teppichreinigung in {N} – mit Abhol- und Lieferservice'
    find(d, '9b05310')['settings']['editor'] = (
        f'<p>Sie suchen eine Teppichreinigung in {N}? Teppich Fee holt Ihre Teppiche bei Ihnen zu Hause ab, reinigt sie in unserer Teppichwäscherei in Kelkheim im Taunus und bringt sie sauber zurück – Abholung und Lieferung sind kostenlos.</p>'
        f'<p><strong>Feste Tourtage gibt es für {N} nicht: Wir kommen nach Bedarf.</strong> Sie buchen, wir melden uns und stimmen einen Abholtermin ab, der Ihnen passt.</p>'
        '<p>In unserer Teppichwäscherei durchläuft jeder Teppich mehrere Schritte: Ausklopfen, Absaugen, Fleckenbehandlung, Wäsche, Zentrifuge und Trocknung im Trockenraum.</p>')
    find(d, '326c293')['settings']['title'] = t['st_head']
    find(d, 'c63f42d')['settings']['editor'] = f"<p>{t['st_text']} <strong>Einen festen Abholtag gibt es nicht</strong> – wir fahren nach Bedarf und vereinbaren den Termin mit Ihnen.</p>"
    h = find(d, 'cabb838')['settings']['html']
    i = h.find('<div class="tf-days">')
    find(d, 'cabb838')['settings']['html'] = h[:i] + '<div class="tf-days"><span>Abholung nach Absprache</span></div><div class="tf-st">' + ''.join(f'<div><h3>{a}</h3><p>{b}</p></div>' for a, b in t['groups']) + '</div>'
    find(d, 'd7e7b68')['settings']['title'] = f'So funktioniert es in {N}'
    e = find(d, 'b7d8896')['settings']
    e['editor'] = re.sub(r'Dann holen wir Ihre eingerollten Teppiche in Offenbach ab – [^.]*\.', f"Dann holen wir Ihre eingerollten Teppiche {t['ablauf']} ab.", e['editor'])
    assert 'Offenbach' not in e['editor']
    p = find(d, '0f2adb8')['settings']
    p['editor'] = p['editor'].replace('Weichspüler und Frischeduft sind inklusive.', 'Weichspüler und Frischeduft sind inklusive, alle Preise inkl. MwSt.')
    find(d, '1236846')['settings']['title'] = f'Warum Kunden aus {N} uns wählen'
    w = find(d, '68d0d65')['settings']; w['editor'] = w['editor'].replace('in Offenbach', f'in {N}')
    F = [(f'An welchen Tagen holen Sie in {N} ab?', f'Wir haben für {N} keine festen Tourtage, sondern kommen nach Bedarf. Nach Ihrer Buchung melden wir uns und vereinbaren einen Abholtermin.'),
         ('Holen Sie auch in meinem Stadtteil ab?', t['faq_st'] + ' Geben Sie bei der Buchung einfach Ihre Adresse ein.'),
         ('Kostet die Abholung extra?', f'Nein. Abholung und Lieferung in {N} sind kostenlos.'),
         ('Wie lange dauert die Reinigung?', 'In der Regel 3–5 Werktage von der Abholung bis zur Lieferung.'),
         ('Gibt es einen Mindestbestellwert?', f'Ja, für {N} beträgt der Mindestbestellwert 70 €. Das entspricht zum Beispiel 8,75 m² in der vollautomatischen Reinigung. Liegt Ihre Bestellung darunter, können Sie den Differenzbetrag übernehmen.')]
    old = find(d, '2e5e265')['settings']['editor']
    keep = old[old.find('<p><strong>Was ist im Preis'):]
    find(d, '2e5e265')['settings']['editor'] = ''.join(f'<p><strong>{q}</strong><br>{a}</p>' for q, a in F) + keep
    for blk in re.findall(r'<p>(.*?)</p>', keep):
        q, a = blk.split('<br>', 1)
        F.append((re.sub('<[^>]+>', '', q), re.sub('<[^>]+>', '', a)))
    sch = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [{"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in F]}
    find(d, 'd85da0e')['settings']['html'] = '<script type="application/ld+json">' + json.dumps(sch, ensure_ascii=False) + '</script>'
    find(d, '286672b')['settings']['title'] = f'Jetzt Teppichreinigung in {N} buchen'
    s = json.dumps(d, ensure_ascii=False)
    left = [m for m in re.findall(r'.{40}Offenbach.{40}', s)]
    assert not left, left
    return d, F

def post(key, status='draft', pid=None):
    t = TOWNS[key]; N = t['name']; d, F = build(key)
    body = {'title': f'Teppichreinigung {N}', 'slug': f'teppichreinigung-{key}', 'status': status, 'template': 'elementor_header_footer',
            'meta': {'_elementor_data': json.dumps(d, ensure_ascii=False), '_elementor_edit_mode': 'builder', '_elementor_template_type': 'wp-page',
                     '_seopress_titles_title': f'Teppichreinigung {N} | Abholung & Lieferung | Teppich-Fee',
                     '_seopress_titles_desc': f'Teppichreinigung in {N} mit kostenloser Abholung und Lieferung. Vollautomatisch ab 8 €/m², Handwäsche 16 €/m². Jetzt online buchen: 0172 517 22 53.',
                     '_seopress_social_fb_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg',
                     '_seopress_social_fb_img_attachment_id': '3634', '_seopress_social_fb_img_width': '1200', '_seopress_social_fb_img_height': '630',
                     '_seopress_social_twitter_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg',
                     '_seopress_social_twitter_img_attachment_id': '3634'}}
    url = 'https://teppich-fee.de/wp-json/wp/v2/pages' + (f'/{pid}' if pid else '')
    r = json.load(urllib.request.urlopen(urllib.request.Request(url, data=json.dumps(body).encode(), headers={'Content-Type': 'application/json'}, method='POST')))
    print(key, r['id'], r['status'], r['link'])
    return r['id']

if __name__ == '__main__':
    for k in ('rodgau', 'maintal'):
        post(k)
