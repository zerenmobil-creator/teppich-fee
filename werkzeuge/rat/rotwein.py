import json, urllib.request, sys
API = 'https://teppich-fee.de/wp-json/wp/v2/posts'
faq = [
 ("Wie bekomme ich Rotwein aus dem Teppich?",
  "Sofort mit einem saugfähigen, hellen Tuch tupfen, nicht reiben. Danach mit kaltem Wasser leicht befeuchten und wieder auftupfen, immer von außen nach innen. Bleibt ein Rand, hilft lauwarmes Wasser mit einem Tropfen mildem Spülmittel."),
 ("Wie entferne ich Kaffeeflecken aus dem Teppich?",
  "Schwarzen Kaffee wie Rotwein behandeln: tupfen, mit kaltem Wasser befeuchten, wieder tupfen. Bei Kaffee mit Milch kommt Fett dazu, dann hilft lauwarmes Wasser mit etwas mildem Spülmittel. Zum Schluss mit klarem Wasser nachtupfen."),
 ("Darf ich heißes Wasser auf einen Rotwein- oder Kaffeefleck geben?",
  "Besser nicht. Heißes Wasser kann den Farbstoff tiefer in die Faser bringen, bei Milchkaffee kann das Eiweiß gerinnen. Arbeiten Sie mit kaltem bis lauwarmem Wasser."),
 ("Gehen alte, eingetrocknete Flecken noch raus?",
  "Oft lassen sie sich deutlich aufhellen, ob sie ganz verschwinden, hängt aber von Faser, Farbe und Alter des Flecks ab. Eine Garantie kann niemand seriös geben. Je früher der Teppich in die Reinigung kommt, desto besser die Chancen."),
 ("Was kostet die Reinigung eines Teppichs mit Flecken?",
  "Die vollautomatische Reinigung kostet 8 € pro m², die Handwäsche für Orient-, Berber- und handgeknüpfte Teppiche 16 € pro m², jeweils inkl. MwSt. Abholung und Lieferung im Rhein-Main-Gebiet sind kostenlos."),
]
faq_html = ''.join(f'<h3>{q}</h3>\n<p>{a}</p>\n' for q, a in faq)
schema = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [
    {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in faq]}
