import json, sys
faq = [
 ("Warum fusselt mein neuer Wollteppich?",
  "Bei neuen Wollteppichen lösen sich in den ersten Monaten lose Fasern aus der Herstellung. Das ist normal und lässt mit der Zeit nach. Regelmäßiges Saugen ohne rotierende Bürste hilft."),
 ("Darf ich abstehende Fasern einfach herausziehen?",
  "Besser nicht. Wenn Sie an einer Faser ziehen, lösen Sie oft mehr Material aus dem Gewebe. Einzelne abstehende Fasern schneiden Sie vorsichtig mit einer Schere auf Höhe der Oberfläche ab."),
 ("Was ist der Feenschliff?",
  "Beim Feenschliff scheren wir abstehende Fasern und Flusen gleichmäßig ab. Die Oberfläche wirkt danach glatter und gepflegter. Fachleute nennen das auch Teppich scheren oder rasieren."),
 ("Was kostet der Feenschliff?",
  "Der Feenschliff kostet 5 € pro m² zusätzlich zur Reinigung, inkl. MwSt. Sie wählen ihn bei der Buchung als Zusatzpaket."),
 ("Für welche Teppiche eignet sich der Feenschliff?",
  "Vor allem für Woll-, Handweb- und Berberteppiche, bei denen Fasern abstehen oder sich Flusen bilden."),
]
faq_html = ''.join(f'<h3>{q}</h3>\n<p>{a}</p>\n' for q, a in faq)
schema = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [
    {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in faq]}
content = f'''<!-- wp:html -->
<style>.tfk h3{{font-size:19px;font-weight:700;margin-top:20px}}.tfk li{{margin-bottom:6px}}.tfk figure{{margin:0}}.tfk figcaption{{text-align:center;font-weight:700;margin-top:6px}}</style>
<!-- /wp:html -->
<div class="tfk">
<p>Überall liegen kleine Wollflusen, und auf der Oberfläche stehen Fasern ab? Das kennen viele Besitzer von <strong>Woll-, Handweb- und Berberteppichen</strong>. Hier lesen Sie, woher die Fusseln kommen, was Sie selbst tun können und wann sich das professionelle Scheren lohnt.</p>
<h2>Warum fusselt ein Wollteppich?</h2>
<p>Wolle ist eine Naturfaser. Bei neuen Teppichen lösen sich in den ersten Monaten lose Fasern aus der Herstellung, das ist normal und lässt mit der Zeit nach. Bei Teppichen, die schon länger liegen, lockern sich durch Laufen, Möbelrücken und Saugen einzelne Fasern. Sie stehen ab, verfilzen zu Flusen und lassen die Oberfläche unruhig wirken.</p>
<h2>5 Tipps gegen Fusseln im Wollteppich</h2>
<ol>
<li><strong>Regelmäßig saugen, ohne rotierende Bürste:</strong> Die Bürste reißt zusätzliche Fasern heraus. Besser eine glatte Düse verwenden.</li>
<li><strong>Abstehende Fasern nicht herausziehen:</strong> Schneiden Sie einzelne Fasern vorsichtig mit einer Schere auf Höhe der Oberfläche ab.</li>
<li><strong>Fusselrolle für zwischendurch:</strong> Lose Flusen auf der Oberfläche lassen sich so schnell aufnehmen.</li>
<li><strong>Teppich ab und zu drehen:</strong> Dann wird er gleichmäßiger beansprucht.</li>
<li><strong>Teppich regelmäßig reinigen lassen:</strong> Saugen holt nicht alles heraus. Für Wolle empfehlen wir die schonende <a href="https://teppich-fee.de/wollteppich-reinigen/">Handwäsche</a>.</li>
</ol>
<h2>Feenschliff: abstehende Fasern professionell entfernen</h2>
<p>Wenn viele Fasern abstehen, hilft Abschneiden von Hand kaum noch. Beim <strong>Feenschliff</strong> scheren wir abstehende Fasern und Flusen gleichmäßig ab. Die Oberfläche wirkt danach glatter und gepflegter. Fachleute nennen das auch Teppich scheren oder rasieren.</p>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:16px 0">
<figure><img src="/wp-content/uploads/2026/12/feenschliff-vorher.jpg" alt="Wollteppich vor dem Feenschliff: abstehende Fasern und Flusen" width="563" height="562" loading="lazy" style="width:100%;height:auto;border-radius:10px"><figcaption>Vorher</figcaption></figure>
<figure><img src="/wp-content/uploads/2026/12/feenschliff-nachher.jpg" alt="Wollteppich nach dem Feenschliff: gleichmäßige, glatte Oberfläche" width="563" height="562" loading="lazy" style="width:100%;height:auto;border-radius:10px"><figcaption>Nachher</figcaption></figure>
</div>
<p>Den Feenschliff wählen Sie bei der Buchung als Zusatzpaket: <strong>+ 5 € pro m²</strong>, inkl. MwSt. Die Handwäsche für Woll-, Berber- und handgeknüpfte Teppiche kostet <strong>16 € pro m²</strong>. Alle Preise finden Sie auf der <a href="https://teppich-fee.de/preise/">Preisseite</a>. Mehr zu <a href="https://teppich-fee.de/berberteppich-reinigen/">Berberteppichen</a> und <a href="https://teppich-fee.de/wollteppich-reinigen/#feenschliff">Wollteppichen</a> lesen Sie auf den jeweiligen Seiten.</p>
<h2>Häufige Fragen zu Fusseln im Teppich</h2>
{faq_html}</div>
<!-- wp:html -->
<script type="application/ld+json">{json.dumps(schema, ensure_ascii=False)}</script>
<!-- /wp:html -->
<div style="background:#F7F3EA;padding:24px;border-radius:8px;margin-top:32px">
<h2>Teppich abholen lassen</h2>
<p>Wir holen Ihren Teppich im Rhein-Main-Gebiet kostenlos ab und bringen ihn nach 3–5&nbsp;Werktagen sauber zurück.</p>
<p><a href="https://teppich-fee.de/teppichreinigung-buchen/" style="display:inline-block;background:#F3B740;color:#000;padding:12px 24px;border-radius:6px;font-weight:bold;text-decoration:none">Jetzt Preis berechnen und buchen</a></p>
<p>Fragen? Rufen Sie an: <a href="tel:+491725172253">0172 517 22 53</a> – auch per WhatsApp.</p>
</div>
'''
body = {'title': 'Wollteppich fusselt: Was hilft gegen Fusseln und abstehende Fasern?', 'slug': 'wollteppich-fusselt',
 'status': 'draft', 'categories': [43], 'content': content,
 'meta': {'_seopress_titles_title': 'Wollteppich fusselt? 5 Tipps gegen Fusseln | Teppich-Fee',
  '_seopress_titles_desc': 'Wollteppich fusselt oder Fasern stehen ab? Ursachen, 5 Tipps und wie der Feenschliff abstehende Fasern gleichmäßig entfernt – mit Vorher-Nachher-Bildern.',
  '_seopress_social_fb_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_fb_img_attachment_id': '3634',
  '_seopress_social_fb_img_width': '1200', '_seopress_social_fb_img_height': '630',
  '_seopress_social_twitter_img': 'https://teppich-fee.de/wp-content/uploads/2026/11/teppichfee-teilen.jpg', '_seopress_social_twitter_img_attachment_id': '3634'}}
# Ohne Schreibzugang aus der Cloud: JSON ausgeben und im Browser (Claude in Chrome) per REST senden.
json.dump(body, open(sys.argv[1] if len(sys.argv) > 1 else 'feenschliff.json', 'w'), ensure_ascii=False)
