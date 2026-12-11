# Finimpresa – «partner di CNA» e bandi subito dopo la hero (richieste del 10/12/2026) – eseguito l'11/12/2026

Sito verificato con `wp_get_site_info`: https://finimpresa.propagandaadv.com/ (staging). Occorrenze rilevate prima delle modifiche: `assets/finimpresa/modifiche-2026-12-10/occorrenze.md`.

## 0. Da sapere
- **Backup automatico non disponibile**. Copie di sicurezza in bozza: **Home ID 285** («Home – backup pre bandi»), **Footer ID 287**. Ogni modifica ha un annullamento valido fino al 14/12.
- **Yoast non è installato**: nessun meta Yoast (title, description, Open Graph) esiste da aggiornare. Nessun popup, nessuna occorrenza in alt text, bandi, header o template Singolo Bando.
- **Il riordino della home è fatto con CSS** (non spostando la sezione): gli strumenti non permettono di spostare elementi Elementor. Vedi sezione 3.

## 1. Sostituzioni «al fianco / collaborazione» → «partner»
| Pagina / template | Prima | Dopo |
|---|---|---|
| Footer (44), claim sotto il logo (tutte le pagine) | Al fianco di CNA Modena e CNA Imola, seguiamo imprese in tutto il territorio emiliano e non solo. | Siamo partner di CNA Modena e CNA Imola e seguiamo imprese in tutto il territorio emiliano e non solo. |
| Home (13), hero | …un solo interlocutore per le PMI. Al fianco di CNA Modena e CNA Imola, seguiamo imprese in tutto il territorio emiliano e non solo. | …un solo interlocutore per le PMI. Siamo partner di CNA Modena e CNA Imola e seguiamo imprese in tutto il territorio emiliano e non solo. |
| Home, punto di forza hero | ✓ Collaborazione con CNA Modena e Imola | ✓ Partner di CNA Modena e Imola |
| Home, «Il territorio», punto | ✓ Collaborazione con CNA Modena e Imola | ✓ Partner di CNA Modena e Imola |
| Home, «Il territorio», paragrafo | Al fianco di CNA Modena e CNA Imola, seguiamo imprese… con assistenza diretta per accompagnare le PMI… | Siamo partner di CNA Modena e CNA Imola e seguiamo imprese… con assistenza diretta per accompagnare le PMI… |
| Home, «Per chi lavoriamo» | …con assistenza diretta sul territorio e in collaborazione con CNA Modena e CNA Imola. | …con assistenza diretta sul territorio e come partner di CNA Modena e CNA Imola. |
| Chi siamo (20), intro | …nei progetti di investimento, in collaborazione con CNA Modena e CNA Imola. | …nei progetti di investimento, come partner di CNA Modena e CNA Imola. |
| Chi siamo, storia | Lavoriamo in collaborazione con CNA Modena e CNA Imola, con assistenza diretta sul territorio. | Siamo partner di CNA Modena e CNA Imola, con assistenza diretta sul territorio. |
| Chi siamo, rete | Assistenza diretta, al fianco di CNA Modena e CNA Imola, in tutto il territorio emiliano e non solo. | Assistenza diretta, come partner di CNA Modena e CNA Imola, in tutto il territorio emiliano e non solo. |
| Metodo (19) | Al fianco di CNA Modena e CNA Imola, con assistenza diretta sul territorio emiliano e non solo. | Partner di CNA Modena e CNA Imola, con assistenza diretta sul territorio emiliano e non solo. |
| Per chi lavoriamo (18) | …e in collaborazione con CNA Modena e CNA Imola. | …e come partner di CNA Modena e CNA Imola. |
| Contatti (21), «Dove siamo» | Al fianco di CNA Modena e CNA Imola, seguiamo imprese in tutto il territorio emiliano e non solo. | Siamo partner di CNA Modena e CNA Imola e seguiamo imprese in tutto il territorio emiliano e non solo. |
In Contatti resta «Consulenza presso CNA Imola» (non è una sede). Dopo le modifiche la ricerca sul testo reso di 15 pagine (desktop e mobile) non trova più «al fianco di CNA», «in collaborazione con CNA» né «Collaborazione con CNA».

