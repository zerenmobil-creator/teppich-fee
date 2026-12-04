import json, re, sys, urllib.request
import rm_build as R
sys.path.insert(0,'ort2'); import towns as TW
OFF=14
Z80 = ['35510', '35519', '55116', '55118', '55120', '55122', '55124', '55126', '55127', '55128', '55129', '55130', '55131', '55218', '55246', '55252', '55257', '55262', '55268', '55283', '55294', '55299', '61130', '61169', '61191', '61194', '61197', '61200', '61203', '61206', '61209', '61229', '61231', '61239', '61250', '61267', '61273', '61276', '61279', '61389', '63106', '63110', '63225', '63322', '63328', '63329', '63477', '63486', '63499', '63500', '63505', '63512', '63517', '63526', '63532', '63533', '63538', '63546', '63549', '63571', '63579', '63584', '63594', '63654', '63674', '63691', '63694', '63695', '63754', '63755', '63762', '63776', '63791', '63796', '63801', '63811', '63814', '63867', '64270', '64271', '64272', '64273', '64274', '64275', '64276', '64277', '64278', '64279', '64280', '64281', '64283', '64285', '64287', '64289', '64291', '64293', '64295', '64297', '64304', '64305', '64306', '64307', '64308', '64319', '64331', '64347', '64380', '64390', '64409', '64521', '64546', '64560', '64569', '64572', '64589', '64807', '64832', '64839', '64846', '64850', '64859', '65183', '65185', '65187', '65189', '65191', '65193', '65195', '65197', '65199', '65201', '65203', '65205', '65207', '65232', '65239', '65343', '65344', '65345', '65346', '65347', '65396', '65428', '65439', '65450', '65451', '65462', '65468', '65474', '65479', '65510', '65520', '65527', '65529']
base = json.loads(json.load(open('p_of_live.json'))['meta']['_elementor_data'])
B = 'https://teppich-fee.de/wp-json/wp/v2/pages/'

T=[t[1:] for t in TW.T]; PIDS=[t[0] for t in TW.T]
SIZES = [(140,200),(200,300),(160,230),(250,350),(80,300),(170,240),(190,290),(120,170),(240,340),(200,200),(230,320),(300,400),(200,290),(100,150)]
# Reihenfolge der mittleren Abschnitte: st=Stadtteile, ab=Ablauf, pr=Preise, wa=Warum (beige, nie am Rand), fq=FAQ
ORDERS = [['st','ab','pr','wa','fq'],['ab','wa','st','pr','fq'],['st','pr','wa','ab','fq'],['pr','st','ab','wa','fq'],
          ['ab','st','wa','fq','pr'],['st','wa','pr','fq','ab'],['pr','wa','st','ab','fq']]
SEC = {'st':'05efe75','ab':'a7e1775','pr':'5409a90','wa':'5ceb546','fq':'0001f5e'}

def eur(x): return f'{x:,.2f}'.replace(',', 'X').replace('.', ',').replace('X', '.') + ' €'
def m2(x): return (f'{x:.2f}'.rstrip('0').rstrip('.')).replace('.', ',')