content = f'''<!-- wp:html -->
<style>.tfk h3{{font-size:19px;font-weight:700;margin-top:20px}}.tfk li{{margin-bottom:6px}}</style>
<!-- /wp:html -->
<div class="tfk">
<p>Ein Glas Rotwein kippt um, der Kaffeebecher rutscht vom Tisch – und schon ist ein dunkler Fleck im <strong>Teppich</strong>. Jetzt zählt jede Minute: Solange der Fleck noch feucht ist, bekommen Sie ihn mit den richtigen Handgriffen meist zum großen Teil heraus. Mit den falschen machen Sie ihn dagegen schnell größer.</p>
<h2>Warum Rotwein und Kaffee so hartnäckig sind</h2>
<p>Rotwein und Kaffee enthalten starke Farbstoffe, die sich an die Fasern binden – besonders an Naturfasern wie <a href="https://teppich-fee.de/wollteppich-reinigen/">Wolle</a>. Je länger der Fleck einwirkt und je mehr er eintrocknet, desto fester sitzt die Farbe. Bei Kaffee mit Milch oder Zucker kommen Fett und klebrige Rückstände dazu.</p>
<h2>Sofort-Hilfe in 6 Schritten</h2>
<ol>
<li><strong>Tupfen, nicht reiben:</strong> Mit einem hellen, saugfähigen Tuch oder Küchenpapier so viel Flüssigkeit wie möglich aufnehmen. Reiben drückt die Farbe tiefer in den Flor und raut die Fasern auf.</li>
<li><strong>Von außen nach innen arbeiten:</strong> So verhindern Sie, dass sich der Fleck nach außen ausbreitet und einen Rand bekommt.</li>
<li><strong>Mit kaltem Wasser verdünnen:</strong> Etwas kaltes Wasser auf den Fleck geben und wieder auftupfen. Mehrmals wiederholen, solange sich noch Farbe im Tuch zeigt.</li>
<li><strong>Mildes Spülmittel bei Resten:</strong> Ein Tropfen Spülmittel in lauwarmem Wasser löst Fett aus Milchkaffee und lockert Weinreste. Vorsichtig auftragen und auftupfen.</li>
<li><strong>Klar nachtupfen:</strong> Zum Schluss mit klarem Wasser nacharbeiten, damit keine Seifenreste bleiben – die ziehen sonst neuen Schmutz an.</li>
<li><strong>Trocknen lassen:</strong> Ein trockenes Tuch auflegen und mit einem Gewicht beschweren. Den Teppich nicht nass liegen lassen, für gute Lüftung sorgen.</li>
</ol>
<p><strong>Wichtig:</strong> Jedes Mittel vorher an einer unauffälligen Stelle testen. Gerade bei Orient- und Berberteppichen können Farben ausbluten.</p>
<h2>Was Sie besser lassen</h2>
<ul>
<li><strong>Heißes Wasser</strong> – es kann die Farbe fixieren, bei Milchkaffee gerinnt das Eiweiß.</li>
<li><strong>Bleichmittel, Fleckenteufel oder Chlorreiniger</strong> – sie hinterlassen schnell helle Stellen, die sich nicht mehr beheben lassen.</li>
<li><strong>Kräftiges Schrubben mit der Bürste</strong> – das verfilzt den Flor und vergrößert den Fleck.</li>
<li><strong>Den Teppich durchnässen</strong> – zu viel Wasser zieht bis in den Rücken, dort können Ränder und Geruch entstehen.</li>
</ul>
<h2>Wann sich die professionelle Reinigung lohnt</h2>
<p>Ist der Fleck schon eingetrocknet, sehr groß oder auf einem wertvollen <a href="https://teppich-fee.de/orientteppich-reinigen/">Orientteppich</a>, sollten Sie nicht weiter selbst experimentieren. In unserer Teppichwäscherei in Kelkheim wird jeder Teppich <strong>ausgeklopft, abgesaugt, vorbehandelt, gewaschen, geschleudert und im Trockenraum getrocknet</strong> – danach wird er noch einmal abgesaugt und kontrolliert. Ob ein alter Fleck vollständig verschwindet, hängt von Faser und Alter ab; oft lässt er sich aber deutlich aufhellen.</p>
<p>Die vollautomatische Reinigung kostet <strong>8 € pro m²</strong>, die schonende Handwäsche für Orient-, Berber- und handgeknüpfte Teppiche <strong>16 € pro m²</strong> (alle Preise inkl. MwSt.). Alle Preise finden Sie auf der <a href="https://teppich-fee.de/preise/">Preisseite</a>, welche Teppiche wir reinigen, steht unter <a href="https://teppich-fee.de/welche-teppiche-werden-gereinigt/">Welche Teppiche werden gereinigt?</a> Seide, antike Teppiche sowie Jute, Kokos und Sisal reinigen wir nicht.</p>
<h2>Häufige Fragen zu Rotwein- und Kaffeeflecken</h2>
{faq_html}</div>
<!-- wp:html -->
<script type="application/ld+json">{json.dumps(schema, ensure_ascii=False)}</script>
<!-- /wp:html -->
<div style="background:#F7F3EA;padding:24px;border-radius:8px;margin-top:32px">
<h2>Teppich abholen lassen</h2>
<p>Wir holen Ihren Teppich im Rhein-Main-Gebiet kostenlos ab und bringen ihn nach 3–5&nbsp;Werktagen sauber zurück – zum Beispiel in <a href="https://teppich-fee.de/teppichreinigung-wiesbaden/">Wiesbaden</a>, <a href="https://teppich-fee.de/teppichreinigung-darmstadt/">Darmstadt</a> oder <a href="https://teppich-fee.de/teppichreinigung-kelkheim/">Kelkheim</a>.</p>
<p><a href="https://teppich-fee.de/teppichreinigung-buchen/" style="display:inline-block;background:#F3B740;color:#000;padding:12px 24px;border-radius:6px;font-weight:bold;text-decoration:none">Jetzt Preis berechnen und buchen</a></p>
<p>Fragen? Rufen Sie an: <a href="tel:+491725172253">0172 517 22 53</a> – auch per WhatsApp.</p>
</div>
'''
body = {'title': 'Rotwein- und Kaffeeflecken im Teppich entfernen: So geht’s richtig', 'slug': 'rotwein-kaffeeflecken-teppich-entfernen',
 'status': 'draft', 'categories': [43], 'content': content,
 'meta': {'_seopress_titles_title': 'Rotwein- & Kaffeeflecken im Teppich entfernen | Teppich-Fee',
  '_seopress_titles_desc': 'Rotwein oder Kaffee auf dem Teppich? Tupfen statt reiben, kaltes Wasser statt heißem: So entfernen Sie Flecken richtig – und wann die Teppichreinigung hilft.',
  '_seopress_social_fb_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_fb_img_attachment_id': '3634',
  '_seopress_social_fb_img_width': '1200', '_seopress_social_fb_img_height': '630',
  '_seopress_social_twitter_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_twitter_img_attachment_id': '3634'}}
pid = sys.argv[1] if len(sys.argv) > 1 else ''
r = json.load(urllib.request.urlopen(urllib.request.Request(API + (f'/{pid}' if pid else ''), data=json.dumps(body).encode(), headers={'Content-Type': 'application/json'}, method='POST')))
print(r['id'], r['status'], r['link'])