## 2. Lasciate invariate (non riferite a CNA)
- «Oltre 20 anni al fianco delle PMI» e «Da oltre 20 anni al fianco delle PMI» (Home, Chi siamo); «Al fianco delle imprese, in tutto il territorio emiliano e non solo.» (titolo «Il territorio», Home); «Al fianco delle PMI, in tutto il territorio emiliano e non solo» (Per chi lavoriamo).
- «Un consulente del credito al tuo fianco», «Un consulente al tuo fianco», «Vuoi un consulente del credito al tuo fianco?» (Servizi, Consulenza aziendale, Home).
- «Ti affianchiamo», «Ti affianchiamo con le banche», «Affiancamento continuo», «siamo accanto alle piccole e medie imprese», «Restiamo accanto all'impresa…» (Home, Chi siamo, Metodo, Finanza agevolata, Consulenza aziendale).
- «Il primo appuntamento è gratuito per i soci CNA» e «Primo appuntamento gratuito per i soci CNA» (descrivono un vantaggio per i soci, non il rapporto): da confermare.
- «Presso CNA Imola», «Sedi territoriali presso CNA», PEC `finimpresa@cert.cna.it`.
- Bozze di backup (170, 186, 188, 220, 227, 253, 255, 277): non modificate.

## 3. Home: nuova sequenza
1. Hero (H1 «La finanza giusta per far crescere la tua impresa.»)
2. **Bandi**: eyebrow «Bandi e incentivi», titolo **«I bandi del momento per la tua impresa, con il supporto di Finimpresa»** (prima: «Gli ultimi bandi per le PMI»), 3 card dal Loop Item esistente con badge, bottone **«Vedi tutti i bandi»** (prima «Vai alla finanza agevolata»; stesso link, pagina Finanza agevolata)
3. Cosa facciamo (servizi)
4. Per chi lavoriamo / Il nostro metodo
5. Il territorio
6. Contatto
Stacco visivo: hero scura → bandi su fondo chiaro → servizi su fondo bianco (già così, nessuna modifica di colori). Su mobile le card sono in colonna. Un solo H1.

Come è stato fatto: un widget HTML con 3 righe di CSS (`order`) sul contenitore della home. **Nell'editor Elementor l'ordine fisico dei blocchi resta quello vecchio** (la sezione Bandi è ancora dopo «Per chi lavoriamo» nel Navigator); per spostarla davvero basta trascinarla dopo la hero e poi eliminare il widget HTML «Ordine sezioni home» (ID 0919585a).

## 4. Dati da correggere prima di dare risalto ai bandi (non toccati)
- In home, subito sotto la hero, compaiono **Iperammortamento, Marchi+ e Brevetti+** (i 3 più recenti). Alla data di oggi **gli sportelli di Brevetti+ (25/11) e Marchi+ (03/12) sono passati** e **Fondo Energia (30/11) è scaduto**, ma gli stati nel sito sono ancora «Di prossima uscita»/«In corso». Il filtro sugli scaduti non è attivo. Per questo ho scelto il titolo «I bandi del momento…» e non «Bandi aperti e in arrivo». Servono: aggiornare gli stati (Jennifer o noi) e attivare il filtro/badge «Chiuso».
- **/trasparenza/**: la pagina Trasparenza risponde ora a `/trasparenza-2/` (la bozza di backup 277 tiene lo slug `trasparenza`); `/trasparenza/` fa un redirect 301 e i link funzionano. Per pulire: eliminare la bozza 277 e, dall'editor, impostare lo slug `trasparenza`.

## 5. Inferenze da validare con la cliente
- **«Bandi subito sotto la home page»**: interpretato come sezione Bandi subito dopo la hero in homepage. **Alternativa non applicata**: spostare la voce «Bandi» nel menu dell'header subito dopo la prima voce («Servizi»); è già l'ultima voce.
- **Testi di raccordo scritti da me**: «Siamo partner di CNA Modena e CNA Imola e seguiamo…», «come partner di CNA…», «Partner di CNA Modena e CNA Imola, con assistenza…», titolo «I bandi del momento per la tua impresa, con il supporto di Finimpresa», bottone «Vedi tutti i bandi».
- **Nessun sottotitolo separato** sotto il titolo dei bandi (la sezione non ha un paragrafo e non posso aggiungerne con questi strumenti): la frase sul supporto di Finimpresa è nel titolo. Un sottotitolo si aggiunge dall'editor.
- Il significato di «partner»: «come partner di CNA» e «Siamo partner di» sono formule neutre; la cliente può preferire «partner ufficiale» o altro.
- Cache: nessun plugin di cache attivo; CSS Elementor non rigenerabile da qui.
- Pulizia: dopo l'approvazione, eliminare le bozze di backup 285 e 287 (e 251, 253, 255, 277).