def build(i):
    key, N, plz, lage, groups, abl, tw = T[i]; i = i + OFF
    mbw = 80 if plz in Z80 else 50
    mq = '10' if mbw == 80 else '6,25'
    v = lambda lst: lst[i % len(lst)]
    d = json.loads(json.dumps(base))
    f = lambda x: R.find(d, x)['settings']
    # Hero
    f('710b924')['title'] = v([f'Teppichreinigung in {N} – mit Abhol- und Lieferservice', f'Teppichreinigung {N}: Abholung und Lieferung kostenlos',
                               f'Teppichreinigung für {N} – wir holen ab und bringen zurück', f'Teppiche reinigen lassen in {N} – mit Hol- und Bringservice'])
    p1 = v([f'<p>{lage}. Auch hier holen wir Ihre Teppiche direkt an der Haustür ab, reinigen sie in unserer Teppichwäscherei in Kelkheim im Taunus und bringen sie sauber zurück – Abholung und Lieferung sind kostenlos.</p>',
            f'<p>Sie suchen eine Teppichreinigung in {N}? Teppich Fee holt Ihre Teppiche bei Ihnen zu Hause ab, reinigt sie in unserer eigenen Teppichwäscherei in Kelkheim im Taunus und liefert sie wieder an. {lage} – wir sind regelmäßig in der Gegend unterwegs.</p>',
            f'<p>Schwere Teppiche selbst zur Reinigung bringen? Nicht nötig. {lage}, und wir kommen zu Ihnen: Abholung, Reinigung in Kelkheim und Lieferung – Hin- und Rückweg sind kostenlos.</p>'])
    p2 = v([f'<p><strong>Feste Tourtage gibt es für {N} nicht: Wir kommen nach Bedarf.</strong> Sie buchen, wir melden uns und stimmen einen Abholtermin ab, der Ihnen passt.</p>',
            f'<p><strong>Für {N} vereinbaren wir den Abholtermin individuell.</strong> Nach Ihrer Buchung rufen wir an und finden einen Termin, der in Ihren Alltag passt.</p>',
            f'<p><strong>Abholung in {N} nach Absprache:</strong> Buchen Sie online oder telefonisch, wir melden uns zeitnah mit einem Terminvorschlag.</p>',
            f'<p><strong>Einen festen Tourtag für {N} gibt es nicht</strong> – dafür flexible Termine. Wir melden uns nach Ihrer Buchung.</p>'])
    p3 = v(['<p>In unserer Teppichwäscherei durchläuft jeder Teppich mehrere Schritte: Ausklopfen, Absaugen, Fleckenbehandlung, Wäsche, Zentrifuge und Trocknung im Trockenraum.</p>',
            '<p>Orient-, Berber- und handgeknüpfte Teppiche reinigen wir schonend in der Handwäsche, alle anderen in der vollautomatischen Teppichwäsche.</p>',
            '<p>Ob Wohnzimmerteppich, Läufer oder Kinderzimmerteppich: Wir klopfen aus, saugen ab, behandeln Flecken vor, waschen und trocknen im Trockenraum.</p>'])
    f('9b05310')['editor'] = p1 + p2 + p3
    # Stadtteile
    gl = [b for _, b in groups]
    f('326c293')['title'] = v([f'Abholung in ganz {N}', f'Wir holen überall in {N} ab', f'{N} und alle {tw}e', f'Hier holen wir in {N} ab'])
    f('c63f42d')['editor'] = '<p>' + v([f'Ob Wohnung oder Haus – wir holen {abl} ab.', f'Unser Abholservice deckt ganz {N} ab, also auch {", ".join(gl)}.',
                                        f'Egal wo in {N} Sie wohnen: Wir kommen {abl} vorbei.']) + \
        ' ' + v(['<strong>Einen festen Abholtag gibt es nicht</strong> – wir fahren nach Bedarf und vereinbaren den Termin mit Ihnen.',
                 'Den Termin stimmen wir <strong>nach Absprache</strong> mit Ihnen ab.',
                 '<strong>Abholung nach Vereinbarung</strong> – Sie sagen uns, wann es passt.']) + '</p>'
    h = f('cabb838')['html']; j = h.find('<div class="tf-days">')
    f('cabb838')['html'] = h[:j] + '<div class="tf-days"><span>Abholung nach Absprache</span></div><div class="tf-st">' + ''.join(f'<div><h3>{a}</h3><p>{b}</p></div>' for a, b in groups) + '</div>'
    # Ablauf
    f('d7e7b68')['title'] = v([f'So funktioniert es in {N}', 'In vier Schritten zum sauberen Teppich', f'Ablauf für Kunden aus {N}', 'So einfach geht’s'])
    f('b7d8896')['editor'] = v([
        f'<ol><li><strong>Termin buchen</strong> – online oder per Telefon.</li><li><strong>Abholung</strong> – wir melden uns und vereinbaren mit Ihnen einen Termin. Dann holen wir Ihre eingerollten Teppiche {abl} ab. Sie erhalten ein Protokoll und einen Kostenvoranschlag.</li><li><strong>Reinigung</strong> – in unserer Teppichwäscherei in Kelkheim: Ausklopfen, Fleckenbehandlung, Wäsche, Zentrifuge, Trockenraum.</li><li><strong>Lieferung</strong> – in der Regel nach 3–5 Werktagen bringen wir die Teppiche sauber zu Ihnen zurück.</li></ol>',
        f'<ol><li><strong>Online buchen oder anrufen</strong> – Teppiche auswählen, Maße eingeben, Adresse angeben.</li><li><strong>Wir holen ab</strong> – nach kurzer Terminabsprache holen wir die eingerollten Teppiche {abl} ab. Vor Ort erhalten Sie ein Protokoll und einen Kostenvoranschlag.</li><li><strong>Wäsche in Kelkheim</strong> – Ausklopfen, Fleckenbehandlung, Wäsche, Zentrifuge und Trocknung im Trockenraum.</li><li><strong>Rückgabe</strong> – nach etwa 3–5 Werktagen bringen wir die sauberen Teppiche zurück nach {N}.</li></ol>',
        f'<ol><li><strong>Teppiche anmelden</strong> – über das Buchungsformular oder telefonisch unter 0172 517 22 53.</li><li><strong>Abholung</strong> – wir melden uns, vereinbaren den Termin und holen Ihre eingerollten Teppiche ab, {abl}. Dabei bekommen Sie ein Protokoll und einen Kostenvoranschlag.</li><li><strong>Reinigen und trocknen</strong> – in unserer Teppichwäscherei in Kelkheim, mit Fleckenbehandlung und Trockenraum.</li><li><strong>Zurück zu Ihnen</strong> – meist nach 3–5 Werktagen, sauber und frisch.</li></ol>'])
    # Preise
    w, l = SIZES[i % len(SIZES)]; a = w * l / 10000
    f('9b79f1a')['title'] = v(['Preise', f'Was kostet die Teppichreinigung in {N}?', f'Preise für {N}', 'Unsere Preise'])
    f('0f2adb8')['editor'] = ('<ul><li><strong>Vollautomatische Reinigung:</strong> 8 € pro m²</li><li><strong>Handwäsche:</strong> 16 € pro m² – schonender, für Orient-, Berber- und handgeknüpfte Teppiche</li></ul>'
        f'<p>Beispiel: Ein Teppich mit {w} × {l} cm ({m2(a)} m²) kostet in der vollautomatischen Reinigung {eur(a*8)}, in der Handwäsche {eur(a*16)}. '
        f'Für {N} gilt ein Mindestbestellwert von {mbw} €. Weichspüler und Frischeduft sind inklusive, alle Preise inkl. MwSt. Alle Details finden Sie auf der Seite <a href="https://teppich-fee.de/preise/">Preise</a>.</p>')
    # Warum
    f('1236846')['title'] = v([f'Warum Kunden aus {N} uns wählen', 'Darauf können Sie sich verlassen', f'Ihre Vorteile in {N}', 'Warum Teppich-Fee?'])
    pool = [f'<strong>Alles aus einer Hand:</strong> Abholung, Reinigung und Lieferung in {N}.',
            '<strong>Transparent:</strong> Sie erhalten bei der Abholung ein Protokoll und einen Kostenvoranschlag.',
            '<strong>Klare Preise:</strong> ab 8 € pro m² inkl. MwSt., ohne versteckte Kosten.',
            '<strong>Frisch:</strong> Weichspüler und Frischeduft sind inklusive.',
            '<strong>Umweltfreundlich:</strong> biologisch abbaubare Reinigungsmittel.',
            '<strong>Eigene Teppichwäscherei:</strong> Wir reinigen selbst in Kelkheim im Taunus.',
            '<strong>Schonende Handwäsche:</strong> für Orient-, Berber- und handgeknüpfte Teppiche.',
            '<strong>Bequem:</strong> kein Schleppen – wir holen direkt an Ihrer Haustür ab.']
    k = (i * 3) % len(pool); sel = (pool[k:] + pool[:k])[:5]
    f('68d0d65')['editor'] = '<ul>' + ''.join(f'<li>{x}</li>' for x in sel) + '</ul>'
    # FAQ
    f('86262b4')['title'] = v(['Häufige Fragen', f'Fragen zur Teppichreinigung in {N}', 'FAQ', f'Häufige Fragen aus {N}'])
    st_all = ', '.join(gl)
    Fq = [(v([f'An welchen Tagen holen Sie in {N} ab?', f'Wann holen Sie in {N} ab?']),
           f'Für {N} gibt es keine festen Tourtage, wir kommen nach Bedarf. Nach Ihrer Buchung melden wir uns und vereinbaren einen Abholtermin.'),
          (v([f'Holen Sie auch in meinem {tw} ab?', f'Fahren Sie alle {tw}e von {N} an?']),
           f'Ja, wir holen in ganz {N} ab ({st_all}). Geben Sie bei der Buchung einfach Ihre Adresse ein.'),
          ('Gibt es einen Mindestbestellwert?',
           f'Ja, für {N} beträgt der Mindestbestellwert {mbw} €. Das entspricht zum Beispiel {mq} m² in der vollautomatischen Reinigung. Liegt Ihre Bestellung darunter, können Sie einen weiteren Teppich dazulegen oder den Differenzbetrag übernehmen.')]
    extra = [('Kostet die Abholung extra?', f'Nein. Abholung und Lieferung in {N} sind kostenlos.'),
             ('Wie lange dauert die Reinigung?', 'In der Regel 3–5 Werktage von der Abholung bis zur Lieferung.'),
             ('Was ist im Preis enthalten?', 'Ausklopfen, Absaugen, Fleckenbehandlung, Wäsche, Trocknung, Endkontrolle sowie Weichspüler und Frischeduft. Details unter <a href="https://teppich-fee.de/preise/">Preise</a>.'),
             ('Muss ich den Teppich vorbereiten?', 'Bitte räumen Sie Möbel vom Teppich und rollen Sie ihn vor dem Abholtermin ein. Den Rest übernehmen wir.'),
             ('Kann ich auch per WhatsApp buchen?', 'Ja. Schreiben oder rufen Sie uns an unter <a href="tel:+491725172253">0172 517 22 53</a> – auch per WhatsApp.'),
             ('Reinigen Sie auch Orientteppiche?', 'Ja. Orient-, Berber- und handgeknüpfte Teppiche reinigen wir schonend in der Handwäsche für 16 € pro m².')]
    k = i % len(extra); Fq += (extra[k:] + extra[:k])[:4]
    Fq.append(('Welche Teppiche reinigen Sie nicht?', 'Seidenteppiche, antike Teppiche sowie Teppiche aus Jute, Kokos oder Sisal. Beschädigte Teppiche reinigen wir nur auf eigene Gefahr. Mehr dazu unter <a href="https://teppich-fee.de/welche-teppiche-werden-gereinigt/">Welche Teppiche werden gereinigt?</a>'))
    head, tail = Fq[:3], Fq[3:]
    Fq = [head[0]] + tail[:2] + head[1:] + tail[2:] if i % 2 else Fq
    f('2e5e265')['editor'] = ''.join(f'<p><strong>{q}</strong><br>{a}</p>' for q, a in Fq)
    sch = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [{"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": re.sub('<[^>]+>', '', a)}} for q, a in Fq]}
    f('d85da0e')['html'] = '<script type="application/ld+json">' + json.dumps(sch, ensure_ascii=False) + '</script>'
    # CTA
    f('286672b')['title'] = v([f'Jetzt Teppichreinigung in {N} buchen', f'Teppich-Abholung in {N} anfragen', 'Bereit für saubere Teppiche?', f'Jetzt Termin in {N} vereinbaren'])
    f('4f9b2a4')['editor'] = v(['<p>Wählen Sie Ihre Teppiche, geben Sie Ihre Adresse ein – wir melden uns zur Terminabsprache.</p>',
                                '<p>Buchen Sie in wenigen Minuten online. Wir rufen Sie an und vereinbaren die Abholung.</p>',
                                '<p>Maße eingeben, Preis sehen, buchen – den Abholtermin stimmen wir danach mit Ihnen ab.</p>'])
    # Reihenfolge
    o = ORDERS[i % len(ORDERS)]
    byid = {e['id']: e for e in d}
    d = [byid['4803b1b']] + [byid[SEC[x]] for x in o] + [byid['66e3a6a']]
    s = json.dumps(d, ensure_ascii=False)
    left = [m for m in re.findall(r".{50}Offenbach.{30}", s) if not re.search(r"(Kreises|Kreis|von|und) Offenbach|Offenbach und", m)]; assert not left, (key, left)
    assert 'wie neu' not in s and '70 €' not in s
    return d, N, key

