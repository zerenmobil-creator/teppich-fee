import json, urllib.request, sys
API = 'https://teppich-fee.de/wp-json/wp/v2/posts'
faq = [
 ("Wie bekomme ich Hundehaare am besten aus dem Teppich?",
  "Mit einem leicht angefeuchteten Gummihandschuh oder einem Gummibesen lösen sich die Haare gut aus den Fasern. Danach langsam und in mehreren Richtungen saugen, am besten mit Turbo- oder Tierhaarbürste."),
 ("Warum reicht normales Saugen bei Hundehaaren oft nicht?",
  "Hundehaare verhaken sich in den Fasern und laden sich statisch auf. Der Sauger zieht sie dann kaum heraus, vor allem bei Hochflor- und Shaggy-Teppichen."),
 ("Wie oft sollte ich mit Hund im Haushalt saugen?",
  "In der Fellwechsel-Zeit am besten täglich, sonst mehrmals pro Woche. Je weniger sich die Haare festtreten, desto leichter gehen sie raus."),
 ("Lohnt sich eine professionelle Teppichreinigung bei Hundehaaren?",
  "Ja, wenn sich Haare, Staub und Geruch tief im Teppich festgesetzt haben. Bei Teppich-Fee wird jeder Teppich ausgeklopft, abgesaugt, gewaschen, im Trockenraum getrocknet und danach erneut abgesaugt."),
 ("Was kostet die Reinigung eines Teppichs mit Hundehaaren?",
  "Die vollautomatische Reinigung kostet 8 € pro m², die Handwäsche 16 € pro m², jeweils inkl. MwSt. Hat der Hund ein Missgeschick hinterlassen, kommt die hygienische Reinigung für 15 € pauschal pro Teppich dazu."),
]
faq_html = ''.join(f'<h3>{q}</h3>\n<p>{a}</p>\n' for q, a in faq)
schema = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [
    {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in faq]}
