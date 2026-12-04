import json, urllib.request, sys
API = 'https://teppich-fee.de/wp-json/wp/v2/posts'
faq = [
 ("Kann man Milben im Teppich ganz loswerden?",
  "Ganz milbenfrei ist kaum ein Haushalt, Hausstaubmilben kommen überall vor, wo Menschen wohnen. Man kann ihre Zahl und vor allem die Menge an Staub und Allergenen aber deutlich verringern: regelmäßig saugen, gut lüften, die Luftfeuchtigkeit niedrig halten und den Teppich in Abständen gründlich reinigen lassen."),
 ("Ist ein Teppich für Hausstauballergiker überhaupt geeignet?",
  "Das hängt vom Einzelfall ab. Ein Teppich hält Staub im Flor fest, dafür muss er gründlich und regelmäßig gepflegt werden. Kurzflorige Teppiche lassen sich leichter sauber halten als Hochflor. Bei einer diagnostizierten Allergie sprechen Sie am besten mit Ihrem Arzt."),
 ("Welcher Staubsauger hilft bei Hausstauballergie?",
  "Ein Gerät mit gut abdichtendem Feinstaubfilter (HEPA-Filter), damit der aufgesaugte Staub nicht wieder in die Raumluft geblasen wird. Beutel oder Behälter am besten draußen leeren."),
 ("Wie oft sollte ich meinen Teppich bei Allergie reinigen lassen?",
  "Bei Allergikern im Haushalt empfehlen wir eine gründliche Reinigung etwa einmal im Jahr, bei stark genutzten Teppichen, Haustieren oder Kindern auch öfter. Dazu kommt regelmäßiges Saugen, mindestens zweimal pro Woche."),
 ("Was kostet die Reinigung eines Teppichs?",
  "Die vollautomatische Reinigung kostet 8 € pro m², die Handwäsche für Orient-, Berber- und handgeknüpfte Teppiche 16 € pro m², jeweils inkl. MwSt. Abholung und Lieferung im Rhein-Main-Gebiet sind kostenlos."),
]
faq_html = ''.join(f'<h3>{q}</h3>\n<p>{a}</p>\n' for q, a in faq)
schema = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [
    {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in faq]}