def post(i, status='publish'):
    d, N, key = build(i)
    pid0 = PIDS[i]; i = i + OFF
    v = lambda lst: lst[i % len(lst)]
    body = {'title': f'Teppichreinigung {N}', 'slug': f'teppichreinigung-{key}', 'status': status, 'template': 'elementor_header_footer',
            'meta': {'_elementor_data': json.dumps(d, ensure_ascii=False), '_elementor_edit_mode': 'builder', '_elementor_template_type': 'wp-page',
                     '_seopress_titles_title': v([f'Teppichreinigung {N} | Abholung & Lieferung | Teppich-Fee', f'Teppichreinigung in {N} mit Abholservice | Teppich-Fee', f'Teppich reinigen lassen in {N} | Teppich-Fee']),
                     '_seopress_titles_desc': v([f'Teppichreinigung in {N} mit kostenloser Abholung und Lieferung. Vollautomatisch ab 8 €/m², Handwäsche 16 €/m². Jetzt online buchen: 0172 517 22 53.',
                                                 f'Wir holen Ihre Teppiche in {N} ab, reinigen sie in Kelkheim und bringen sie zurück. Ab 8 €/m² inkl. MwSt. Online buchen oder 0172 517 22 53.',
                                                 f'Teppiche in {N} reinigen lassen: Abholung nach Absprache, 3–5 Werktage, ab 8 €/m², Handwäsche 16 €/m². Jetzt buchen.']),
                     '_seopress_social_fb_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg',
                     '_seopress_social_fb_img_attachment_id': '3634', '_seopress_social_fb_img_width': '1200', '_seopress_social_fb_img_height': '630',
                     '_seopress_social_twitter_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg',
                     '_seopress_social_twitter_img_attachment_id': '3634'}}
    r = json.load(urllib.request.urlopen(urllib.request.Request(B + str(pid0), data=json.dumps(body).encode(), headers={'Content-Type': 'application/json'}, method='POST')))
    pid = r['id']; assert pid == pid0
    css = open('qa/dm_css.css').read().replace('.elementor-3595', f'.elementor-{pid}')
    for e in d:
        w = R.find([e], 'cabb838')
        if w: w['settings']['html'] = f'<style id="tf-css">{css}</style>' + w['settings']['html']
    urllib.request.urlopen(urllib.request.Request(B + str(pid), data=json.dumps({'meta': {'_elementor_data': json.dumps(d, ensure_ascii=False)}}).encode(), headers={'Content-Type': 'application/json'}, method='POST'))
    print(key, pid, r['link'], flush=True)
    return key, pid, r['link']

if __name__ == '__main__':
    if sys.argv[1] == 'dry':
        for i in range(len(T)): d, N, k = build(i); print(k, [e['id'] for e in d])
    else:
        out = [post(i, sys.argv[1]) for i in range(len(T))]
        json.dump(out, open('ort2/ids.json', 'w'))