content = f'''<!-- wp:html -->
<style>.tfk h3{{font-size:19px;font-weight:700;margin-top:20px}}.tfk li{{margin-bottom:6px}}</style>
<!-- /wp:html -->
<div class="tfk">
<p>Wer einen Hund hat, kennt das: Die Haare landen überall – und besonders hartnäckig im <strong>Teppich</strong>. Sie verhaken sich in den Fasern, laden sich statisch auf und bleiben selbst nach dem Saugen sichtbar. Mit den richtigen Handgriffen bekommen Sie die meisten Hundehaare aber schnell heraus.</p>
<h2>Warum Hundehaare so fest im Teppich sitzen</h2>
<p>Hundehaare sind oft fein und leicht gekrümmt. Beim Darüberlaufen werden sie tief in den Flor gedrückt und verhaken sich dort. Dazu kommt die statische Aufladung, vor allem bei Kunstfasern und trockener Heizungsluft. Am schwierigsten ist es bei <a href="https://teppich-fee.de/shaggy-teppich-reinigen/">Hochflor- und Shaggy-Teppichen</a>.</p>
<h2>7 Tipps gegen Hundehaare im Teppich</h2>
<ol>
<li><strong>Gummihandschuh:</strong> Ziehen Sie einen Haushaltshandschuh an, feuchten Sie ihn leicht an und streichen Sie mit der Hand über den Teppich. Die Haare rollen sich zu kleinen Knäueln zusammen, die Sie einfach aufsammeln.</li>
<li><strong>Gummibesen oder Fensterabzieher:</strong> Funktioniert nach dem gleichen Prinzip und schont den Rücken bei großen Teppichen. Immer in eine Richtung ziehen.</li>
<li><strong>Richtig saugen:</strong> Langsam und in mehreren Richtungen saugen – erst mit, dann gegen den Strich. Eine Turbo- oder Tierhaarbürste hilft deutlich.</li>
<li><strong>Leicht befeuchten:</strong> Etwas Wasser aus der Sprühflasche (nur fein nebeln, nicht nass machen) verringert die statische Aufladung, die Haare lösen sich leichter.</li>
<li><strong>Fusselrolle für kleine Flächen:</strong> Ideal für Läufer, Ränder und Fransen-Bereiche.</li>
<li><strong>Hund regelmäßig bürsten:</strong> Am besten draußen. Was in der Bürste landet, landet nicht im Teppich – besonders während des Fellwechsels im Frühjahr und Herbst.</li>
<li><strong>Lieblingsplatz abdecken:</strong> Legt sich der Hund immer an dieselbe Stelle, hilft eine waschbare Decke darauf.</li>
</ol>
<h2>Was Sie besser lassen</h2>
<ul>
<li>Den Teppich <strong>nass schrubben</strong> – dabei verfilzen die Haare eher noch mehr mit den Fasern.</li>
<li><strong>Scharfe Reiniger oder Teppichpulver</strong> in großen Mengen – Rückstände ziehen neuen Schmutz an.</li>
<li>Mit der <strong>harten Bürste</strong> über empfindliche Wollteppiche – das raut die Oberfläche auf.</li>
</ul>
<h2>Wann sich die professionelle Reinigung lohnt</h2>
<p>Haben sich Haare, feiner Staub und Hundegeruch über Monate tief im Teppich festgesetzt, kommt man mit Handschuh und Sauger nicht mehr weiter. In unserer Teppichwäscherei in Kelkheim wird jeder Teppich <strong>ausgeklopft, abgesaugt, vorbehandelt, gewaschen, geschleudert und im Trockenraum getrocknet</strong> – danach wird er noch einmal abgesaugt und kontrolliert. Weichspüler und Frischeduft sind inklusive.</p>
<p>Die vollautomatische Reinigung kostet <strong>8 € pro m²</strong>, die schonende Handwäsche für Orient-, Berber- und handgeknüpfte Teppiche <strong>16 € pro m²</strong> (alle Preise inkl. MwSt.). Hat der Hund ein Missgeschick hinterlassen, hilft unsere hygienische Reinigung – mehr dazu im Beitrag <a href="https://teppich-fee.de/2026/11/27/urinflecken-teppich-entfernen/">Urinflecken im Teppich entfernen</a>. Alle Preise finden Sie auf der <a href="https://teppich-fee.de/preise/">Preisseite</a>, welche Teppiche wir reinigen, steht unter <a href="https://teppich-fee.de/welche-teppiche-werden-gereinigt/">Welche Teppiche werden gereinigt?</a></p>
<h2>Häufige Fragen zu Hundehaaren im Teppich</h2>
{faq_html}</div>
<!-- wp:html -->
<script type="application/ld+json">{json.dumps(schema, ensure_ascii=False)}</script>
<!-- /wp:html -->
<div style="background:#F7F3EA;padding:24px;border-radius:8px;margin-top:32px">
<h2>Teppich abholen lassen</h2>
<p>Wir holen Ihren Teppich im Rhein-Main-Gebiet kostenlos ab und bringen ihn nach 3–5&nbsp;Werktagen sauber zurück – zum Beispiel in <a href="https://teppich-fee.de/teppichreinigung-frankfurt/">Frankfurt</a>, <a href="https://teppich-fee.de/teppichreinigung-bad-homburg/">Bad Homburg</a> oder <a href="https://teppich-fee.de/teppichreinigung-hofheim/">Hofheim</a>.</p>
<p><a href="https://teppich-fee.de/teppichreinigung-buchen/" style="display:inline-block;background:#F3B740;color:#000;padding:12px 24px;border-radius:6px;font-weight:bold;text-decoration:none">Jetzt Preis berechnen und buchen</a></p>
<p>Fragen? Rufen Sie an: <a href="tel:+491725172253">0172 517 22 53</a> – auch per WhatsApp.</p>
</div>
'''
body = {'title': 'Hundehaare aus dem Teppich entfernen: 7 Tipps, die wirklich helfen', 'slug': 'hundehaare-teppich-entfernen',
 'status': 'draft', 'categories': [43], 'content': content,
 'meta': {'_seopress_titles_title': 'Hundehaare aus dem Teppich entfernen – 7 Tipps | Teppich-Fee',
  '_seopress_titles_desc': 'Hundehaare im Teppich? Mit Gummihandschuh, richtiger Saugtechnik und diesen 7 Tipps gehen sie raus. Plus: wann sich die Teppichreinigung lohnt.',
  '_seopress_social_fb_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_fb_img_attachment_id': '3634',
  '_seopress_social_fb_img_width': '1200', '_seopress_social_fb_img_height': '630',
  '_seopress_social_twitter_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_twitter_img_attachment_id': '3634'}}
pid = sys.argv[1] if len(sys.argv) > 1 else ''
r = json.load(urllib.request.urlopen(urllib.request.Request(API + (f'/{pid}' if pid else ''), data=json.dumps(body).encode(), headers={'Content-Type': 'application/json'}, method='POST')))
print(r['id'], r['status'], r['link'])