content = f'''<!-- wp:html -->
<style>.tfk h3{{font-size:19px;font-weight:700;margin-top:20px}}.tfk li{{margin-bottom:6px}}</style>
<!-- /wp:html -->
<div class="tfk">
<p>Morgens verstopfte Nase, juckende Augen, Niesen beim Staubsaugen – oft steckt eine <strong>Hausstauballergie</strong> dahinter. Auslöser sind winzige Hausstaubmilben, die in Matratzen, Polstern und auch im <strong>Teppich</strong> leben. Ganz verbannen lassen sie sich nicht, aber mit der richtigen Pflege bleibt deutlich weniger Staub und Allergen im Raum.</p>
<h2>Was Hausstaubmilben im Teppich machen</h2>
<p>Hausstaubmilben sind mit bloßem Auge nicht zu sehen. Sie ernähren sich von Hautschuppen, die jeder Mensch täglich verliert, und mögen es warm und feucht. Allergische Beschwerden lösen vor allem ihre Ausscheidungen aus: Sie zerfallen zu feinem Staub, der beim Gehen, Spielen oder Saugen aufgewirbelt wird. Ein Teppich sammelt Hautschuppen, Staub und Milbenkot im Flor – deshalb kommt es auf die regelmäßige Pflege an.</p>
<h2>7 Tipps gegen Milben im Teppich</h2>
<ol>
<li><strong>Regelmäßig saugen:</strong> Mindestens zweimal pro Woche, langsam und in mehreren Bahnen, damit auch Staub aus der Tiefe des Flors kommt.</li>
<li><strong>Staubsauger mit HEPA-Filter:</strong> Ein guter Feinstaubfilter verhindert, dass der Staub hinten wieder herausgeblasen wird.</li>
<li><strong>Stoßlüften:</strong> Mehrmals täglich ein paar Minuten die Fenster weit öffnen. Milben mögen feuchte Luft, trockene Raumluft macht es ihnen schwerer.</li>
<li><strong>Luftfeuchtigkeit im Blick behalten:</strong> Ein günstiges Hygrometer zeigt, ob die Luft in Schlaf- und Kinderzimmer dauerhaft zu feucht ist.</li>
<li><strong>Schlafzimmer nicht überheizen:</strong> Kühle Räume sind für Milben weniger angenehm.</li>
<li><strong>Kleine Teppiche ausschütteln oder ausklopfen:</strong> Am besten draußen und von einer Person ohne Allergie.</li>
<li><strong>Teppich regelmäßig gründlich reinigen lassen:</strong> Saugen holt nicht alles heraus. Eine Wäsche entfernt Staub und Rückstände, die tief im Flor und im Rücken sitzen. Wie oft das sinnvoll ist, lesen Sie im Ratgeber <a href="https://teppich-fee.de/2026/11/27/wie-oft-teppich-reinigen/">Wie oft sollte man Teppiche reinigen lassen?</a></li>
</ol>
<p><strong>Hinweis:</strong> Diese Tipps ersetzen keine ärztliche Beratung. Bei starken oder anhaltenden Beschwerden lassen Sie die Ursache bitte ärztlich abklären.</p>
<h2>Was wenig bringt</h2>
<ul>
<li><strong>Duftsprays und Teppichdeos</strong> – sie überdecken Gerüche, entfernen aber keinen Staub und können empfindliche Atemwege zusätzlich reizen.</li>
<li><strong>Den Teppich nass schrubben</strong> – zu viel Feuchtigkeit, die nicht schnell trocknet, fördert Milben und Gerüche eher.</li>
<li><strong>Nur oberflächlich saugen</strong> – ein schneller Durchgang holt den feinen Staub aus der Tiefe kaum heraus.</li>
</ul>
<h2>Wann sich die professionelle Reinigung lohnt</h2>
<p>Wenn im Haushalt jemand auf Hausstaub reagiert, kleine Kinder auf dem Teppich spielen oder der Teppich lange nicht gereinigt wurde, lohnt sich eine gründliche Wäsche. In unserer Teppichwäscherei in Kelkheim wird jeder Teppich <strong>ausgeklopft, abgesaugt, vorbehandelt, gewaschen, geschleudert und im Trockenraum getrocknet</strong> – danach wird er noch einmal abgesaugt und kontrolliert. So kommen Staub und Schmutz auch aus dem Teppichrücken heraus.</p>
<p>Die vollautomatische Reinigung kostet <strong>8 € pro m²</strong>, die schonende Handwäsche für <a href="https://teppich-fee.de/orientteppich-reinigen/">Orient-</a>, Berber- und handgeknüpfte Teppiche <strong>16 € pro m²</strong> (alle Preise inkl. MwSt.). Alle Preise finden Sie auf der <a href="https://teppich-fee.de/preise/">Preisseite</a>, welche Teppiche wir reinigen, steht unter <a href="https://teppich-fee.de/welche-teppiche-werden-gereinigt/">Welche Teppiche werden gereinigt?</a> Auch <a href="https://teppich-fee.de/wollteppich-reinigen/">Wollteppiche</a> reinigen wir. Seide, antike Teppiche sowie Jute, Kokos und Sisal reinigen wir nicht.</p>
<h2>Häufige Fragen zu Milben und Allergie</h2>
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
body = {'title': 'Milben im Teppich: Tipps bei Hausstauballergie', 'slug': 'milben-teppich-hausstauballergie',
 'status': 'draft', 'categories': [43], 'content': content,
 'meta': {'_seopress_titles_title': 'Milben im Teppich & Hausstauballergie: 7 Tipps | Teppich-Fee',
  '_seopress_titles_desc': 'Hausstauballergie und Teppich? So reduzieren Sie Milben und Staub: richtig saugen, lüften, Luftfeuchtigkeit senken – und wann die Teppichreinigung hilft.',
  '_seopress_social_fb_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_fb_img_attachment_id': '3634',
  '_seopress_social_fb_img_width': '1200', '_seopress_social_fb_img_height': '630',
  '_seopress_social_twitter_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_twitter_img_attachment_id': '3634'}}
pid = sys.argv[1] if len(sys.argv) > 1 else ''
r = json.load(urllib.request.urlopen(urllib.request.Request(API + (f'/{pid}' if pid else ''), data=json.dumps(body).encode(), headers={'Content-Type': 'application/json'}, method='POST')))
print(r['id'], r['status'], r['link'])
